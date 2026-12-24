<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Compiler;

use Arkatek\FilamentSchemaOrg\Contracts\HasSchemaOrg;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Support\RawSchemaType;
use Arkatek\FilamentSchemaOrg\Support\SchemaHydrator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Spatie\SchemaOrg\Article;
use Spatie\SchemaOrg\BaseType;
use Spatie\SchemaOrg\BlogPosting;
use Spatie\SchemaOrg\BreadcrumbList;
use Spatie\SchemaOrg\Graph;
use Spatie\SchemaOrg\Organization;
use Spatie\SchemaOrg\Schema;
use Spatie\SchemaOrg\Type;
use Spatie\SchemaOrg\WebSite;

class SchemaGraphCompiler
{
    public function __construct(
        protected SchemaHydrator $hydrator = new SchemaHydrator,
    ) {}

    /**
     * Compile all schema sources into a single connected Spatie Graph.
     *
     * @param  array<int, array{name: string, url?: string|null}>|null  $breadcrumbs
     */
    public function compile(
        ?Model $model = null,
        ?string $url = null,
        ?string $routeName = null,
        ?array $breadcrumbs = null,
    ): Graph {
        $currentUrl = $this->resolveCurrentUrl($url);
        $baseUrl = $this->resolveBaseUrl($currentUrl);
        $path = $this->resolvePath($currentUrl);

        $graph = new Graph;

        // 1. Global markups (Organization, WebSite, etc.)
        $globalMarkups = SchemaMarkup::query()
            ->global()
            ->forTenant()
            ->forLocale()
            ->active()
            ->ordered()
            ->get();

        foreach ($globalMarkups as $markup) {
            $this->addOrMergeNode(
                $graph,
                $this->hydrator->hydrate($markup),
                $baseUrl,
                $currentUrl,
                'markup-' . $markup->id,
            );
        }

        // 2. Static route markups
        $routeMarkups = SchemaMarkup::query()
            ->forRoute()
            ->forTenant()
            ->forLocale()
            ->active()
            ->ordered()
            ->get();

        foreach ($routeMarkups as $markup) {
            if (! $markup->matchesRoute($path, $routeName)) {
                continue;
            }

            $this->addOrMergeNode(
                $graph,
                $this->hydrator->hydrate($markup),
                $baseUrl,
                $currentUrl,
                'markup-' . $markup->id,
            );
        }

        // 3. Model default schemas (code-driven)
        if ($model !== null) {
            $defaults = $this->resolveModelDefaultSchemas($model);

            foreach ($defaults as $index => $schema) {
                $this->addOrMergeNode(
                    $graph,
                    $schema,
                    $baseUrl,
                    $currentUrl,
                    'model-default-' . $index,
                );
            }

            // 4. Model DB overrides & additions
            $modelMarkups = SchemaMarkup::query()
                ->forModel($model)
                ->forTenant()
                ->forLocale()
                ->active()
                ->ordered()
                ->get();

            foreach ($modelMarkups as $markup) {
                $this->addOrMergeNode(
                    $graph,
                    $this->hydrator->hydrate($markup),
                    $baseUrl,
                    $currentUrl,
                    'markup-' . $markup->id,
                );
            }
        }

        // 5. Auto or explicit BreadcrumbList
        if (! $this->graphHasType($graph, BreadcrumbList::class)) {
            $breadcrumbSchema = $this->buildBreadcrumbList($breadcrumbs, $baseUrl, $path);

            if ($breadcrumbSchema !== null) {
                $this->addOrMergeNode(
                    $graph,
                    $breadcrumbSchema,
                    $baseUrl,
                    $currentUrl,
                    'breadcrumb',
                );
            }
        }

        // 6. Link entities via consistent @id references
        $this->linkGraphEntities($graph);
        $this->applyAutoInLanguage($graph);

        return $graph;
    }

    /**
     * Compile a full-page merged @graph using unsaved live repeater overrides without caching.
     *
     * @param  array<int, array<string, mixed>>  $liveEntities
     * @return array<string, mixed>
     */
    public function compileWithLiveOverrides(
        ?Model $model = null,
        array $liveEntities = [],
        ?string $url = null,
        ?string $routeName = null,
    ): array {
        $currentUrl = $this->resolveCurrentUrl($url);
        $baseUrl = $this->resolveBaseUrl($currentUrl);
        $path = $this->resolvePath($currentUrl);

        $graph = new Graph;

        $globalMarkups = SchemaMarkup::query()
            ->global()
            ->forTenant()
            ->forLocale()
            ->active()
            ->ordered()
            ->get();

        foreach ($globalMarkups as $markup) {
            $this->addOrMergeNode(
                $graph,
                $this->hydrator->hydrate($markup),
                $baseUrl,
                $currentUrl,
                'markup-' . $markup->id,
            );
        }

        $routeMarkups = SchemaMarkup::query()
            ->forRoute()
            ->forTenant()
            ->forLocale()
            ->active()
            ->ordered()
            ->get();

        foreach ($routeMarkups as $markup) {
            if (! $markup->matchesRoute($path, $routeName)) {
                continue;
            }

            $this->addOrMergeNode(
                $graph,
                $this->hydrator->hydrate($markup),
                $baseUrl,
                $currentUrl,
                'markup-' . $markup->id,
            );
        }

        if ($model !== null) {
            foreach ($this->resolveModelDefaultSchemas($model) as $index => $schema) {
                $this->addOrMergeNode(
                    $graph,
                    $schema,
                    $baseUrl,
                    $currentUrl,
                    'model-default-' . $index,
                );
            }
        }

        foreach ($liveEntities as $index => $entity) {
            $schemaType = $entity['schema_type'] ?? null;
            $isActive = (bool) ($entity['is_active'] ?? true);

            if (! $isActive || ! is_string($schemaType) || trim($schemaType) === '') {
                continue;
            }

            /** @var array<string, mixed> $payload */
            $payload = is_array($entity['payload'] ?? null) ? $entity['payload'] : [];

            $this->addOrMergeNode(
                $graph,
                $this->hydrator->hydrateFromArray($schemaType, $payload),
                $baseUrl,
                $currentUrl,
                'live-' . $index,
            );
        }

        if (! $this->graphHasType($graph, BreadcrumbList::class)) {
            $breadcrumbSchema = $this->buildBreadcrumbList(null, $baseUrl, $path);

            if ($breadcrumbSchema !== null) {
                $this->addOrMergeNode(
                    $graph,
                    $breadcrumbSchema,
                    $baseUrl,
                    $currentUrl,
                    'breadcrumb',
                );
            }
        }

        $this->linkGraphEntities($graph);
        $this->applyAutoInLanguage($graph);

        /** @var array<string, mixed> $array */
        $array = $graph->toArray();

        return $array;
    }

    /**
     * Compile the graph to an array representation, using Laravel Cache when enabled.
     *
     * @param  array<int, array{name: string, url?: string|null}>|null  $breadcrumbs
     * @return array<string, mixed>
     */
    public function compileToArray(
        ?Model $model = null,
        ?string $url = null,
        ?string $routeName = null,
        ?array $breadcrumbs = null,
    ): array {
        if (! (bool) config('schema-org.cache.enabled', true)) {
            return $this->compile($model, $url, $routeName, $breadcrumbs)->toArray();
        }

        $currentUrl = $this->resolveCurrentUrl($url);
        $cacheKey = $this->buildCacheKey($model, $currentUrl, $routeName, $breadcrumbs);
        $ttl = config('schema-org.cache.ttl', 3600);
        $ttlSeconds = is_int($ttl) && $ttl > 0 ? $ttl : 3600;

        /** @var array<string, mixed> $compiled */
        $compiled = Cache::store($this->getCacheStore())->remember(
            $cacheKey,
            $ttlSeconds,
            fn (): array => $this->compile($model, $currentUrl, $routeName, $breadcrumbs)->toArray(),
        );

        return $compiled;
    }

    /**
     * Compile the graph into an XSS-safe JSON-LD <script> tag.
     *
     * @param  array<int, array{name: string, url?: string|null}>|null  $breadcrumbs
     */
    public function compileToScript(
        ?Model $model = null,
        ?string $url = null,
        ?string $routeName = null,
        ?array $breadcrumbs = null,
        ?string $nonce = null,
    ): string {
        $data = $this->compileToArray($model, $url, $routeName, $breadcrumbs);
        $graphNodes = $data['@graph'] ?? [];

        if (! is_array($graphNodes) || $graphNodes === []) {
            return '';
        }

        $nonceAttr = $nonce !== null && $nonce !== ''
            ? ' nonce="' . e($nonce) . '"'
            : '';

        $json = json_encode(
            $data,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_THROW_ON_ERROR,
        );

        return '<script type="application/ld+json"' . $nonceAttr . '>' . $json . '</script>';
    }

    public function clearCache(?Model $model = null): void
    {
        if ($model !== null) {
            $this->clearModelCache($model->getMorphClass(), (string) $model->getKey());

            return;
        }

        $this->clearGlobalCache();
    }

    public function clearGlobalCache(): void
    {
        $store = Cache::store($this->getCacheStore());
        $key = $this->getGlobalVersionKey();
        $current = $store->get($key, 1);
        $next = (is_numeric($current) ? (int) $current : 1) + 1;

        $store->forever($key, $next);
    }

    public function clearModelCache(string $modelType, string $modelId): void
    {
        $store = Cache::store($this->getCacheStore());
        $versionKey = $this->getModelVersionKey($modelType, $modelId);
        $current = $store->get($versionKey, 1);
        $next = (is_numeric($current) ? (int) $current : 1) + 1;

        $store->forever($versionKey, $next);
        $store->forget($this->getCachePrefix() . ':model:' . $modelType . ':' . $modelId);
    }

    /**
     * @return array<int, BaseType>
     */
    protected function resolveModelDefaultSchemas(Model $model): array
    {
        if (method_exists($model, 'resolveDefaultSchemaOrg')) {
            /** @var array<int, BaseType> $schemas */
            $schemas = $model->resolveDefaultSchemaOrg();

            return $schemas;
        }

        if ($model instanceof HasSchemaOrg) {
            return $model->defaultSchemaOrg();
        }

        return [];
    }

    protected function addOrMergeNode(
        Graph $graph,
        Type $node,
        string $baseUrl,
        string $currentUrl,
        string $fallbackId,
    ): void {
        if ($node instanceof BaseType) {
            $nodeId = $this->resolveNodeId($node, $baseUrl, $currentUrl);
            $node->setProperty('@id', $nodeId);

            if ($graph->has($node::class, $nodeId)) {
                $existing = $graph->get($node::class, $nodeId);

                if ($existing instanceof BaseType) {
                    $existing->addProperties($node->getProperties());

                    return;
                }
            }

            $graph->set($node, $nodeId);

            return;
        }

        if ($node instanceof RawSchemaType) {
            $data = $node->toArray();
            $identifier = isset($data['@id']) && is_string($data['@id']) && $data['@id'] !== ''
                ? $data['@id']
                : $fallbackId;

            $graph->set($node, $identifier);

            return;
        }

        $graph->set($node, $fallbackId);
    }

    protected function resolveNodeId(BaseType $node, string $baseUrl, string $currentUrl): string
    {
        $existingId = $node->getProperty('@id');

        if (is_string($existingId) && $existingId !== '') {
            return $existingId;
        }

        $identifier = $node->getProperty('identifier');

        if (is_string($identifier) && $identifier !== '') {
            return $identifier;
        }

        return match (true) {
            $node instanceof Organization => $baseUrl . '/#organization',
            $node instanceof WebSite => $baseUrl . '/#website',
            $node instanceof BreadcrumbList => $currentUrl . '#breadcrumb',
            default => $currentUrl . '#' . Str::kebab($node->getType()),
        };
    }

    /**
     * @param  array<int, array{name: string, url?: string|null}>|null  $breadcrumbs
     */
    protected function buildBreadcrumbList(?array $breadcrumbs, string $baseUrl, string $path): ?BreadcrumbList
    {
        $items = [];

        if ($breadcrumbs !== null && $breadcrumbs !== []) {
            foreach (array_values($breadcrumbs) as $index => $crumb) {
                $item = Schema::listItem()
                    ->position($index + 1)
                    ->name($crumb['name']);

                if (isset($crumb['url']) && $crumb['url'] !== '') {
                    $item->setProperty('item', $crumb['url']);
                }

                $items[] = $item;
            }

            return Schema::breadcrumbList()->itemListElement($items);
        }

        if (! (bool) config('schema-org.auto_breadcrumbs', true) || $path === '/') {
            return null;
        }

        $segments = array_values(array_filter(explode('/', trim($path, '/')), fn (string $segment): bool => $segment !== ''));

        if ($segments === []) {
            return null;
        }

        $items[] = Schema::listItem()
            ->position(1)
            ->name('Home')
            ->setProperty('item', $baseUrl . '/');

        $cumulativePath = '';

        foreach ($segments as $index => $segment) {
            $cumulativePath .= '/' . $segment;

            $items[] = Schema::listItem()
                ->position($index + 2)
                ->name(Str::headline($segment))
                ->setProperty('item', $baseUrl . $cumulativePath);
        }

        return Schema::breadcrumbList()->itemListElement($items);
    }

    protected function linkGraphEntities(Graph $graph): void
    {
        $nodes = $graph->getNodes();
        $organizationId = $this->findPrimaryOrganizationId($nodes);

        if ($organizationId === null) {
            return;
        }

        foreach ([WebSite::class, Article::class, BlogPosting::class] as $typeClass) {
            if (! isset($nodes[$typeClass]) || ! is_array($nodes[$typeClass])) {
                continue;
            }

            foreach ($nodes[$typeClass] as $node) {
                if (! $node instanceof BaseType) {
                    continue;
                }

                if ($node->getProperty('publisher') === null) {
                    $node->setProperty('publisher', ['@id' => $organizationId]);
                }
            }
        }
    }

    /**
     * @param  array<string, array<string, Type>>  $nodes
     */
    protected function findPrimaryOrganizationId(array $nodes): ?string
    {
        if (! isset($nodes[Organization::class]) || $nodes[Organization::class] === []) {
            return null;
        }

        $first = reset($nodes[Organization::class]);

        if (! $first instanceof BaseType) {
            return null;
        }

        $id = $first->getProperty('@id');

        return is_string($id) && $id !== '' ? $id : null;
    }

    protected function graphHasType(Graph $graph, string $typeClass): bool
    {
        $nodes = $graph->getNodes();

        return isset($nodes[$typeClass]) && $nodes[$typeClass] !== [];
    }

    /**
     * @param  array<int, array{name: string, url?: string|null}>|null  $breadcrumbs
     */
    protected function buildCacheKey(
        ?Model $model,
        string $currentUrl,
        ?string $routeName,
        ?array $breadcrumbs,
    ): string {
        $globalVersion = $this->getCacheVersion($this->getGlobalVersionKey());
        $modelVersion = $model !== null
            ? $this->getCacheVersion($this->getModelVersionKey($model->getMorphClass(), (string) $model->getKey()))
            : 0;

        $tenantKey = (bool) config('schema-org.tenancy.enabled', false)
            ? SchemaMarkup::resolveCurrentTenantId()
            : null;
        $localeKey = (bool) config('schema-org.localization.enabled', false)
            ? app()->getLocale()
            : null;

        $hashPayload = json_encode([
            $model?->getMorphClass(),
            $model?->getKey(),
            $currentUrl,
            $routeName,
            $breadcrumbs,
            $tenantKey,
            $localeKey,
        ], JSON_THROW_ON_ERROR);

        return sprintf(
            '%s:graph:g%d:m%d:%s',
            $this->getCachePrefix(),
            $globalVersion,
            $modelVersion,
            hash('sha256', $hashPayload),
        );
    }

    protected function applyAutoInLanguage(Graph $graph): void
    {
        if (
            ! (bool) config('schema-org.localization.enabled', false)
            || ! (bool) config('schema-org.localization.auto_in_language', true)
        ) {
            return;
        }

        $locale = app()->getLocale();
        $languageEligible = ['Article', 'BlogPosting', 'NewsArticle', 'WebSite', 'Course', 'FAQPage'];

        foreach ($graph->getNodes() as $typeNodes) {
            foreach ($typeNodes as $node) {
                if (! $node instanceof BaseType) {
                    continue;
                }

                if (! in_array($node->getType(), $languageEligible, true)) {
                    continue;
                }

                $existing = $node->getProperty('inLanguage');

                if ($existing === null || $existing === '') {
                    $node->setProperty('inLanguage', $locale);
                }
            }
        }
    }

    protected function resolveCurrentUrl(?string $url): string
    {
        if ($url !== null && $url !== '') {
            return $url;
        }

        $requestUrl = app()->bound('request') ? request()->fullUrl() : null;

        if (is_string($requestUrl) && $requestUrl !== '') {
            return $requestUrl;
        }

        $appUrl = config('app.url', 'http://localhost');

        return is_string($appUrl) && $appUrl !== '' ? $appUrl : 'http://localhost';
    }

    protected function resolveBaseUrl(string $url): string
    {
        $parts = parse_url($url);

        if (! is_array($parts) || ! isset($parts['scheme'], $parts['host'])) {
            $appUrl = config('app.url', 'http://localhost');

            return rtrim(is_string($appUrl) && $appUrl !== '' ? $appUrl : 'http://localhost', '/');
        }

        $port = isset($parts['port']) ? ':' . $parts['port'] : '';

        return $parts['scheme'] . '://' . $parts['host'] . $port;
    }

    protected function resolvePath(string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH);

        if (! is_string($path) || $path === '') {
            return '/';
        }

        $trimmed = trim($path, '/');

        return $trimmed === '' ? '/' : '/' . $trimmed;
    }

    protected function getCachePrefix(): string
    {
        $prefix = config('schema-org.cache.prefix', 'filament_schema_org');

        return is_string($prefix) && $prefix !== '' ? $prefix : 'filament_schema_org';
    }

    protected function getCacheStore(): ?string
    {
        $store = config('schema-org.cache.store');

        return is_string($store) && $store !== '' ? $store : null;
    }

    protected function getGlobalVersionKey(): string
    {
        return $this->getCachePrefix() . ':version';
    }

    protected function getModelVersionKey(string $modelType, string $modelId): string
    {
        return $this->getCachePrefix() . ':model_version:' . $modelType . ':' . $modelId;
    }

    protected function getCacheVersion(string $key): int
    {
        $value = Cache::store($this->getCacheStore())->get($key, 1);

        return is_numeric($value) ? (int) $value : 1;
    }
}

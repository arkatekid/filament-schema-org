<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg;

use Arkatek\FilamentSchemaOrg\Compiler\SchemaGraphCompiler;
use Illuminate\Database\Eloquent\Model;
use Spatie\SchemaOrg\Graph;

class FilamentSchemaOrg
{
    public function __construct(
        protected SchemaGraphCompiler $compiler = new SchemaGraphCompiler,
    ) {}

    /**
     * @param  array<int, array{name: string, url?: string|null}>|null  $breadcrumbs
     */
    public function compile(
        ?Model $model = null,
        ?string $url = null,
        ?string $routeName = null,
        ?array $breadcrumbs = null,
    ): Graph {
        return $this->compiler->compile($model, $url, $routeName, $breadcrumbs);
    }

    /**
     * @param  array<int, array{name: string, url?: string|null}>|null  $breadcrumbs
     * @return array<string, mixed>
     */
    public function compileToArray(
        ?Model $model = null,
        ?string $url = null,
        ?string $routeName = null,
        ?array $breadcrumbs = null,
    ): array {
        return $this->compiler->compileToArray($model, $url, $routeName, $breadcrumbs);
    }

    /**
     * @param  array<int, array{name: string, url?: string|null}>|null  $breadcrumbs
     */
    public function compileToScript(
        ?Model $model = null,
        ?string $url = null,
        ?string $routeName = null,
        ?array $breadcrumbs = null,
        ?string $nonce = null,
    ): string {
        return $this->compiler->compileToScript($model, $url, $routeName, $breadcrumbs, $nonce);
    }

    public function clearCache(?Model $model = null): void
    {
        $this->compiler->clearCache($model);
    }
}

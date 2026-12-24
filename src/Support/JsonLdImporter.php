<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Support;

use Arkatek\FilamentSchemaOrg\Registry\SchemaRegistry;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;

final class JsonLdImporter
{
    /**
     * Parse raw JSON, @graph payloads, or HTML containing <script type="application/ld+json"> tags
     * into preset-mapped entity rows ready for SchemaOrgBuilder or SchemaMarkup::create().
     *
     * @return list<array{schema_type: string, payload: array<string, mixed>, is_active: bool}>
     */
    public static function parseInput(string $input, ?SchemaRegistry $registry = null): array
    {
        $registry ??= app(SchemaRegistry::class);
        $trimmed = trim($input);

        if ($trimmed === '') {
            return [];
        }

        $jsonBlocks = self::extractJsonBlocks($trimmed);
        $entities = [];

        foreach ($jsonBlocks as $decoded) {
            $nodes = [];

            if (isset($decoded['@graph']) && is_array($decoded['@graph'])) {
                foreach ($decoded['@graph'] as $node) {
                    if (is_array($node)) {
                        /** @var array<string, mixed> $node */
                        $nodes[] = $node;
                    }
                }
            } else {
                $nodes[] = $decoded;
            }

            foreach ($nodes as $node) {
                $rawType = $node['@type'] ?? null;
                $schemaType = is_string($rawType) ? trim($rawType) : '';

                if (in_array($schemaType, ['BlogPosting', 'NewsArticle'], true)) {
                    $entities[] = [
                        'schema_type' => 'Article',
                        'payload' => ModelSchemaExtractor::mapEntityToPresetPayload('Article', $node),
                        'is_active' => true,
                    ];

                    continue;
                }

                if ($schemaType !== '' && $registry->has($schemaType) && $schemaType !== 'CustomJsonLd') {
                    $entities[] = [
                        'schema_type' => $schemaType,
                        'payload' => ModelSchemaExtractor::mapEntityToPresetPayload($schemaType, $node),
                        'is_active' => true,
                    ];

                    continue;
                }

                unset($node['@context']);
                $pretty = json_encode($node, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

                $entities[] = [
                    'schema_type' => 'CustomJsonLd',
                    'payload' => [
                        'json' => is_string($pretty) ? $pretty : '{}',
                    ],
                    'is_active' => true,
                ];
            }
        }

        return $entities;
    }

    /**
     * Validate that a URL is strictly public HTTP/HTTPS to prevent SSRF attacks.
     */
    public static function isSafePublicUrl(string $url): bool
    {
        $trimmed = trim($url);

        if ($trimmed === '' || filter_var($trimmed, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));

        if (! in_array($scheme, ['http', 'https'], true)) {
            return false;
        }

        $host = strtolower((string) parse_url($trimmed, PHP_URL_HOST));

        if ($host === '' || $host === 'localhost' || str_ends_with($host, '.local') || str_ends_with($host, '.test')) {
            return false;
        }

        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            return filter_var(
                $host,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE,
            ) !== false;
        }

        return true;
    }

    /**
     * Safely fetch a public web page and import any embedded JSON-LD structured data.
     *
     * @return list<array{schema_type: string, payload: array<string, mixed>, is_active: bool}>
     */
    public static function fetchFromUrl(string $url, ?SchemaRegistry $registry = null): array
    {
        if (! self::isSafePublicUrl($url)) {
            throw new InvalidArgumentException("URL [{$url}] is not allowed for security reasons.");
        }

        $response = Http::timeout(8)->get($url);

        if (! $response->successful()) {
            return [];
        }

        return self::parseInput($response->body(), $registry);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private static function extractJsonBlocks(string $input): array
    {
        $blocks = [];

        if (str_contains(strtolower($input), 'application/ld+json')) {
            preg_match_all(
                '/<script\b[^>]*type=["\']application\/ld\+json["\'][^>]*>(.*?)<\/script>/is',
                $input,
                $matches,
            );

            foreach ($matches[1] as $rawJson) {
                $decoded = json_decode(trim($rawJson), true);

                if (is_array($decoded)) {
                    /** @var array<string, mixed> $decoded */
                    $blocks[] = $decoded;
                }
            }

            return $blocks;
        }

        $decoded = json_decode($input, true);

        if (is_array($decoded)) {
            /** @var array<string, mixed> $decoded */
            $blocks[] = $decoded;
        }

        return $blocks;
    }
}

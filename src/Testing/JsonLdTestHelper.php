<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Testing;

use PHPUnit\Framework\Assert;

final class JsonLdTestHelper
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function extractJsonLdScripts(string $html): array
    {
        $pattern = '/<script\b[^>]*type=["\']application\/ld\+json["\'][^>]*>(.*?)<\/script>/is';
        preg_match_all($pattern, $html, $matches);

        $decoded = [];

        foreach ($matches[1] as $rawJson) {
            $json = trim(html_entity_decode($rawJson, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

            if ($json === '') {
                continue;
            }

            $data = json_decode($json, true);

            Assert::assertIsArray($data, 'Rendered JSON-LD script is not valid JSON.');

            /** @var array<string, mixed> $data */
            $decoded[] = $data;
        }

        return $decoded;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function extractSchemaNodes(string $html): array
    {
        $scripts = self::extractJsonLdScripts($html);
        $nodes = [];

        foreach ($scripts as $script) {
            if (isset($script['@graph']) && is_array($script['@graph'])) {
                foreach ($script['@graph'] as $node) {
                    if (is_array($node)) {
                        /** @var array<string, mixed> $node */
                        $nodes[] = $node;
                    }
                }
            } elseif (isset($script['@type'])) {
                $nodes[] = $script;
            }
        }

        return $nodes;
    }

    /**
     * @param  list<array<string, mixed>>  $nodes
     * @return list<string>
     */
    public static function extractNodeTypes(array $nodes): array
    {
        $types = [];

        foreach ($nodes as $node) {
            $type = $node['@type'] ?? null;

            if (is_string($type) && $type !== '') {
                $types[] = $type;
            } elseif (is_array($type)) {
                foreach ($type as $item) {
                    if (is_string($item) && $item !== '') {
                        $types[] = $item;
                    }
                }
            }
        }

        return array_values(array_unique($types));
    }

    /**
     * @param  list<array<string, mixed>>  $nodes
     * @return list<array<string, mixed>>
     */
    public static function filterNodesByType(array $nodes, string $schemaType): array
    {
        $matches = [];

        foreach ($nodes as $node) {
            $type = $node['@type'] ?? null;

            if ($type === $schemaType || (is_array($type) && in_array($schemaType, $type, true))) {
                $matches[] = $node;
            }
        }

        return $matches;
    }
}

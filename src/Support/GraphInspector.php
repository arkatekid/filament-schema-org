<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Support;

final class GraphInspector
{
    /**
     * Inspect a compiled JSON-LD @graph array and resolve all @id relationships.
     *
     * @param  array<string, mixed>  $compiledGraph
     * @return array{
     *     nodes: list<array{
     *         type: string,
     *         id: string|null,
     *         label: string,
     *         outgoing: list<array{property: string, target_id: string, resolved: bool}>,
     *         incoming_count: int
     *     }>,
     *     broken_references: list<array{
     *         source_type: string,
     *         source_id: string|null,
     *         property: string,
     *         target_id: string
     *     }>
     * }
     */
    public static function inspect(array $compiledGraph): array
    {
        $rawNodes = [];

        if (isset($compiledGraph['@graph']) && is_array($compiledGraph['@graph'])) {
            foreach ($compiledGraph['@graph'] as $item) {
                if (is_array($item)) {
                    /** @var array<string, mixed> $item */
                    $rawNodes[] = $item;
                }
            }
        } elseif (isset($compiledGraph['@type'])) {
            $rawNodes[] = $compiledGraph;
        }

        /** @var array<string, bool> $knownIds */
        $knownIds = [];

        foreach ($rawNodes as $node) {
            if (isset($node['@id']) && is_string($node['@id']) && trim($node['@id']) !== '') {
                $knownIds[trim($node['@id'])] = true;
            }
        }

        /** @var array<string, int> $incomingCounts */
        $incomingCounts = [];
        $nodes = [];
        $brokenReferences = [];

        foreach ($rawNodes as $node) {
            $type = self::resolveType($node);
            $id = isset($node['@id']) && is_string($node['@id']) && trim($node['@id']) !== ''
                ? trim($node['@id'])
                : null;
            $label = self::resolveLabel($node, $type);

            $outgoing = [];

            foreach ($node as $property => $value) {
                if (str_starts_with($property, '@')) {
                    continue;
                }

                $refs = [];
                self::collectIdReferences($value, $property, $refs);

                foreach ($refs as $ref) {
                    $targetId = $ref['target_id'];
                    $resolved = isset($knownIds[$targetId]);

                    $outgoing[] = [
                        'property' => $ref['property'],
                        'target_id' => $targetId,
                        'resolved' => $resolved,
                    ];

                    if ($resolved) {
                        $incomingCounts[$targetId] = ($incomingCounts[$targetId] ?? 0) + 1;
                    } else {
                        $brokenReferences[] = [
                            'source_type' => $type,
                            'source_id' => $id,
                            'property' => $ref['property'],
                            'target_id' => $targetId,
                        ];
                    }
                }
            }

            $nodes[] = [
                'type' => $type,
                'id' => $id,
                'label' => $label,
                'outgoing' => $outgoing,
                'incoming_count' => 0,
            ];
        }

        foreach ($nodes as $index => $node) {
            if ($node['id'] !== null) {
                $nodes[$index]['incoming_count'] = $incomingCounts[$node['id']] ?? 0;
            }
        }

        return [
            'nodes' => $nodes,
            'broken_references' => $brokenReferences,
        ];
    }

    /**
     * @param  array<string, mixed>  $node
     */
    private static function resolveType(array $node): string
    {
        $type = $node['@type'] ?? null;

        if (is_string($type) && trim($type) !== '') {
            return trim($type);
        }

        if (is_array($type)) {
            $parts = array_filter($type, static fn (mixed $item): bool => is_string($item) && trim($item) !== '');

            if ($parts !== []) {
                return implode(', ', $parts);
            }
        }

        return 'Thing';
    }

    /**
     * @param  array<string, mixed>  $node
     */
    private static function resolveLabel(array $node, string $type): string
    {
        foreach (['headline', 'name', 'title'] as $key) {
            if (isset($node[$key]) && is_string($node[$key]) && trim($node[$key]) !== '') {
                return trim($node[$key]);
            }
        }

        return $type;
    }

    /**
     * @param  list<array{property: string, target_id: string}>  $refs
     */
    private static function collectIdReferences(mixed $value, string $property, array &$refs): void
    {
        if (! is_array($value)) {
            return;
        }

        // Pure @id reference object (e.g. {"@id": "https://site.com/#organization"})
        if (isset($value['@id']) && is_string($value['@id']) && trim($value['@id']) !== '') {
            if (! isset($value['@type'])) {
                $refs[] = [
                    'property' => $property,
                    'target_id' => trim($value['@id']),
                ];

                return;
            }
        }

        foreach ($value as $key => $child) {
            if (is_string($key) && str_starts_with($key, '@')) {
                continue;
            }

            $childProp = is_string($key) ? "{$property}.{$key}" : $property;
            self::collectIdReferences($child, $childProp, $refs);
        }
    }
}

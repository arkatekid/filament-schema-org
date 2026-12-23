<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Filament\Schemas\Components\Component;
use Spatie\SchemaOrg\Type;

abstract class AbstractSchemaPreset
{
    abstract public static function type(): string;

    abstract public static function label(): string;

    abstract public static function description(): string;

    /**
     * @return array<int, Component>
     */
    abstract public static function formSchema(): array;

    /**
     * @param  array<string, mixed>  $payload
     */
    abstract public static function hydrate(array $payload): Type;

    /**
     * @return list<SchemaScope>
     */
    public static function supportedScopes(): array
    {
        return [
            SchemaScope::Global,
            SchemaScope::Route,
            SchemaScope::Model,
        ];
    }

    /**
     * @return list<string>
     */
    public static function requiredFields(): array
    {
        return [];
    }

    /**
     * @return list<string>
     */
    public static function recommendedFields(): array
    {
        return [];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultPayload(): array
    {
        return [];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    protected static function stringValue(array $payload, string ...$keys): ?string
    {
        foreach ($keys as $key) {
            $value = $payload[$key] ?? null;

            if (is_string($value) && trim($value) !== '') {
                return trim($value);
            }
        }

        return null;
    }

    /**
     * Normalize a string, comma-separated string, or array of strings into a clean list.
     *
     * @param  array<string, mixed>  $payload
     * @return list<string>
     */
    protected static function stringListValue(array $payload, string ...$keys): array
    {
        foreach ($keys as $key) {
            $value = $payload[$key] ?? null;

            if (is_string($value) && trim($value) !== '') {
                return [trim($value)];
            }

            if (is_array($value)) {
                $items = [];

                foreach ($value as $item) {
                    if (is_string($item) && trim($item) !== '') {
                        $items[] = trim($item);
                    }
                }

                if ($items !== []) {
                    return $items;
                }
            }
        }

        return [];
    }
}

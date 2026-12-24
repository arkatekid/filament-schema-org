<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Arkatek\FilamentSchemaOrg\Support\RawSchemaType;
use Filament\Forms\Components\CodeEditor;
use Filament\Forms\Components\CodeEditor\Enums\Language;
use Spatie\SchemaOrg\Type;

class CustomJsonLdPreset extends AbstractSchemaPreset
{
    public static function type(): string
    {
        return 'CustomJsonLd';
    }

    public static function label(): string
    {
        return 'Custom JSON-LD';
    }

    public static function description(): string
    {
        return 'Raw JSON-LD editor with JSON syntax validation for advanced schemas.';
    }

    public static function icon(): string
    {
        return 'heroicon-o-code-bracket-square';
    }

    public static function recommendedFor(): string
    {
        return 'Best for: Developers needing custom Schema.org types';
    }

    public static function requiredFields(): array
    {
        return ['json'];
    }

    public static function formSchema(): array
    {
        return [
            CodeEditor::make('json')
                ->label(__('filament-schema-org::schema-org.presets.custom_json_ld.json.label'))
                ->helperText(__('filament-schema-org::schema-org.presets.custom_json_ld.json.helper'))
                ->language(Language::Json)
                ->required()
                ->rule('json'),
        ];
    }

    public static function hydrate(array $payload): Type
    {
        if (isset($payload['json']) && is_string($payload['json'])) {
            $decoded = json_decode($payload['json'], true);

            if (is_array($decoded)) {
                unset($decoded['@context']);

                return new RawSchemaType($decoded);
            }

            return new RawSchemaType([]);
        }

        unset($payload['@context']);

        return new RawSchemaType($payload);
    }
}

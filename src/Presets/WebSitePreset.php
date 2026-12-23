<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Filament\Forms\Components\TextInput;
use Spatie\SchemaOrg\Schema;
use Spatie\SchemaOrg\Type;

class WebSitePreset extends AbstractSchemaPreset
{
    public static function type(): string
    {
        return 'WebSite';
    }

    public static function label(): string
    {
        return 'WebSite';
    }

    public static function description(): string
    {
        return 'Website identity with optional sitelinks SearchAction.';
    }

    public static function supportedScopes(): array
    {
        return [
            SchemaScope::Global,
            SchemaScope::Route,
        ];
    }

    public static function requiredFields(): array
    {
        return ['name', 'url'];
    }

    public static function recommendedFields(): array
    {
        return ['search_url_template'];
    }

    public static function formSchema(): array
    {
        return [
            TextInput::make('name')
                ->label('Site Name')
                ->required()
                ->maxLength(255),
            TextInput::make('url')
                ->label('Site URL')
                ->url()
                ->required(),
            TextInput::make('alternate_name')
                ->label('Alternate Name'),
            TextInput::make('search_url_template')
                ->label('Search URL Template')
                ->url()
                ->placeholder('https://example.com/search?q={search_term_string}'),
            TextInput::make('search_query_input')
                ->label('Query Input Spec')
                ->default('required name=search_term_string'),
        ];
    }

    public static function hydrate(array $payload): Type
    {
        $webSite = Schema::webSite();

        if (($id = self::stringValue($payload, '@id')) !== null) {
            $webSite->setProperty('@id', $id);
        }

        if (($name = self::stringValue($payload, 'name')) !== null) {
            $webSite->name($name);
        }

        if (($url = self::stringValue($payload, 'url')) !== null) {
            $webSite->url($url);
        }

        if (($alternateName = self::stringValue($payload, 'alternate_name', 'alternateName')) !== null) {
            $webSite->alternateName($alternateName);
        }

        if (isset($payload['potentialAction']) && is_array($payload['potentialAction'])) {
            $webSite->setProperty('potentialAction', $payload['potentialAction']);
        } elseif (($searchTemplate = self::stringValue($payload, 'search_url_template')) !== null) {
            $queryInput = self::stringValue($payload, 'search_query_input') ?? 'required name=search_term_string';

            $webSite->potentialAction(
                Schema::searchAction()
                    ->target($searchTemplate)
                    ->setProperty('query-input', $queryInput)
            );
        }

        if (isset($payload['publisher']) && is_array($payload['publisher'])) {
            $webSite->setProperty('publisher', $payload['publisher']);
        }

        return $webSite;
    }
}

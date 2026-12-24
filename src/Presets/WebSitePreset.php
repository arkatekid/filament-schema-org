<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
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

    public static function icon(): string
    {
        return 'heroicon-o-globe-alt';
    }

    public static function recommendedFor(): string
    {
        return 'Best for: Site name in Google & sitelinks search box';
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
            Grid::make(2)->schema([
                TextInput::make('name')
                    ->label(__('filament-schema-org::schema-org.presets.website.name.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.website.name.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.website.name.helper'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('url')
                    ->label(__('filament-schema-org::schema-org.presets.website.url.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.website.url.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.website.url.helper'))
                    ->url()
                    ->required(),
                TextInput::make('alternate_name')
                    ->label(__('filament-schema-org::schema-org.presets.website.alternate_name.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.website.alternate_name.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.website.alternate_name.helper'))
                    ->columnSpanFull(),
            ]),
            Section::make(__('filament-schema-org::schema-org.builder.advanced_section'))
                ->description(__('filament-schema-org::schema-org.builder.advanced_description'))
                ->collapsed()
                ->compact()
                ->columns(2)
                ->schema([
                    TextInput::make('search_url_template')
                        ->label(__('filament-schema-org::schema-org.presets.website.search_url_template.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.website.search_url_template.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.website.search_url_template.helper'))
                        ->url(),
                    TextInput::make('search_query_input')
                        ->label(__('filament-schema-org::schema-org.presets.website.search_query_input.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.website.search_query_input.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.website.search_query_input.helper'))
                        ->default('required name=search_term_string'),
                ]),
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

<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Spatie\SchemaOrg\Schema;
use Spatie\SchemaOrg\Type;

class SoftwareApplicationPreset extends AbstractSchemaPreset
{
    public static function type(): string
    {
        return 'SoftwareApplication';
    }

    public static function label(): string
    {
        return 'Software / App';
    }

    public static function description(): string
    {
        return 'SaaS, web app, mobile app, or open-source software metadata.';
    }

    public static function icon(): string
    {
        return 'heroicon-o-cpu-chip';
    }

    public static function recommendedFor(): string
    {
        return 'Best for: SaaS products, mobile apps, and plugins';
    }

    public static function supportedScopes(): array
    {
        return [
            SchemaScope::Model,
            SchemaScope::Route,
            SchemaScope::Global,
        ];
    }

    public static function requiredFields(): array
    {
        return ['name', 'application_category'];
    }

    public static function recommendedFields(): array
    {
        return ['operating_system', 'price', 'url', 'description'];
    }

    public static function defaultPayload(): array
    {
        return [
            'currency' => 'USD',
            'price' => 0,
        ];
    }

    public static function formSchema(): array
    {
        return [
            Grid::make(2)->schema([
                TextInput::make('name')
                    ->label(__('filament-schema-org::schema-org.presets.software_application.name.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.software_application.name.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.software_application.name.helper'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('application_category')
                    ->label(__('filament-schema-org::schema-org.presets.software_application.application_category.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.software_application.application_category.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.software_application.application_category.helper'))
                    ->required(),
                TextInput::make('operating_system')
                    ->label(__('filament-schema-org::schema-org.presets.software_application.operating_system.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.software_application.operating_system.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.software_application.operating_system.helper')),
                TextInput::make('url')
                    ->label(__('filament-schema-org::schema-org.presets.software_application.url.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.software_application.url.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.software_application.url.helper'))
                    ->url(),
            ]),
            Section::make(__('filament-schema-org::schema-org.builder.advanced_section'))
                ->description(__('filament-schema-org::schema-org.builder.advanced_description'))
                ->collapsed()
                ->compact()
                ->columns(2)
                ->schema([
                    Textarea::make('description')
                        ->label(__('filament-schema-org::schema-org.presets.software_application.description.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.software_application.description.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.software_application.description.helper'))
                        ->rows(2)
                        ->columnSpanFull(),
                    TextInput::make('price')
                        ->label(__('filament-schema-org::schema-org.presets.software_application.price.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.software_application.price.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.software_application.price.helper'))
                        ->numeric(),
                    TextInput::make('currency')
                        ->label(__('filament-schema-org::schema-org.presets.software_application.currency.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.software_application.currency.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.software_application.currency.helper'))
                        ->default('USD')
                        ->maxLength(3),
                    TextInput::make('download_url')
                        ->label(__('filament-schema-org::schema-org.presets.software_application.download_url.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.software_application.download_url.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.software_application.download_url.helper'))
                        ->url()
                        ->columnSpanFull(),
                ]),
        ];
    }

    public static function hydrate(array $payload): Type
    {
        $app = Schema::softwareApplication();

        if (($id = self::stringValue($payload, '@id')) !== null) {
            $app->setProperty('@id', $id);
        }

        if (($name = self::stringValue($payload, 'name')) !== null) {
            $app->name($name);
        }

        if (($category = self::stringValue($payload, 'application_category', 'applicationCategory')) !== null) {
            $app->applicationCategory($category);
        }

        if (($os = self::stringValue($payload, 'operating_system', 'operatingSystem')) !== null) {
            $app->operatingSystem($os);
        }

        if (($description = self::stringValue($payload, 'description')) !== null) {
            $app->description($description);
        }

        if (($url = self::stringValue($payload, 'url')) !== null) {
            $app->url($url);
        }

        if (($downloadUrl = self::stringValue($payload, 'download_url', 'downloadUrl')) !== null) {
            $app->downloadUrl($downloadUrl);
        }

        if (isset($payload['price']) && is_numeric($payload['price'])) {
            $app->offers(
                Schema::offer()
                    ->price((float) $payload['price'])
                    ->priceCurrency(self::stringValue($payload, 'currency') ?? 'USD'),
            );
        }

        return $app;
    }
}

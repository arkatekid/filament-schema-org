<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Spatie\SchemaOrg\Schema;
use Spatie\SchemaOrg\Type;

class ServicePreset extends AbstractSchemaPreset
{
    public static function type(): string
    {
        return 'Service';
    }

    public static function label(): string
    {
        return 'Service';
    }

    public static function description(): string
    {
        return 'Service offering with type, provider, area served, and optional pricing.';
    }

    public static function icon(): string
    {
        return 'heroicon-o-wrench-screwdriver';
    }

    public static function recommendedFor(): string
    {
        return 'Best for: Agencies, consulting, and service landing pages';
    }

    public static function supportedScopes(): array
    {
        return [
            SchemaScope::Model,
            SchemaScope::Route,
        ];
    }

    public static function requiredFields(): array
    {
        return ['name'];
    }

    public static function recommendedFields(): array
    {
        return ['description', 'service_type', 'provider_name', 'area_served', 'price'];
    }

    public static function defaultPayload(): array
    {
        return [
            'currency' => 'IDR',
        ];
    }

    public static function formSchema(): array
    {
        return [
            Grid::make(2)->schema([
                TextInput::make('name')
                    ->label(__('filament-schema-org::schema-org.presets.service.name.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.service.name.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.service.name.helper'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('service_type')
                    ->label(__('filament-schema-org::schema-org.presets.service.service_type.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.service.service_type.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.service.service_type.helper')),
                Textarea::make('description')
                    ->label(__('filament-schema-org::schema-org.presets.service.description.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.service.description.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.service.description.helper'))
                    ->rows(3)
                    ->columnSpanFull(),
                TagsInput::make('area_served')
                    ->label(__('filament-schema-org::schema-org.presets.service.area_served.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.service.area_served.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.service.area_served.helper'))
                    ->splitKeys(['Tab', ','])
                    ->columnSpanFull(),
            ]),
            Section::make(__('filament-schema-org::schema-org.builder.advanced_section'))
                ->description(__('filament-schema-org::schema-org.builder.advanced_description'))
                ->collapsed()
                ->compact()
                ->columns(2)
                ->schema([
                    TextInput::make('provider_name')
                        ->label(__('filament-schema-org::schema-org.presets.service.provider_name.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.service.provider_name.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.service.provider_name.helper')),
                    TextInput::make('provider_url')
                        ->label(__('filament-schema-org::schema-org.presets.service.provider_url.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.service.provider_url.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.service.provider_url.helper'))
                        ->url(),
                    TextInput::make('price')
                        ->label(__('filament-schema-org::schema-org.presets.service.price.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.service.price.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.service.price.helper'))
                        ->numeric(),
                    TextInput::make('currency')
                        ->label(__('filament-schema-org::schema-org.presets.service.currency.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.service.currency.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.service.currency.helper'))
                        ->default('IDR')
                        ->maxLength(3),
                ]),
        ];
    }

    public static function hydrate(array $payload): Type
    {
        $service = Schema::service();

        if (($id = self::stringValue($payload, '@id')) !== null) {
            $service->setProperty('@id', $id);
        }

        if (($name = self::stringValue($payload, 'name')) !== null) {
            $service->name($name);
        }

        if (($serviceType = self::stringValue($payload, 'service_type', 'serviceType')) !== null) {
            $service->serviceType($serviceType);
        }

        if (($description = self::stringValue($payload, 'description')) !== null) {
            $service->description($description);
        }

        $areasServed = self::stringListValue($payload, 'area_served', 'areaServed');

        if ($areasServed !== []) {
            $service->setProperty('areaServed', count($areasServed) === 1 ? $areasServed[0] : $areasServed);
        }

        if (isset($payload['provider']) && is_array($payload['provider'])) {
            $service->setProperty('provider', $payload['provider']);
        } elseif (($providerName = self::stringValue($payload, 'provider_name')) !== null) {
            $provider = Schema::organization()->name($providerName);

            if (($providerUrl = self::stringValue($payload, 'provider_url')) !== null) {
                $provider->url($providerUrl);
            }

            $service->provider($provider);
        }

        if (isset($payload['offers']) && is_array($payload['offers'])) {
            $service->setProperty('offers', $payload['offers']);
        } elseif (isset($payload['price']) && is_numeric($payload['price'])) {
            $service->offers(
                Schema::offer()
                    ->price((float) $payload['price'])
                    ->priceCurrency(self::stringValue($payload, 'currency') ?? 'IDR'),
            );
        }

        return $service;
    }
}

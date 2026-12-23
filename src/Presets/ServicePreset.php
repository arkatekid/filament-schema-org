<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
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
            TextInput::make('name')
                ->label('Service Name')
                ->required()
                ->maxLength(255),
            TextInput::make('service_type')
                ->label('Service Type'),
            Textarea::make('description')
                ->label('Description')
                ->rows(3),
            TextInput::make('provider_name')
                ->label('Provider Name'),
            TextInput::make('provider_url')
                ->label('Provider URL')
                ->url(),
            TextInput::make('area_served')
                ->label('Area Served')
                ->placeholder('Indonesia'),
            TextInput::make('price')
                ->label('Starting Price')
                ->numeric(),
            TextInput::make('currency')
                ->label('Currency')
                ->default('IDR')
                ->maxLength(3),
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

        if (($areaServed = self::stringValue($payload, 'area_served', 'areaServed')) !== null) {
            $service->setProperty('areaServed', $areaServed);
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

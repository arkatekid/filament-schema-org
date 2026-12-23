<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Spatie\SchemaOrg\Schema;
use Spatie\SchemaOrg\Type;

class ProductPreset extends AbstractSchemaPreset
{
    public static function type(): string
    {
        return 'Product';
    }

    public static function label(): string
    {
        return 'Product';
    }

    public static function description(): string
    {
        return 'Product details with SKU, brand, price, currency, and availability.';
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
        return ['name', 'price', 'currency'];
    }

    public static function recommendedFields(): array
    {
        return ['description', 'image', 'sku', 'brand', 'availability'];
    }

    public static function defaultPayload(): array
    {
        return [
            'currency' => 'IDR',
            'availability' => 'https://schema.org/InStock',
        ];
    }

    public static function formSchema(): array
    {
        return [
            TextInput::make('name')
                ->label('Product Name')
                ->required()
                ->maxLength(255),
            Textarea::make('description')
                ->label('Description')
                ->rows(3),
            TextInput::make('image')
                ->label('Image URL')
                ->url(),
            TextInput::make('sku')
                ->label('SKU'),
            TextInput::make('brand')
                ->label('Brand'),
            TextInput::make('price')
                ->label('Price')
                ->numeric()
                ->required(),
            TextInput::make('currency')
                ->label('Currency')
                ->default('IDR')
                ->maxLength(3)
                ->required(),
            Select::make('availability')
                ->label('Availability')
                ->options([
                    'https://schema.org/InStock' => 'In Stock',
                    'https://schema.org/OutOfStock' => 'Out of Stock',
                    'https://schema.org/PreOrder' => 'Pre-Order',
                ])
                ->default('https://schema.org/InStock'),
            TextInput::make('offer_url')
                ->label('Offer URL')
                ->url(),
        ];
    }

    public static function hydrate(array $payload): Type
    {
        $product = Schema::product();

        if (($id = self::stringValue($payload, '@id')) !== null) {
            $product->setProperty('@id', $id);
        }

        if (($name = self::stringValue($payload, 'name')) !== null) {
            $product->name($name);
        }

        if (($description = self::stringValue($payload, 'description')) !== null) {
            $product->description($description);
        }

        if (isset($payload['image']) && (is_string($payload['image']) || is_array($payload['image']))) {
            $product->setProperty('image', $payload['image']);
        }

        if (($sku = self::stringValue($payload, 'sku')) !== null) {
            $product->sku($sku);
        }

        if (isset($payload['brand']) && is_array($payload['brand'])) {
            $product->setProperty('brand', $payload['brand']);
        } elseif (($brandName = self::stringValue($payload, 'brand')) !== null) {
            $product->brand(Schema::brand()->name($brandName));
        }

        if (isset($payload['offers']) && is_array($payload['offers'])) {
            $product->setProperty('offers', $payload['offers']);
        } elseif (isset($payload['price']) && is_numeric($payload['price'])) {
            $offer = Schema::offer()
                ->price((float) $payload['price'])
                ->priceCurrency(self::stringValue($payload, 'currency') ?? 'IDR');

            if (($availability = self::stringValue($payload, 'availability')) !== null) {
                $offer->setProperty('availability', $availability);
            }

            if (($offerUrl = self::stringValue($payload, 'offer_url')) !== null) {
                $offer->url($offerUrl);
            }

            $product->offers($offer);
        }

        return $product;
    }
}

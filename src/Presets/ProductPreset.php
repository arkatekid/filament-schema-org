<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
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

    public static function icon(): string
    {
        return 'heroicon-o-shopping-bag';
    }

    public static function recommendedFor(): string
    {
        return 'Best for: E-commerce items, packages, and pricing pages';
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
            Grid::make(2)->schema([
                TextInput::make('name')
                    ->label(__('filament-schema-org::schema-org.presets.product.name.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.product.name.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.product.name.helper'))
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label(__('filament-schema-org::schema-org.presets.product.description.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.product.description.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.product.description.helper'))
                    ->rows(3)
                    ->columnSpanFull(),
                TextInput::make('price')
                    ->label(__('filament-schema-org::schema-org.presets.product.price.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.product.price.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.product.price.helper'))
                    ->numeric()
                    ->required(),
                TextInput::make('currency')
                    ->label(__('filament-schema-org::schema-org.presets.product.currency.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.product.currency.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.product.currency.helper'))
                    ->default('IDR')
                    ->maxLength(3)
                    ->required(),
                Select::make('availability')
                    ->label(__('filament-schema-org::schema-org.presets.product.availability.label'))
                    ->helperText(__('filament-schema-org::schema-org.presets.product.availability.helper'))
                    ->options([
                        'https://schema.org/InStock' => 'In Stock',
                        'https://schema.org/OutOfStock' => 'Out of Stock',
                        'https://schema.org/PreOrder' => 'Pre-Order',
                    ])
                    ->default('https://schema.org/InStock'),
                self::makeImageInput(
                    'image',
                    __('filament-schema-org::schema-org.presets.product.image.label'),
                    __('filament-schema-org::schema-org.presets.product.image.placeholder'),
                    __('filament-schema-org::schema-org.presets.product.image.helper'),
                    multiple: true,
                ),
            ]),
            Section::make(__('filament-schema-org::schema-org.builder.advanced_section'))
                ->description(__('filament-schema-org::schema-org.builder.advanced_description'))
                ->collapsed()
                ->compact()
                ->columns(2)
                ->schema([
                    TextInput::make('sku')
                        ->label(__('filament-schema-org::schema-org.presets.product.sku.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.product.sku.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.product.sku.helper')),
                    TextInput::make('brand')
                        ->label(__('filament-schema-org::schema-org.presets.product.brand.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.product.brand.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.product.brand.helper')),
                    TextInput::make('offer_url')
                        ->label(__('filament-schema-org::schema-org.presets.product.offer_url.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.product.offer_url.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.product.offer_url.helper'))
                        ->url()
                        ->columnSpanFull(),
                ]),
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

        $images = array_map(
            static fn (string $img): string => self::mediaUrl($img),
            self::stringListValue($payload, 'image'),
        );

        if ($images !== []) {
            $product->setProperty('image', count($images) === 1 ? $images[0] : $images);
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

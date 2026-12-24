<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Spatie\SchemaOrg\Schema;
use Spatie\SchemaOrg\Type;

class LocalBusinessPreset extends AbstractSchemaPreset
{
    public static function type(): string
    {
        return 'LocalBusiness';
    }

    public static function label(): string
    {
        return 'Local Business';
    }

    public static function description(): string
    {
        return 'Physical business details with address, geo coordinates, phone, and opening hours.';
    }

    public static function icon(): string
    {
        return 'heroicon-o-map-pin';
    }

    public static function recommendedFor(): string
    {
        return 'Best for: Stores, offices, clinics, cafes, and local branches';
    }

    public static function requiredFields(): array
    {
        return ['name', 'street_address', 'address_locality'];
    }

    public static function recommendedFields(): array
    {
        return ['telephone', 'url', 'image', 'latitude', 'longitude', 'opening_hours', 'price_range', 'has_map'];
    }

    public static function defaultPayload(): array
    {
        return [
            'address_country' => 'ID',
        ];
    }

    public static function formSchema(): array
    {
        return [
            Grid::make(2)->schema([
                TextInput::make('name')
                    ->label(__('filament-schema-org::schema-org.presets.local_business.name.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.local_business.name.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.local_business.name.helper'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('telephone')
                    ->label(__('filament-schema-org::schema-org.presets.local_business.telephone.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.local_business.telephone.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.local_business.telephone.helper'))
                    ->tel(),
                TextInput::make('street_address')
                    ->label(__('filament-schema-org::schema-org.presets.local_business.street_address.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.local_business.street_address.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.local_business.street_address.helper'))
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('address_locality')
                    ->label(__('filament-schema-org::schema-org.presets.local_business.address_locality.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.local_business.address_locality.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.local_business.address_locality.helper'))
                    ->required(),
                TextInput::make('address_region')
                    ->label(__('filament-schema-org::schema-org.presets.local_business.address_region.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.local_business.address_region.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.local_business.address_region.helper')),
                TagsInput::make('opening_hours')
                    ->label(__('filament-schema-org::schema-org.presets.local_business.opening_hours.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.local_business.opening_hours.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.local_business.opening_hours.helper'))
                    ->splitKeys(['Tab', ','])
                    ->columnSpanFull(),
            ]),
            Section::make(__('filament-schema-org::schema-org.builder.advanced_section'))
                ->description(__('filament-schema-org::schema-org.builder.advanced_description'))
                ->collapsed()
                ->compact()
                ->columns(2)
                ->schema([
                    TextInput::make('url')
                        ->label(__('filament-schema-org::schema-org.presets.local_business.url.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.local_business.url.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.local_business.url.helper'))
                        ->url(),
                    TextInput::make('price_range')
                        ->label(__('filament-schema-org::schema-org.presets.local_business.price_range.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.local_business.price_range.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.local_business.price_range.helper')),
                    self::makeImageInput(
                        'image',
                        __('filament-schema-org::schema-org.presets.local_business.image.label'),
                        __('filament-schema-org::schema-org.presets.local_business.image.placeholder'),
                        __('filament-schema-org::schema-org.presets.local_business.image.helper'),
                        multiple: true,
                    )->columnSpanFull(),
                    TextInput::make('postal_code')
                        ->label(__('filament-schema-org::schema-org.presets.local_business.postal_code.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.local_business.postal_code.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.local_business.postal_code.helper')),
                    TextInput::make('address_country')
                        ->label(__('filament-schema-org::schema-org.presets.local_business.address_country.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.local_business.address_country.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.local_business.address_country.helper'))
                        ->default('ID')
                        ->maxLength(2),
                    TextInput::make('latitude')
                        ->label(__('filament-schema-org::schema-org.presets.local_business.latitude.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.local_business.latitude.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.local_business.latitude.helper'))
                        ->numeric(),
                    TextInput::make('longitude')
                        ->label(__('filament-schema-org::schema-org.presets.local_business.longitude.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.local_business.longitude.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.local_business.longitude.helper'))
                        ->numeric(),
                    TextInput::make('has_map')
                        ->label(__('filament-schema-org::schema-org.presets.local_business.has_map.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.local_business.has_map.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.local_business.has_map.helper'))
                        ->url()
                        ->columnSpanFull(),
                ]),
        ];
    }

    public static function hydrate(array $payload): Type
    {
        $business = Schema::localBusiness();

        if (($id = self::stringValue($payload, '@id')) !== null) {
            $business->setProperty('@id', $id);
        }

        if (($name = self::stringValue($payload, 'name')) !== null) {
            $business->name($name);
        }

        if (($url = self::stringValue($payload, 'url')) !== null) {
            $business->url($url);
        }

        $images = array_map(
            static fn (string $img): string => self::mediaUrl($img),
            self::stringListValue($payload, 'image'),
        );

        if ($images !== []) {
            $business->setProperty('image', count($images) === 1 ? $images[0] : $images);
        }

        if (($telephone = self::stringValue($payload, 'telephone')) !== null) {
            $business->telephone($telephone);
        }

        if (($priceRange = self::stringValue($payload, 'price_range', 'priceRange')) !== null) {
            $business->priceRange($priceRange);
        }

        if (($hasMap = self::stringValue($payload, 'has_map', 'hasMap')) !== null) {
            $business->hasMap($hasMap);
        }

        if (isset($payload['address']) && is_array($payload['address'])) {
            $business->setProperty('address', $payload['address']);
        } else {
            $street = self::stringValue($payload, 'street_address');
            $locality = self::stringValue($payload, 'address_locality');
            $region = self::stringValue($payload, 'address_region');
            $postalCode = self::stringValue($payload, 'postal_code');
            $country = self::stringValue($payload, 'address_country');

            if ($street !== null || $locality !== null || $region !== null || $postalCode !== null) {
                $address = Schema::postalAddress();

                if ($street !== null) {
                    $address->streetAddress($street);
                }

                if ($locality !== null) {
                    $address->addressLocality($locality);
                }

                if ($region !== null) {
                    $address->addressRegion($region);
                }

                if ($postalCode !== null) {
                    $address->postalCode($postalCode);
                }

                $address->addressCountry($country ?? 'ID');
                $business->address($address);
            }
        }

        if (isset($payload['geo']) && is_array($payload['geo'])) {
            $business->setProperty('geo', $payload['geo']);
        } elseif (isset($payload['latitude'], $payload['longitude']) && is_numeric($payload['latitude']) && is_numeric($payload['longitude'])) {
            $business->geo(
                Schema::geoCoordinates()
                    ->latitude((float) $payload['latitude'])
                    ->longitude((float) $payload['longitude']),
            );
        }

        if (isset($payload['openingHours'])) {
            $business->setProperty('openingHours', $payload['openingHours']);
        } else {
            $hours = self::stringListValue($payload, 'opening_hours');

            if ($hours !== []) {
                $business->openingHours($hours);
            }
        }

        return $business;
    }
}

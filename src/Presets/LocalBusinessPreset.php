<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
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
            TextInput::make('name')
                ->label('Business Name')
                ->required()
                ->maxLength(255),
            TextInput::make('url')
                ->label('Website URL')
                ->url(),
            TextInput::make('image')
                ->label('Image URL')
                ->url(),
            TextInput::make('telephone')
                ->label('Telephone')
                ->tel(),
            TextInput::make('price_range')
                ->label('Price Range')
                ->placeholder('$$'),
            TextInput::make('street_address')
                ->label('Street Address')
                ->required(),
            TextInput::make('address_locality')
                ->label('City / Locality')
                ->required(),
            TextInput::make('address_region')
                ->label('Province / Region'),
            TextInput::make('postal_code')
                ->label('Postal Code'),
            TextInput::make('address_country')
                ->label('Country Code')
                ->default('ID')
                ->maxLength(2),
            TextInput::make('latitude')
                ->label('Latitude')
                ->numeric(),
            TextInput::make('longitude')
                ->label('Longitude')
                ->numeric(),
            TagsInput::make('opening_hours')
                ->label('Opening Hours')
                ->placeholder('Mo-Fr 09:00-17:00'),
            TextInput::make('has_map')
                ->label('Map URL')
                ->url(),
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

        if (isset($payload['image']) && (is_string($payload['image']) || is_array($payload['image']))) {
            $business->setProperty('image', $payload['image']);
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
        } elseif (isset($payload['opening_hours']) && is_array($payload['opening_hours'])) {
            $hours = array_values(array_filter(
                $payload['opening_hours'],
                fn (mixed $item): bool => is_string($item) && trim($item) !== '',
            ));

            if ($hours !== []) {
                $business->openingHours($hours);
            }
        }

        return $business;
    }
}

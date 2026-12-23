<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Spatie\SchemaOrg\Schema;
use Spatie\SchemaOrg\Type;

class OrganizationPreset extends AbstractSchemaPreset
{
    public static function type(): string
    {
        return 'Organization';
    }

    public static function label(): string
    {
        return 'Organization';
    }

    public static function description(): string
    {
        return 'Global site identity with name, URL, logo, social profiles, and contact details.';
    }

    public static function requiredFields(): array
    {
        return ['name', 'url'];
    }

    public static function recommendedFields(): array
    {
        return ['logo', 'sameAs', 'contact_telephone'];
    }

    public static function formSchema(): array
    {
        return [
            TextInput::make('name')
                ->label('Organization Name')
                ->required()
                ->maxLength(255),
            TextInput::make('url')
                ->label('Website URL')
                ->url()
                ->required(),
            TextInput::make('logo')
                ->label('Logo URL')
                ->url(),
            TagsInput::make('sameAs')
                ->label('Social Profiles (sameAs)')
                ->placeholder('https://github.com/arkatekid'),
            TextInput::make('contact_telephone')
                ->label('Contact Telephone')
                ->tel(),
            TextInput::make('contact_type')
                ->label('Contact Type')
                ->default('customer service'),
            TextInput::make('contact_email')
                ->label('Contact Email')
                ->email(),
        ];
    }

    public static function hydrate(array $payload): Type
    {
        $organization = Schema::organization();

        if (($id = self::stringValue($payload, '@id')) !== null) {
            $organization->setProperty('@id', $id);
        }

        if (($name = self::stringValue($payload, 'name')) !== null) {
            $organization->name($name);
        }

        if (($url = self::stringValue($payload, 'url')) !== null) {
            $organization->url($url);
        }

        if (($logo = self::stringValue($payload, 'logo')) !== null) {
            $organization->logo($logo);
        }

        if (isset($payload['sameAs']) && is_array($payload['sameAs'])) {
            $sameAs = array_values(array_filter(
                $payload['sameAs'],
                fn (mixed $item): bool => is_string($item) && trim($item) !== '',
            ));

            if ($sameAs !== []) {
                $organization->sameAs($sameAs);
            }
        }

        if (isset($payload['contactPoint']) && is_array($payload['contactPoint'])) {
            $organization->setProperty('contactPoint', $payload['contactPoint']);
        } else {
            $telephone = self::stringValue($payload, 'contact_telephone');
            $email = self::stringValue($payload, 'contact_email');

            if ($telephone !== null || $email !== null) {
                $contactPoint = Schema::contactPoint();

                if ($telephone !== null) {
                    $contactPoint->telephone($telephone);
                }

                if ($email !== null) {
                    $contactPoint->email($email);
                }

                $contactPoint->contactType(self::stringValue($payload, 'contact_type') ?? 'customer service');
                $organization->contactPoint($contactPoint);
            }
        }

        return $organization;
    }
}

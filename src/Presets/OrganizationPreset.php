<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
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

    public static function icon(): string
    {
        return 'heroicon-o-building-office-2';
    }

    public static function recommendedFor(): string
    {
        return 'Best for: Company homepage & global brand identity';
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
            Grid::make(2)->schema([
                TextInput::make('name')
                    ->label(__('filament-schema-org::schema-org.presets.organization.name.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.organization.name.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.organization.name.helper'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('url')
                    ->label(__('filament-schema-org::schema-org.presets.organization.url.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.organization.url.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.organization.url.helper'))
                    ->url()
                    ->required(),
                self::makeImageInput(
                    'logo',
                    __('filament-schema-org::schema-org.presets.organization.logo.label'),
                    __('filament-schema-org::schema-org.presets.organization.logo.placeholder'),
                    __('filament-schema-org::schema-org.presets.organization.logo.helper'),
                ),
                TagsInput::make('sameAs')
                    ->label(__('filament-schema-org::schema-org.presets.organization.sameAs.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.organization.sameAs.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.organization.sameAs.helper'))
                    ->splitKeys(['Tab', ',']),
            ]),
            Section::make(__('filament-schema-org::schema-org.builder.advanced_section'))
                ->description(__('filament-schema-org::schema-org.builder.advanced_description'))
                ->collapsed()
                ->compact()
                ->columns(2)
                ->schema([
                    TextInput::make('contact_telephone')
                        ->label(__('filament-schema-org::schema-org.presets.organization.contact_telephone.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.organization.contact_telephone.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.organization.contact_telephone.helper'))
                        ->tel(),
                    Select::make('contact_type')
                        ->label(__('filament-schema-org::schema-org.presets.organization.contact_type.label'))
                        ->helperText(__('filament-schema-org::schema-org.presets.organization.contact_type.helper'))
                        ->options([
                            'customer service' => __('filament-schema-org::schema-org.presets.organization.contact_type.options.customer service'),
                            'technical support' => __('filament-schema-org::schema-org.presets.organization.contact_type.options.technical support'),
                            'sales' => __('filament-schema-org::schema-org.presets.organization.contact_type.options.sales'),
                            'billing support' => __('filament-schema-org::schema-org.presets.organization.contact_type.options.billing support'),
                            'reservations' => __('filament-schema-org::schema-org.presets.organization.contact_type.options.reservations'),
                        ])
                        ->default('customer service'),
                    TextInput::make('contact_email')
                        ->label(__('filament-schema-org::schema-org.presets.organization.contact_email.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.organization.contact_email.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.organization.contact_email.helper'))
                        ->email()
                        ->columnSpanFull(),
                ]),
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
            $organization->logo(self::mediaUrl($logo));
        }

        $sameAs = self::stringListValue($payload, 'sameAs');

        if ($sameAs !== []) {
            $organization->sameAs($sameAs);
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

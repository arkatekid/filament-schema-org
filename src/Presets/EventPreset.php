<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Spatie\SchemaOrg\Schema;
use Spatie\SchemaOrg\Type;

class EventPreset extends AbstractSchemaPreset
{
    public static function type(): string
    {
        return 'Event';
    }

    public static function label(): string
    {
        return 'Event';
    }

    public static function description(): string
    {
        return 'In-person or online events with start/end dates, venue, and ticket pricing.';
    }

    public static function icon(): string
    {
        return 'heroicon-o-calendar-days';
    }

    public static function recommendedFor(): string
    {
        return 'Best for: Webinars, seminars, meetups, and conferences';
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
        return ['name', 'start_date', 'location_name'];
    }

    public static function recommendedFields(): array
    {
        return ['end_date', 'description', 'image', 'url', 'price'];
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
                    ->label(__('filament-schema-org::schema-org.presets.event.name.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.event.name.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.event.name.helper'))
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                DateTimePicker::make('start_date')
                    ->label(__('filament-schema-org::schema-org.presets.event.start_date.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.event.start_date.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.event.start_date.helper'))
                    ->required(),
                DateTimePicker::make('end_date')
                    ->label(__('filament-schema-org::schema-org.presets.event.end_date.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.event.end_date.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.event.end_date.helper')),
                TextInput::make('location_name')
                    ->label(__('filament-schema-org::schema-org.presets.event.location_name.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.event.location_name.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.event.location_name.helper'))
                    ->required(),
                TextInput::make('location_address')
                    ->label(__('filament-schema-org::schema-org.presets.event.location_address.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.event.location_address.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.event.location_address.helper')),
            ]),
            Section::make(__('filament-schema-org::schema-org.builder.advanced_section'))
                ->description(__('filament-schema-org::schema-org.builder.advanced_description'))
                ->collapsed()
                ->compact()
                ->columns(2)
                ->schema([
                    Textarea::make('description')
                        ->label(__('filament-schema-org::schema-org.presets.event.description.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.event.description.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.event.description.helper'))
                        ->rows(3)
                        ->columnSpanFull(),
                    self::makeImageInput(
                        'image',
                        __('filament-schema-org::schema-org.presets.event.image.label'),
                        __('filament-schema-org::schema-org.presets.event.image.placeholder'),
                        __('filament-schema-org::schema-org.presets.event.image.helper'),
                    ),
                    TextInput::make('url')
                        ->label(__('filament-schema-org::schema-org.presets.event.url.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.event.url.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.event.url.helper'))
                        ->url(),
                    TextInput::make('price')
                        ->label(__('filament-schema-org::schema-org.presets.event.price.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.event.price.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.event.price.helper'))
                        ->numeric(),
                    TextInput::make('currency')
                        ->label(__('filament-schema-org::schema-org.presets.event.currency.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.event.currency.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.event.currency.helper'))
                        ->default('IDR')
                        ->maxLength(3),
                ]),
        ];
    }

    public static function hydrate(array $payload): Type
    {
        $event = Schema::event();

        if (($id = self::stringValue($payload, '@id')) !== null) {
            $event->setProperty('@id', $id);
        }

        if (($name = self::stringValue($payload, 'name')) !== null) {
            $event->name($name);
        }

        if (($description = self::stringValue($payload, 'description')) !== null) {
            $event->description($description);
        }

        if (($startDate = self::stringValue($payload, 'start_date', 'startDate')) !== null) {
            $event->setProperty('startDate', $startDate);
        }

        if (($endDate = self::stringValue($payload, 'end_date', 'endDate')) !== null) {
            $event->setProperty('endDate', $endDate);
        }

        if (($image = self::stringValue($payload, 'image')) !== null) {
            $event->setProperty('image', self::mediaUrl($image));
        }

        if (($url = self::stringValue($payload, 'url')) !== null) {
            $event->url($url);
        }

        if (($locationName = self::stringValue($payload, 'location_name')) !== null) {
            $place = Schema::place()->name($locationName);

            if (($locationAddress = self::stringValue($payload, 'location_address')) !== null) {
                $place->setProperty('address', $locationAddress);
            }

            $event->location($place);
        }

        if (isset($payload['price']) && is_numeric($payload['price'])) {
            $event->offers(
                Schema::offer()
                    ->price((float) $payload['price'])
                    ->priceCurrency(self::stringValue($payload, 'currency') ?? 'IDR'),
            );
        }

        return $event;
    }
}

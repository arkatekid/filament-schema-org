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

class CoursePreset extends AbstractSchemaPreset
{
    public static function type(): string
    {
        return 'Course';
    }

    public static function label(): string
    {
        return 'Course';
    }

    public static function description(): string
    {
        return 'Online or offline course details with provider, URL, and optional pricing.';
    }

    public static function icon(): string
    {
        return 'heroicon-o-academic-cap';
    }

    public static function recommendedFor(): string
    {
        return 'Best for: Academies, bootcamps, workshops, and online courses';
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
        return ['name', 'description'];
    }

    public static function recommendedFields(): array
    {
        return ['provider_name', 'url', 'price'];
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
                    ->label(__('filament-schema-org::schema-org.presets.course.name.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.course.name.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.course.name.helper'))
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label(__('filament-schema-org::schema-org.presets.course.description.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.course.description.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.course.description.helper'))
                    ->rows(3)
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('provider_name')
                    ->label(__('filament-schema-org::schema-org.presets.course.provider_name.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.course.provider_name.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.course.provider_name.helper')),
                TextInput::make('url')
                    ->label(__('filament-schema-org::schema-org.presets.course.url.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.course.url.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.course.url.helper'))
                    ->url(),
            ]),
            Section::make(__('filament-schema-org::schema-org.builder.advanced_section'))
                ->description(__('filament-schema-org::schema-org.builder.advanced_description'))
                ->collapsed()
                ->compact()
                ->columns(2)
                ->schema([
                    TextInput::make('provider_url')
                        ->label(__('filament-schema-org::schema-org.presets.course.provider_url.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.course.provider_url.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.course.provider_url.helper'))
                        ->url()
                        ->columnSpanFull(),
                    TextInput::make('price')
                        ->label(__('filament-schema-org::schema-org.presets.course.price.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.course.price.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.course.price.helper'))
                        ->numeric(),
                    TextInput::make('currency')
                        ->label(__('filament-schema-org::schema-org.presets.course.currency.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.course.currency.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.course.currency.helper'))
                        ->default('IDR')
                        ->maxLength(3),
                ]),
        ];
    }

    public static function hydrate(array $payload): Type
    {
        $course = Schema::course();

        if (($id = self::stringValue($payload, '@id')) !== null) {
            $course->setProperty('@id', $id);
        }

        if (($name = self::stringValue($payload, 'name')) !== null) {
            $course->name($name);
        }

        if (($description = self::stringValue($payload, 'description')) !== null) {
            $course->description($description);
        }

        if (($url = self::stringValue($payload, 'url')) !== null) {
            $course->url($url);
        }

        if (($providerName = self::stringValue($payload, 'provider_name')) !== null) {
            $provider = Schema::organization()->name($providerName);

            if (($providerUrl = self::stringValue($payload, 'provider_url')) !== null) {
                $provider->url($providerUrl);
            }

            $course->provider($provider);
        }

        if (isset($payload['price']) && is_numeric($payload['price'])) {
            $course->offers(
                Schema::offer()
                    ->price((float) $payload['price'])
                    ->priceCurrency(self::stringValue($payload, 'currency') ?? 'IDR'),
            );
        }

        return $course;
    }
}

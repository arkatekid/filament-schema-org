<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Spatie\SchemaOrg\Schema;
use Spatie\SchemaOrg\Type;

class BreadcrumbListPreset extends AbstractSchemaPreset
{
    public static function type(): string
    {
        return 'BreadcrumbList';
    }

    public static function label(): string
    {
        return 'BreadcrumbList';
    }

    public static function description(): string
    {
        return 'Ordered navigation trail for rich breadcrumb snippets.';
    }

    public static function icon(): string
    {
        return 'heroicon-o-chevron-right';
    }

    public static function recommendedFor(): string
    {
        return 'Best for: Showing navigation hierarchy in Google results';
    }

    public static function supportedScopes(): array
    {
        return [
            SchemaScope::Route,
            SchemaScope::Model,
        ];
    }

    public static function requiredFields(): array
    {
        return ['items'];
    }

    public static function formSchema(): array
    {
        return [
            Repeater::make('items')
                ->label(__('filament-schema-org::schema-org.presets.breadcrumb.items.label'))
                ->helperText(__('filament-schema-org::schema-org.presets.breadcrumb.items.helper'))
                ->schema([
                    TextInput::make('name')
                        ->label(__('filament-schema-org::schema-org.presets.breadcrumb.name.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.breadcrumb.name.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.breadcrumb.name.helper'))
                        ->required(),
                    TextInput::make('url')
                        ->label(__('filament-schema-org::schema-org.presets.breadcrumb.url.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.breadcrumb.url.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.breadcrumb.url.helper'))
                        ->url(),
                ])
                ->reorderable()
                ->defaultItems(1),
        ];
    }

    public static function hydrate(array $payload): Type
    {
        $breadcrumb = Schema::breadcrumbList();

        if (($id = self::stringValue($payload, '@id')) !== null) {
            $breadcrumb->setProperty('@id', $id);
        }

        if (isset($payload['itemListElement']) && is_array($payload['itemListElement'])) {
            $breadcrumb->setProperty('itemListElement', $payload['itemListElement']);

            return $breadcrumb;
        }

        $rawItems = $payload['items'] ?? [];
        $elements = [];

        if (is_array($rawItems)) {
            $position = 1;

            foreach ($rawItems as $rawItem) {
                if (! is_array($rawItem)) {
                    continue;
                }

                $name = self::stringValue($rawItem, 'name');

                if ($name === null) {
                    continue;
                }

                $listItem = Schema::listItem()
                    ->position($position)
                    ->name($name);

                if (($url = self::stringValue($rawItem, 'url', 'item')) !== null) {
                    $listItem->setProperty('item', $url);
                }

                $elements[] = $listItem;
                $position++;
            }
        }

        if ($elements !== []) {
            $breadcrumb->itemListElement($elements);
        }

        return $breadcrumb;
    }
}

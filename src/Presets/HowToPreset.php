<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Spatie\SchemaOrg\Schema;
use Spatie\SchemaOrg\Type;

class HowToPreset extends AbstractSchemaPreset
{
    public static function type(): string
    {
        return 'HowTo';
    }

    public static function label(): string
    {
        return 'How-To Guide';
    }

    public static function description(): string
    {
        return 'Step-by-step instructions for tutorials and DIY guides.';
    }

    public static function icon(): string
    {
        return 'heroicon-o-list-bullet';
    }

    public static function recommendedFor(): string
    {
        return 'Best for: Tutorials, recipes, and step-by-step documentation';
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
        return ['name', 'steps'];
    }

    public static function recommendedFields(): array
    {
        return ['description', 'total_time', 'image'];
    }

    public static function formSchema(): array
    {
        return [
            Grid::make(2)->schema([
                TextInput::make('name')
                    ->label(__('filament-schema-org::schema-org.presets.how_to.name.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.how_to.name.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.how_to.name.helper'))
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label(__('filament-schema-org::schema-org.presets.how_to.description.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.how_to.description.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.how_to.description.helper'))
                    ->rows(2)
                    ->columnSpanFull(),
                Repeater::make('steps')
                    ->label(__('filament-schema-org::schema-org.presets.how_to.steps.label'))
                    ->helperText(__('filament-schema-org::schema-org.presets.how_to.steps.helper'))
                    ->schema([
                        TextInput::make('name')
                            ->label(__('filament-schema-org::schema-org.presets.how_to.step_name.label'))
                            ->placeholder(__('filament-schema-org::schema-org.presets.how_to.step_name.placeholder'))
                            ->helperText(__('filament-schema-org::schema-org.presets.how_to.step_name.helper'))
                            ->required(),
                        Textarea::make('text')
                            ->label(__('filament-schema-org::schema-org.presets.how_to.step_text.label'))
                            ->placeholder(__('filament-schema-org::schema-org.presets.how_to.step_text.placeholder'))
                            ->helperText(__('filament-schema-org::schema-org.presets.how_to.step_text.helper'))
                            ->rows(2)
                            ->required(),
                    ])
                    ->reorderable()
                    ->defaultItems(1)
                    ->columnSpanFull(),
            ]),
            Section::make(__('filament-schema-org::schema-org.builder.advanced_section'))
                ->description(__('filament-schema-org::schema-org.builder.advanced_description'))
                ->collapsed()
                ->compact()
                ->columns(2)
                ->schema([
                    TextInput::make('total_time')
                        ->label(__('filament-schema-org::schema-org.presets.how_to.total_time.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.how_to.total_time.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.how_to.total_time.helper')),
                    self::makeImageInput(
                        'image',
                        __('filament-schema-org::schema-org.presets.how_to.image.label'),
                        __('filament-schema-org::schema-org.presets.how_to.image.placeholder'),
                        __('filament-schema-org::schema-org.presets.how_to.image.helper'),
                    ),
                ]),
        ];
    }

    public static function hydrate(array $payload): Type
    {
        $howTo = Schema::howTo();

        if (($id = self::stringValue($payload, '@id')) !== null) {
            $howTo->setProperty('@id', $id);
        }

        if (($name = self::stringValue($payload, 'name')) !== null) {
            $howTo->name($name);
        }

        if (($description = self::stringValue($payload, 'description')) !== null) {
            $howTo->description($description);
        }

        if (($totalTime = self::stringValue($payload, 'total_time', 'totalTime')) !== null) {
            $howTo->setProperty('totalTime', $totalTime);
        }

        if (($image = self::stringValue($payload, 'image')) !== null) {
            $howTo->setProperty('image', self::mediaUrl($image));
        }

        $rawSteps = $payload['steps'] ?? [];
        $steps = [];

        if (is_array($rawSteps)) {
            $position = 1;

            foreach ($rawSteps as $item) {
                if (! is_array($item)) {
                    continue;
                }

                $stepName = self::stringValue($item, 'name');
                $stepText = self::stringValue($item, 'text');

                if ($stepName === null && $stepText === null) {
                    continue;
                }

                $step = Schema::howToStep()->position($position);

                if ($stepName !== null) {
                    $step->name($stepName);
                }

                if ($stepText !== null) {
                    $step->text($stepText);
                }

                $steps[] = $step;
                $position++;
            }
        }

        if ($steps !== []) {
            $howTo->step($steps);
        }

        return $howTo;
    }
}

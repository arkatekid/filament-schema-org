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

class VideoObjectPreset extends AbstractSchemaPreset
{
    public static function type(): string
    {
        return 'VideoObject';
    }

    public static function label(): string
    {
        return 'Video';
    }

    public static function description(): string
    {
        return 'Video structured data with thumbnail, upload date, duration, and embed URL.';
    }

    public static function icon(): string
    {
        return 'heroicon-o-play-circle';
    }

    public static function recommendedFor(): string
    {
        return 'Best for: Video pages, demos, and embedded tutorials';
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
        return ['name', 'description', 'thumbnail_url', 'upload_date'];
    }

    public static function recommendedFields(): array
    {
        return ['duration', 'content_url', 'embed_url'];
    }

    public static function formSchema(): array
    {
        return [
            Grid::make(2)->schema([
                TextInput::make('name')
                    ->label(__('filament-schema-org::schema-org.presets.video_object.name.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.video_object.name.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.video_object.name.helper'))
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label(__('filament-schema-org::schema-org.presets.video_object.description.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.video_object.description.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.video_object.description.helper'))
                    ->rows(2)
                    ->required()
                    ->columnSpanFull(),
                self::makeImageInput(
                    'thumbnail_url',
                    __('filament-schema-org::schema-org.presets.video_object.thumbnail_url.label'),
                    __('filament-schema-org::schema-org.presets.video_object.thumbnail_url.placeholder'),
                    __('filament-schema-org::schema-org.presets.video_object.thumbnail_url.helper'),
                ),
                DateTimePicker::make('upload_date')
                    ->label(__('filament-schema-org::schema-org.presets.video_object.upload_date.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.video_object.upload_date.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.video_object.upload_date.helper'))
                    ->required(),
            ]),
            Section::make(__('filament-schema-org::schema-org.builder.advanced_section'))
                ->description(__('filament-schema-org::schema-org.builder.advanced_description'))
                ->collapsed()
                ->compact()
                ->columns(2)
                ->schema([
                    TextInput::make('duration')
                        ->label(__('filament-schema-org::schema-org.presets.video_object.duration.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.video_object.duration.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.video_object.duration.helper')),
                    TextInput::make('content_url')
                        ->label(__('filament-schema-org::schema-org.presets.video_object.content_url.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.video_object.content_url.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.video_object.content_url.helper'))
                        ->url(),
                    TextInput::make('embed_url')
                        ->label(__('filament-schema-org::schema-org.presets.video_object.embed_url.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.video_object.embed_url.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.video_object.embed_url.helper'))
                        ->url()
                        ->columnSpanFull(),
                ]),
        ];
    }

    public static function hydrate(array $payload): Type
    {
        $video = Schema::videoObject();

        if (($id = self::stringValue($payload, '@id')) !== null) {
            $video->setProperty('@id', $id);
        }

        if (($name = self::stringValue($payload, 'name')) !== null) {
            $video->name($name);
        }

        if (($description = self::stringValue($payload, 'description')) !== null) {
            $video->description($description);
        }

        if (($thumbnail = self::stringValue($payload, 'thumbnail_url', 'thumbnailUrl')) !== null) {
            $video->setProperty('thumbnailUrl', self::mediaUrl($thumbnail));
        }

        if (($uploadDate = self::stringValue($payload, 'upload_date', 'uploadDate')) !== null) {
            $video->setProperty('uploadDate', $uploadDate);
        }

        if (($duration = self::stringValue($payload, 'duration')) !== null) {
            $video->setProperty('duration', $duration);
        }

        if (($contentUrl = self::stringValue($payload, 'content_url', 'contentUrl')) !== null) {
            $video->contentUrl($contentUrl);
        }

        if (($embedUrl = self::stringValue($payload, 'embed_url', 'embedUrl')) !== null) {
            $video->embedUrl($embedUrl);
        }

        return $video;
    }
}

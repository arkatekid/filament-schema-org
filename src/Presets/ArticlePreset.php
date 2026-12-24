<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Spatie\SchemaOrg\Schema;
use Spatie\SchemaOrg\Type;

class ArticlePreset extends AbstractSchemaPreset
{
    public static function type(): string
    {
        return 'Article';
    }

    public static function label(): string
    {
        return 'Article / BlogPosting';
    }

    public static function description(): string
    {
        return 'Editorial content schema supporting Article, BlogPosting, and NewsArticle.';
    }

    public static function icon(): string
    {
        return 'heroicon-o-document-text';
    }

    public static function recommendedFor(): string
    {
        return 'Best for: Blog posts, guides, tutorials, and news articles';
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
        return ['headline', 'author_name', 'date_published'];
    }

    public static function recommendedFields(): array
    {
        return ['description', 'image', 'date_modified'];
    }

    public static function defaultPayload(): array
    {
        return [
            'article_type' => 'Article',
        ];
    }

    public static function formSchema(): array
    {
        return [
            Grid::make(2)->schema([
                Select::make('article_type')
                    ->label(__('filament-schema-org::schema-org.presets.article.article_type.label'))
                    ->helperText(__('filament-schema-org::schema-org.presets.article.article_type.helper'))
                    ->options([
                        'Article' => 'Article',
                        'BlogPosting' => 'BlogPosting',
                        'NewsArticle' => 'NewsArticle',
                    ])
                    ->default('Article')
                    ->required(),
                TextInput::make('author_name')
                    ->label(__('filament-schema-org::schema-org.presets.article.author_name.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.article.author_name.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.article.author_name.helper'))
                    ->required(),
                TextInput::make('headline')
                    ->label(__('filament-schema-org::schema-org.presets.article.headline.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.article.headline.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.article.headline.helper'))
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label(__('filament-schema-org::schema-org.presets.article.description.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.article.description.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.article.description.helper'))
                    ->rows(3)
                    ->columnSpanFull(),
                self::makeImageInput(
                    'image',
                    __('filament-schema-org::schema-org.presets.article.image.label'),
                    __('filament-schema-org::schema-org.presets.article.image.placeholder'),
                    __('filament-schema-org::schema-org.presets.article.image.helper'),
                    multiple: true,
                )->columnSpanFull(),
                DateTimePicker::make('date_published')
                    ->label(__('filament-schema-org::schema-org.presets.article.date_published.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.article.date_published.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.article.date_published.helper')),
                DateTimePicker::make('date_modified')
                    ->label(__('filament-schema-org::schema-org.presets.article.date_modified.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.article.date_modified.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.article.date_modified.helper')),
            ]),
            Section::make(__('filament-schema-org::schema-org.builder.advanced_section'))
                ->description(__('filament-schema-org::schema-org.builder.advanced_description'))
                ->collapsed()
                ->compact()
                ->schema([
                    TextInput::make('author_url')
                        ->label(__('filament-schema-org::schema-org.presets.article.author_url.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.article.author_url.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.article.author_url.helper'))
                        ->url(),
                ]),
        ];
    }

    public static function hydrate(array $payload): Type
    {
        $articleType = self::stringValue($payload, 'article_type', '@type') ?? 'Article';

        $article = match ($articleType) {
            'BlogPosting' => Schema::blogPosting(),
            'NewsArticle' => Schema::newsArticle(),
            default => Schema::article(),
        };

        if (($id = self::stringValue($payload, '@id')) !== null) {
            $article->setProperty('@id', $id);
        }

        if (($headline = self::stringValue($payload, 'headline')) !== null) {
            $article->headline($headline);
        }

        if (($description = self::stringValue($payload, 'description')) !== null) {
            $article->description($description);
        }

        $images = array_map(
            static fn (string $img): string => self::mediaUrl($img),
            self::stringListValue($payload, 'image'),
        );

        if ($images !== []) {
            $article->setProperty('image', count($images) === 1 ? $images[0] : $images);
        }

        if (isset($payload['author']) && is_array($payload['author'])) {
            $article->setProperty('author', $payload['author']);
        } elseif (($authorName = self::stringValue($payload, 'author_name')) !== null) {
            $person = Schema::person()->name($authorName);

            if (($authorUrl = self::stringValue($payload, 'author_url')) !== null) {
                $person->url($authorUrl);
            }

            $article->author($person);
        }

        if (($datePublished = self::stringValue($payload, 'date_published', 'datePublished')) !== null) {
            $article->setProperty('datePublished', $datePublished);
        }

        if (($dateModified = self::stringValue($payload, 'date_modified', 'dateModified')) !== null) {
            $article->setProperty('dateModified', $dateModified);
        }

        if (isset($payload['publisher']) && is_array($payload['publisher'])) {
            $article->setProperty('publisher', $payload['publisher']);
        }

        return $article;
    }
}

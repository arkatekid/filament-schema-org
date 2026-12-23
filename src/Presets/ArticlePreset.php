<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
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
            Select::make('article_type')
                ->label('Article Type')
                ->options([
                    'Article' => 'Article',
                    'BlogPosting' => 'BlogPosting',
                    'NewsArticle' => 'NewsArticle',
                ])
                ->default('Article')
                ->required(),
            TextInput::make('headline')
                ->label('Headline')
                ->required()
                ->maxLength(255),
            Textarea::make('description')
                ->label('Description')
                ->rows(3),
            TextInput::make('image')
                ->label('Featured Image URL')
                ->url(),
            TextInput::make('author_name')
                ->label('Author Name')
                ->required(),
            TextInput::make('author_url')
                ->label('Author URL')
                ->url(),
            DateTimePicker::make('date_published')
                ->label('Date Published'),
            DateTimePicker::make('date_modified')
                ->label('Date Modified'),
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

        if (isset($payload['image']) && (is_string($payload['image']) || is_array($payload['image']))) {
            $article->setProperty('image', $payload['image']);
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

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

class ReviewPreset extends AbstractSchemaPreset
{
    public static function type(): string
    {
        return 'Review';
    }

    public static function label(): string
    {
        return 'Review & Rating';
    }

    public static function description(): string
    {
        return 'Customer review and star rating markup for rich snippets.';
    }

    public static function icon(): string
    {
        return 'heroicon-o-star';
    }

    public static function recommendedFor(): string
    {
        return 'Best for: Testimonials, product reviews, and rated items';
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
        return ['item_name', 'rating_value', 'author_name'];
    }

    public static function recommendedFields(): array
    {
        return ['review_body', 'best_rating'];
    }

    public static function defaultPayload(): array
    {
        return [
            'best_rating' => 5,
            'worst_rating' => 1,
        ];
    }

    public static function formSchema(): array
    {
        return [
            Grid::make(2)->schema([
                TextInput::make('item_name')
                    ->label(__('filament-schema-org::schema-org.presets.review.item_name.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.review.item_name.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.review.item_name.helper'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('author_name')
                    ->label(__('filament-schema-org::schema-org.presets.review.author_name.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.review.author_name.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.review.author_name.helper'))
                    ->required(),
                TextInput::make('rating_value')
                    ->label(__('filament-schema-org::schema-org.presets.review.rating_value.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.review.rating_value.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.review.rating_value.helper'))
                    ->numeric()
                    ->required(),
                TextInput::make('best_rating')
                    ->label(__('filament-schema-org::schema-org.presets.review.best_rating.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.review.best_rating.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.review.best_rating.helper'))
                    ->numeric()
                    ->default(5),
                Textarea::make('review_body')
                    ->label(__('filament-schema-org::schema-org.presets.review.review_body.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.review.review_body.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.review.review_body.helper'))
                    ->rows(3)
                    ->columnSpanFull(),
            ]),
            Section::make(__('filament-schema-org::schema-org.builder.advanced_section'))
                ->description(__('filament-schema-org::schema-org.builder.advanced_description'))
                ->collapsed()
                ->compact()
                ->columns(2)
                ->schema([
                    TextInput::make('worst_rating')
                        ->label(__('filament-schema-org::schema-org.presets.review.worst_rating.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.review.worst_rating.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.review.worst_rating.helper'))
                        ->numeric()
                        ->default(1),
                    TextInput::make('rating_count')
                        ->label(__('filament-schema-org::schema-org.presets.review.rating_count.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.review.rating_count.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.review.rating_count.helper'))
                        ->numeric(),
                ]),
        ];
    }

    public static function hydrate(array $payload): Type
    {
        $review = Schema::review();

        if (($id = self::stringValue($payload, '@id')) !== null) {
            $review->setProperty('@id', $id);
        }

        if (($itemName = self::stringValue($payload, 'item_name')) !== null) {
            $thing = Schema::thing()->name($itemName);

            if (isset($payload['rating_count']) && is_numeric($payload['rating_count']) && isset($payload['rating_value']) && is_numeric($payload['rating_value'])) {
                $aggregate = Schema::aggregateRating()
                    ->ratingValue((float) $payload['rating_value'])
                    ->ratingCount((int) $payload['rating_count']);

                if (isset($payload['best_rating']) && is_numeric($payload['best_rating'])) {
                    $aggregate->bestRating((float) $payload['best_rating']);
                }

                $thing->setProperty('aggregateRating', $aggregate->toArray());
            }

            $review->itemReviewed($thing);
        }

        if (($authorName = self::stringValue($payload, 'author_name')) !== null) {
            $review->author(Schema::person()->name($authorName));
        }

        if (($body = self::stringValue($payload, 'review_body', 'reviewBody')) !== null) {
            $review->reviewBody($body);
        }

        if (isset($payload['rating_value']) && is_numeric($payload['rating_value'])) {
            $rating = Schema::rating()->ratingValue((float) $payload['rating_value']);

            if (isset($payload['best_rating']) && is_numeric($payload['best_rating'])) {
                $rating->bestRating((float) $payload['best_rating']);
            }

            if (isset($payload['worst_rating']) && is_numeric($payload['worst_rating'])) {
                $rating->worstRating((float) $payload['worst_rating']);
            }

            $review->reviewRating($rating);
        }

        return $review;
    }
}

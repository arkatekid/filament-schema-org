<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Spatie\SchemaOrg\Schema;
use Spatie\SchemaOrg\Type;

class FAQPagePreset extends AbstractSchemaPreset
{
    public static function type(): string
    {
        return 'FAQPage';
    }

    public static function label(): string
    {
        return 'FAQ Page';
    }

    public static function description(): string
    {
        return 'Frequently asked questions and answers for FAQ rich results.';
    }

    public static function icon(): string
    {
        return 'heroicon-o-question-mark-circle';
    }

    public static function recommendedFor(): string
    {
        return 'Best for: FAQ sections, product Q&A, and help articles';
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
        return ['questions'];
    }

    public static function formSchema(): array
    {
        return [
            Repeater::make('questions')
                ->label(__('filament-schema-org::schema-org.presets.faq.questions.label'))
                ->helperText(__('filament-schema-org::schema-org.presets.faq.questions.helper'))
                ->schema([
                    TextInput::make('question')
                        ->label(__('filament-schema-org::schema-org.presets.faq.question.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.faq.question.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.faq.question.helper'))
                        ->required(),
                    Textarea::make('answer')
                        ->label(__('filament-schema-org::schema-org.presets.faq.answer.label'))
                        ->placeholder(__('filament-schema-org::schema-org.presets.faq.answer.placeholder'))
                        ->helperText(__('filament-schema-org::schema-org.presets.faq.answer.helper'))
                        ->required()
                        ->rows(3),
                ])
                ->reorderable()
                ->defaultItems(1),
        ];
    }

    public static function hydrate(array $payload): Type
    {
        $faqPage = Schema::fAQPage();

        if (($id = self::stringValue($payload, '@id')) !== null) {
            $faqPage->setProperty('@id', $id);
        }

        if (isset($payload['mainEntity']) && is_array($payload['mainEntity'])) {
            $faqPage->setProperty('mainEntity', $payload['mainEntity']);

            return $faqPage;
        }

        $rawQuestions = $payload['questions'] ?? [];
        $entities = [];

        if (is_array($rawQuestions)) {
            foreach ($rawQuestions as $item) {
                if (! is_array($item)) {
                    continue;
                }

                $question = self::stringValue($item, 'question', 'name');
                $answer = self::stringValue($item, 'answer', 'text');

                if ($question === null || $answer === null) {
                    continue;
                }

                $entities[] = Schema::question()
                    ->name($question)
                    ->acceptedAnswer(
                        Schema::answer()->text($answer),
                    );
            }
        }

        if ($entities !== []) {
            $faqPage->mainEntity($entities);
        }

        return $faqPage;
    }
}

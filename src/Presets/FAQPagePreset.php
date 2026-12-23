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
                ->label('Questions & Answers')
                ->schema([
                    TextInput::make('question')
                        ->label('Question')
                        ->required(),
                    Textarea::make('answer')
                        ->label('Answer')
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

<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Forms\Components;

use Arkatek\FilamentSchemaOrg\Compiler\SchemaGraphCompiler;
use Arkatek\FilamentSchemaOrg\Contracts\HasSchemaOrg;
use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\Registry\SchemaRegistry;
use Arkatek\FilamentSchemaOrg\Support\GraphInspector;
use Arkatek\FilamentSchemaOrg\Support\JsonLdImporter;
use Arkatek\FilamentSchemaOrg\Support\ModelSchemaExtractor;
use Arkatek\FilamentSchemaOrg\Support\SchemaHydrator;
use Arkatek\FilamentSchemaOrg\Validation\RichResultsValidator;
use Arkatek\FilamentSchemaOrg\Validation\ValidationResult;
use Filament\Actions\Action;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\View;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;
use Spatie\SchemaOrg\Graph;

class SchemaOrgBuilder extends Section
{
    public const RICH_RESULTS_TEST_URL = 'https://search.google.com/test/rich-results';

    protected SchemaScope $schemaScope = SchemaScope::Model;

    protected string $schemaRelationshipName = 'schemaMarkups';

    protected bool $useRelationship = true;

    protected bool $shouldShowPreview = true;

    protected bool $shouldShowValidator = true;

    protected function setUp(): void
    {
        parent::setUp();

        $this->heading(__('filament-schema-org::schema-org.builder.heading'));
        $this->description(__('filament-schema-org::schema-org.builder.description'));
        $this->collapsible();
        $this->headerActions([
            $this->makeImportJsonLdAction(),
        ]);

        $this->schema(fn (): array => [
            $this->buildRepeater(),
        ]);
    }

    public function scope(SchemaScope $scope): static
    {
        $this->schemaScope = $scope;

        return $this;
    }

    public function getSchemaScope(): SchemaScope
    {
        return $this->schemaScope;
    }

    public function schemaRelationship(string $name = 'schemaMarkups'): static
    {
        $this->schemaRelationshipName = $name;
        $this->useRelationship = true;

        return $this;
    }

    public function getSchemaRelationshipName(): string
    {
        return $this->schemaRelationshipName;
    }

    public function withoutRelationship(): static
    {
        $this->useRelationship = false;

        return $this;
    }

    public function shouldUseRelationship(): bool
    {
        return $this->useRelationship;
    }

    public function showPreview(bool $condition = true): static
    {
        $this->shouldShowPreview = $condition;

        return $this;
    }

    public function shouldShowPreview(): bool
    {
        return $this->shouldShowPreview;
    }

    public function showValidator(bool $condition = true): static
    {
        $this->shouldShowValidator = $condition;

        return $this;
    }

    public function shouldShowValidator(): bool
    {
        return $this->shouldShowValidator;
    }

    protected function makeImportJsonLdAction(): Action
    {
        return Action::make('import_json_ld')
            ->label(__('filament-schema-org::schema-org.studio.import_action'))
            ->icon(Heroicon::OutlinedArrowDownTray)
            ->color('gray')
            ->modalHeading(__('filament-schema-org::schema-org.studio.import_heading'))
            ->modalDescription(__('filament-schema-org::schema-org.studio.import_description'))
            ->schema([
                Select::make('mode')
                    ->label(__('filament-schema-org::schema-org.studio.import_mode'))
                    ->options([
                        'paste' => __('filament-schema-org::schema-org.studio.import_mode_paste'),
                        'url' => __('filament-schema-org::schema-org.studio.import_mode_url'),
                    ])
                    ->default('paste')
                    ->live()
                    ->required(),
                Textarea::make('raw_input')
                    ->label(__('filament-schema-org::schema-org.studio.import_payload'))
                    ->rows(8)
                    ->visible(fn (Get $get): bool => ($get('mode') ?? 'paste') === 'paste')
                    ->required(fn (Get $get): bool => ($get('mode') ?? 'paste') === 'paste'),
                TextInput::make('url')
                    ->label(__('filament-schema-org::schema-org.studio.import_url'))
                    ->url()
                    ->placeholder('https://example.com/article')
                    ->visible(fn (Get $get): bool => $get('mode') === 'url')
                    ->required(fn (Get $get): bool => $get('mode') === 'url'),
            ])
            ->action(function (array $data, Set $set, Get $get): void {
                try {
                    $mode = is_string($data['mode'] ?? null) ? $data['mode'] : 'paste';
                    $imported = $mode === 'url'
                        ? JsonLdImporter::fetchFromUrl(is_string($data['url'] ?? null) ? $data['url'] : '')
                        : JsonLdImporter::parseInput(is_string($data['raw_input'] ?? null) ? $data['raw_input'] : '');
                } catch (InvalidArgumentException $e) {
                    Notification::make()
                        ->title($e->getMessage())
                        ->danger()
                        ->send();

                    return;
                }

                if ($imported === []) {
                    Notification::make()
                        ->title(__('filament-schema-org::schema-org.studio.import_empty'))
                        ->warning()
                        ->send();

                    return;
                }

                $existing = $get($this->schemaRelationshipName);
                $items = is_array($existing) ? array_values($existing) : [];

                foreach ($imported as $entity) {
                    $items[] = $entity;
                }

                $set($this->schemaRelationshipName, $items);

                Notification::make()
                    ->title(__('filament-schema-org::schema-org.studio.import_success', ['count' => count($imported)]))
                    ->success()
                    ->send();
            });
    }

    protected function buildRepeater(): Repeater
    {
        /** @var view-string $validatorView */
        $validatorView = 'filament-schema-org::components.validator-panel';
        /** @var view-string $previewView */
        $previewView = 'filament-schema-org::components.json-ld-preview';

        $repeater = Repeater::make($this->schemaRelationshipName)
            ->label(__('filament-schema-org::schema-org.builder.repeater_label'))
            ->collapsible()
            ->cloneable()
            ->defaultItems(0)
            ->addActionLabel(__('filament-schema-org::schema-org.builder.add_entity'))
            ->itemLabel(
                fn (array $state): string => isset($state['schema_type']) && is_string($state['schema_type']) && $state['schema_type'] !== ''
                ? $state['schema_type']
                : __('filament-schema-org::schema-org.builder.new_schema'),
            )
            ->schema([
                Select::make('schema_type')
                    ->label(__('filament-schema-org::schema-org.builder.schema_type'))
                    ->options(fn (): array => app(SchemaRegistry::class)->richOptions($this->schemaScope))
                    ->allowHtml()
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Set $set, ?string $state): void {
                        if ($state === null || $state === '') {
                            $set('payload', []);

                            return;
                        }

                        $presetClass = app(SchemaRegistry::class)->get($state);
                        $set('payload', $presetClass !== null ? $presetClass::defaultPayload() : []);
                    }),
                Toggle::make('is_active')
                    ->label(__('filament-schema-org::schema-org.builder.active'))
                    ->default(true)
                    ->live(),
                Actions::make([
                    Action::make('fill_from_model')
                        ->label(__('filament-schema-org::schema-org.studio.fill_from_model'))
                        ->icon(Heroicon::OutlinedDocumentArrowDown)
                        ->color('gray')
                        ->requiresConfirmation()
                        ->visible(fn (Get $get, ?Model $record): bool => $record instanceof HasSchemaOrg && filled($get('schema_type')))
                        ->action(function (Get $get, Set $set, ?Model $record): void {
                            $schemaType = $get('schema_type');

                            if (! $record instanceof Model || ! is_string($schemaType) || $schemaType === '') {
                                return;
                            }

                            $extracted = ModelSchemaExtractor::extractFromModel($record, $schemaType);

                            if ($extracted !== []) {
                                $set('payload', $extracted);
                            }
                        }),
                    Action::make('load_template')
                        ->label(__('filament-schema-org::schema-org.studio.load_template'))
                        ->icon(Heroicon::OutlinedSparkles)
                        ->color('gray')
                        ->requiresConfirmation()
                        ->visible(fn (Get $get): bool => filled($get('schema_type')))
                        ->action(function (Get $get, Set $set): void {
                            $schemaType = $get('schema_type');

                            if (! is_string($schemaType) || $schemaType === '') {
                                return;
                            }

                            $template = ModelSchemaExtractor::starterTemplate($schemaType);

                            if ($template !== []) {
                                $set('payload', $template);
                            }
                        }),
                ])->visible(fn (Get $get): bool => filled($get('schema_type'))),
                Group::make()
                    ->statePath('payload')
                    ->schema(fn (Get $get): array => static::resolvePayloadFields($get('schema_type'))),
                View::make($validatorView)
                    ->visible(fn (Get $get): bool => $this->shouldShowValidator && filled($get('schema_type')))
                    ->viewData(fn (Get $get): array => [
                        'result' => static::validateLivePayload($get('schema_type'), $get('payload')),
                    ]),
                View::make($previewView)
                    ->visible(fn (Get $get): bool => $this->shouldShowPreview && filled($get('schema_type')))
                    ->viewData(function (Get $get, ?Model $record): array {
                        $schemaType = $get('schema_type');
                        $payload = $get('payload');
                        $allItems = $get('../../' . $this->schemaRelationshipName);
                        $fullGraphArray = static::buildFullPageGraphArray($record, $allItems);

                        return [
                            'json' => static::buildLivePreview($schemaType, $payload),
                            'fullPageJson' => static::encodePretty($fullGraphArray),
                            'graphInspection' => GraphInspector::inspect($fullGraphArray),
                            'serpPreview' => static::buildSerpPreview($schemaType, $payload),
                            'richResultsUrl' => static::RICH_RESULTS_TEST_URL,
                        ];
                    }),
            ]);

        if ($this->useRelationship) {
            $repeater
                ->relationship($this->schemaRelationshipName)
                ->mutateRelationshipDataBeforeCreateUsing(
                    fn (array $data): array => array_merge($data, ['scope' => $this->schemaScope->value]),
                );
        }

        return $repeater;
    }

    /**
     * Resolve dynamic Filament form fields for the selected schema type.
     *
     * @return array<int, Component>
     */
    public static function resolvePayloadFields(mixed $schemaType): array
    {
        if (! is_string($schemaType) || trim($schemaType) === '') {
            return [];
        }

        $fields = app(SchemaRegistry::class)->formSchemaFor($schemaType);
        static::makeFieldsLive($fields);

        return $fields;
    }

    /**
     * Recursively mark nested form fields live on blur so Grid/Section presets stay reactive.
     *
     * @param  array<int, Component>  $components
     */
    protected static function makeFieldsLive(array $components): void
    {
        foreach ($components as $component) {
            if ($component instanceof Field) {
                $component->live(onBlur: true);

                continue;
            }

            $children = $component->getDefaultChildComponents();

            if ($children !== []) {
                /** @var array<int, Component> $children */
                static::makeFieldsLive($children);
            }
        }
    }

    public static function validateLivePayload(mixed $schemaType, mixed $payload): ?ValidationResult
    {
        if (! is_string($schemaType) || trim($schemaType) === '') {
            return null;
        }

        /** @var array<string, mixed> $normalizedPayload */
        $normalizedPayload = is_array($payload) ? $payload : [];

        return app(RichResultsValidator::class)->validatePayload($schemaType, $normalizedPayload);
    }

    public static function buildLivePreview(mixed $schemaType, mixed $payload): string
    {
        if (! is_string($schemaType) || trim($schemaType) === '') {
            return '{}';
        }

        /** @var array<string, mixed> $normalizedPayload */
        $normalizedPayload = is_array($payload) ? $payload : [];

        $graph = new Graph;
        $hydrated = app(SchemaHydrator::class)->hydrateFromArray($schemaType, $normalizedPayload);
        $graph->set($hydrated, $schemaType);

        /** @var array<string, mixed> $array */
        $array = $graph->toArray();

        return static::encodePretty($array);
    }

    /**
     * @return array<string, mixed>
     */
    public static function buildFullPageGraphArray(?Model $record, mixed $allItems): array
    {
        /** @var array<int, array<string, mixed>> $liveEntities */
        $liveEntities = [];

        if (is_array($allItems)) {
            foreach ($allItems as $item) {
                if (is_array($item)) {
                    /** @var array<string, mixed> $item */
                    $liveEntities[] = $item;
                }
            }
        }

        return app(SchemaGraphCompiler::class)->compileWithLiveOverrides($record, $liveEntities);
    }

    public static function buildFullPageLivePreview(?Model $record, mixed $allItems): string
    {
        return static::encodePretty(static::buildFullPageGraphArray($record, $allItems));
    }

    /**
     * Build a human-friendly Google Search Result (SERP) preview structure for the active entity.
     *
     * @return array{title: string, url: string, description: string, meta: string, faqs: list<array{question: string, answer: string}>}|null
     */
    public static function buildSerpPreview(mixed $schemaType, mixed $payload): ?array
    {
        if (! is_string($schemaType) || ! is_array($payload)) {
            return null;
        }

        $title = '';
        $url = 'https://example.com';
        $description = '';
        $meta = '';
        $faqs = [];

        foreach (['headline', 'name'] as $key) {
            if (isset($payload[$key]) && is_string($payload[$key]) && trim($payload[$key]) !== '') {
                $title = trim($payload[$key]);

                break;
            }
        }

        foreach (['url', 'offer_url', 'provider_url', 'has_map'] as $key) {
            if (isset($payload[$key]) && is_string($payload[$key]) && trim($payload[$key]) !== '') {
                $url = trim($payload[$key]);

                break;
            }
        }

        if (isset($payload['description']) && is_string($payload['description'])) {
            $description = trim($payload['description']);
        }

        if ($schemaType === 'Product' && isset($payload['price']) && is_numeric($payload['price'])) {
            $currency = isset($payload['currency']) && is_string($payload['currency']) ? strtoupper($payload['currency']) : 'IDR';
            $availability = isset($payload['availability']) && is_string($payload['availability']) && str_contains($payload['availability'], 'OutOfStock')
                ? 'Out of stock'
                : 'In stock';
            $meta = "{$currency} " . number_format((float) $payload['price'], 0, ',', '.') . " · {$availability}";
        } elseif ($schemaType === 'LocalBusiness') {
            $parts = array_filter([
                is_string($payload['street_address'] ?? null) ? trim($payload['street_address']) : null,
                is_string($payload['address_locality'] ?? null) ? trim($payload['address_locality']) : null,
                is_string($payload['telephone'] ?? null) ? trim($payload['telephone']) : null,
            ]);
            $meta = implode(' · ', $parts);
        } elseif ($schemaType === 'Article') {
            $parts = array_filter([
                is_string($payload['author_name'] ?? null) ? 'By ' . trim($payload['author_name']) : null,
                is_string($payload['date_published'] ?? null) ? trim($payload['date_published']) : null,
            ]);
            $meta = implode(' · ', $parts);
        } elseif ($schemaType === 'FAQPage') {
            $rawQuestions = $payload['questions'] ?? [];

            if (is_array($rawQuestions)) {
                foreach ($rawQuestions as $row) {
                    if (! is_array($row)) {
                        continue;
                    }

                    $q = is_string($row['question'] ?? null) ? trim($row['question']) : '';
                    $a = is_string($row['answer'] ?? null) ? trim($row['answer']) : '';

                    if ($q !== '' && $a !== '') {
                        $faqs[] = ['question' => $q, 'answer' => $a];
                    }
                }
            }

            if ($title === '' && $faqs !== []) {
                $title = 'FAQ — ' . $faqs[0]['question'];
            }
        }

        if ($title === '') {
            return null;
        }

        return [
            'title' => $title,
            'url' => $url,
            'description' => $description,
            'meta' => $meta,
            'faqs' => $faqs,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected static function encodePretty(array $data): string
    {
        $json = json_encode(
            $data,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE,
        );

        return is_string($json) ? $json : '{}';
    }
}

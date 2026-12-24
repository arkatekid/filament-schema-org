<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Forms\Components;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\Registry\SchemaRegistry;
use Arkatek\FilamentSchemaOrg\Support\SchemaHydrator;
use Arkatek\FilamentSchemaOrg\Validation\RichResultsValidator;
use Arkatek\FilamentSchemaOrg\Validation\ValidationResult;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\View;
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

        $this->heading('Schema.org Structured Data');
        $this->description('Configure JSON-LD structured data with real-time Google Rich Results validation and live @graph preview.');
        $this->collapsible();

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

    protected function buildRepeater(): Repeater
    {
        /** @var view-string $validatorView */
        $validatorView = 'filament-schema-org::components.validator-panel';
        /** @var view-string $previewView */
        $previewView = 'filament-schema-org::components.json-ld-preview';

        $repeater = Repeater::make($this->schemaRelationshipName)
            ->label('Structured Data Entities')
            ->collapsible()
            ->cloneable()
            ->defaultItems(0)
            ->addActionLabel('Add Schema Entity')
            ->itemLabel(
                fn (array $state): string => isset($state['schema_type']) && is_string($state['schema_type']) && $state['schema_type'] !== ''
                ? $state['schema_type']
                : 'New Schema',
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
                    ->label('Active')
                    ->default(true)
                    ->live(),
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
                    ->viewData(fn (Get $get): array => [
                        'json' => static::buildLivePreview($get('schema_type'), $get('payload')),
                        'richResultsUrl' => static::RICH_RESULTS_TEST_URL,
                    ]),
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

        $json = json_encode(
            $graph->toArray(),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE,
        );

        return is_string($json) ? $json : '{}';
    }
}

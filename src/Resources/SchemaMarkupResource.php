<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Resources;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\FilamentSchemaOrgPlugin;
use Arkatek\FilamentSchemaOrg\Forms\Components\SchemaOrgBuilder;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Registry\SchemaRegistry;
use Arkatek\FilamentSchemaOrg\Resources\SchemaMarkupResource\Pages\CreateSchemaMarkup;
use Arkatek\FilamentSchemaOrg\Resources\SchemaMarkupResource\Pages\EditSchemaMarkup;
use Arkatek\FilamentSchemaOrg\Resources\SchemaMarkupResource\Pages\ListSchemaMarkups;
use Arkatek\FilamentSchemaOrg\Tables\Columns\SchemaHealthColumn;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View as ViewContract;
use Throwable;
use UnitEnum;

class SchemaMarkupResource extends Resource
{
    protected static ?string $model = SchemaMarkup::class;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedCodeBracketSquare;

    protected static ?string $navigationLabel = 'Schema Markups';

    public static function getNavigationGroup(): string | UnitEnum | null
    {
        if (filament()->hasPlugin('filament-schema-org')) {
            return FilamentSchemaOrgPlugin::get()->getNavigationGroup();
        }

        return 'SEO';
    }

    public static function getNavigationSort(): ?int
    {
        if (filament()->hasPlugin('filament-schema-org')) {
            return FilamentSchemaOrgPlugin::get()->getNavigationSort();
        }

        return null;
    }

    public static function form(Schema $schema): Schema
    {
        /** @var view-string $validatorView */
        $validatorView = 'filament-schema-org::components.validator-panel';
        /** @var view-string $previewView */
        $previewView = 'filament-schema-org::components.json-ld-preview';

        return $schema->components([
            Section::make('Target & Scope')
                ->schema([
                    Select::make('scope')
                        ->label('Scope')
                        ->options([
                            SchemaScope::Global->value => SchemaScope::Global->getLabel(),
                            SchemaScope::Route->value => SchemaScope::Route->getLabel(),
                            SchemaScope::Model->value => SchemaScope::Model->getLabel(),
                        ])
                        ->default(SchemaScope::Global->value)
                        ->required()
                        ->live(),
                    TextInput::make('route_pattern')
                        ->label('Route Pattern')
                        ->placeholder('/layanan/*')
                        ->helperText('Static URL path or wildcard pattern (e.g., /, /pricing, /services/*).')
                        ->visible(fn (Get $get): bool => $get('scope') === SchemaScope::Route->value)
                        ->required(fn (Get $get): bool => $get('scope') === SchemaScope::Route->value),
                    Select::make('schema_type')
                        ->label(__('filament-schema-org::schema-org.builder.schema_type'))
                        ->options(function (Get $get): array {
                            $scopeValue = $get('scope');
                            $scope = is_string($scopeValue) ? SchemaScope::tryFrom($scopeValue) : null;

                            return app(SchemaRegistry::class)->richOptions($scope);
                        })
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
                    TextInput::make('priority')
                        ->label('Priority')
                        ->helperText('Lower numbers are merged first inside the @graph.')
                        ->numeric()
                        ->default(0),
                    TextInput::make('locale')
                        ->label('Locale')
                        ->placeholder('id')
                        ->helperText('Leave blank to apply to all languages, or enter a locale code such as en, id, or ar.')
                        ->maxLength(12)
                        ->visible(fn (): bool => (bool) config('schema-org.localization.enabled', false)),
                ])
                ->columns(2),
            Section::make('Schema Properties')
                ->schema([
                    Group::make()
                        ->statePath('payload')
                        ->schema(fn (Get $get): array => SchemaOrgBuilder::resolvePayloadFields($get('schema_type'))),
                ])
                ->visible(fn (Get $get): bool => filled($get('schema_type'))),
            View::make($validatorView)
                ->visible(fn (Get $get): bool => filled($get('schema_type')))
                ->viewData(fn (Get $get): array => [
                    'result' => SchemaOrgBuilder::validateLivePayload($get('schema_type'), $get('payload')),
                ]),
            View::make($previewView)
                ->visible(fn (Get $get): bool => filled($get('schema_type')))
                ->viewData(fn (Get $get): array => [
                    'json' => SchemaOrgBuilder::buildLivePreview($get('schema_type'), $get('payload')),
                    'richResultsUrl' => SchemaOrgBuilder::RICH_RESULTS_TEST_URL,
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('scope')
                    ->badge()
                    ->formatStateUsing(fn (SchemaScope | string $state): string => $state instanceof SchemaScope ? $state->getLabel() : ucfirst($state))
                    ->sortable(),
                TextColumn::make('schema_type')
                    ->label(__('filament-schema-org::schema-org.builder.schema_type'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('target')
                    ->label(__('filament-schema-org::schema-org.resource.target_label'))
                    ->state(fn (SchemaMarkup $record): string => static::formatTargetLabel($record))
                    ->url(fn (SchemaMarkup $record): ?string => static::resolveTargetUrl($record))
                    ->searchable(query: fn ($query, string $search) => $query->where('route_pattern', 'like', "%{$search}%")->orWhere('model_type', 'like', "%{$search}%")),
                SchemaHealthColumn::make(),
                ToggleColumn::make('is_active')
                    ->label(__('filament-schema-org::schema-org.builder.active'))
                    ->sortable(),
                TextColumn::make('locale')
                    ->badge()
                    ->placeholder('All')
                    ->visible(fn (): bool => (bool) config('schema-org.localization.enabled', false)),
                TextColumn::make('priority')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('scope')
                    ->label(__('filament-schema-org::schema-org.resource.filter_scope'))
                    ->options([
                        SchemaScope::Global->value => SchemaScope::Global->getLabel(),
                        SchemaScope::Route->value => SchemaScope::Route->getLabel(),
                        SchemaScope::Model->value => SchemaScope::Model->getLabel(),
                    ]),
                SelectFilter::make('schema_type')
                    ->label(__('filament-schema-org::schema-org.resource.filter_type'))
                    ->options(fn (): array => app(SchemaRegistry::class)->options()),
                TernaryFilter::make('is_active')
                    ->label(__('filament-schema-org::schema-org.resource.filter_active')),
            ])
            ->recordActions([
                Action::make('preview_json_ld')
                    ->label(__('filament-schema-org::schema-org.resource.preview_action'))
                    ->icon(Heroicon::OutlinedCodeBracket)
                    ->color('gray')
                    ->slideOver()
                    ->modalHeading(fn (SchemaMarkup $record): string => $record->schema_type . ' — ' . __('filament-schema-org::schema-org.resource.preview_heading'))
                    ->modalSubmitAction(false)
                    ->modalContent(function (SchemaMarkup $record): ViewContract {
                        /** @var array<string, mixed> $payload */
                        $payload = $record->payload;

                        return view('filament-schema-org::components.json-ld-preview', [
                            'json' => SchemaOrgBuilder::buildLivePreview($record->schema_type, $payload),
                            'richResultsUrl' => SchemaOrgBuilder::RICH_RESULTS_TEST_URL,
                        ]);
                    }),
                Action::make('duplicate')
                    ->label(__('filament-schema-org::schema-org.resource.duplicate_action'))
                    ->icon(Heroicon::OutlinedDocumentDuplicate)
                    ->color('gray')
                    ->action(function (SchemaMarkup $record): void {
                        $clone = $record->replicate();
                        $clone->priority = $record->priority + 1;
                        $clone->save();

                        Notification::make()
                            ->title(__('filament-schema-org::schema-org.resource.duplicate_success'))
                            ->success()
                            ->send();
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->emptyStateActions([
                static::makeSiteIdentityWizardAction(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function formatTargetLabel(SchemaMarkup $record): string
    {
        if ($record->scope === SchemaScope::Global) {
            return __('filament-schema-org::schema-org.resource.target_global');
        }

        if ($record->scope === SchemaScope::Route) {
            return is_string($record->route_pattern) && $record->route_pattern !== ''
                ? $record->route_pattern
                : '—';
        }

        if (is_string($record->model_type) && $record->model_type !== '') {
            $base = class_basename($record->model_type);
            $id = $record->model_id !== null ? (string) $record->model_id : '';
            $related = class_exists($record->model_type) ? $record->model : null;

            if ($related !== null) {
                $title = $related->getAttribute('title') ?? $related->getAttribute('name');

                if (is_string($title) && trim($title) !== '') {
                    return "{$base}: {$title}";
                }
            }

            return $id !== '' ? "{$base} #{$id}" : $base;
        }

        return '—';
    }

    public static function resolveTargetUrl(SchemaMarkup $record): ?string
    {
        if ($record->scope !== SchemaScope::Model || ! is_string($record->model_type) || $record->model_id === null) {
            return null;
        }

        try {
            $panel = filament()->getCurrentPanel();

            if ($panel === null) {
                return null;
            }

            foreach ($panel->getResources() as $resourceClass) {
                if ($resourceClass::getModel() === $record->model_type) {
                    return $resourceClass::getUrl('edit', ['record' => $record->model_id]);
                }
            }
        } catch (Throwable) {
            return null;
        }

        return null;
    }

    public static function makeSiteIdentityWizardAction(): Action
    {
        return Action::make('setup_site_identity')
            ->label(__('filament-schema-org::schema-org.wizard.action_label'))
            ->icon(Heroicon::OutlinedSparkles)
            ->color('primary')
            ->modalHeading(__('filament-schema-org::schema-org.wizard.modal_heading'))
            ->modalDescription(__('filament-schema-org::schema-org.wizard.modal_description'))
            ->modalSubmitActionLabel(__('filament-schema-org::schema-org.wizard.submit_label'))
            ->schema([
                TextInput::make('name')
                    ->label(__('filament-schema-org::schema-org.presets.organization.name.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.organization.name.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.organization.name.helper'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('url')
                    ->label(__('filament-schema-org::schema-org.presets.organization.url.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.organization.url.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.organization.url.helper'))
                    ->url()
                    ->required(),
                TextInput::make('logo')
                    ->label(__('filament-schema-org::schema-org.presets.organization.logo.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.organization.logo.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.organization.logo.helper'))
                    ->url(),
                TagsInput::make('sameAs')
                    ->label(__('filament-schema-org::schema-org.presets.organization.sameAs.label'))
                    ->placeholder(__('filament-schema-org::schema-org.presets.organization.sameAs.placeholder'))
                    ->helperText(__('filament-schema-org::schema-org.presets.organization.sameAs.helper'))
                    ->splitKeys(['Tab', ',']),
            ])
            ->action(function (array $data): void {
                static::createOrUpdateSiteIdentity($data);

                Notification::make()
                    ->title(__('filament-schema-org::schema-org.wizard.success_title'))
                    ->body(__('filament-schema-org::schema-org.wizard.success_body'))
                    ->success()
                    ->send();
            });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function createOrUpdateSiteIdentity(array $data): void
    {
        $name = isset($data['name']) && is_string($data['name']) ? trim($data['name']) : '';
        $url = isset($data['url']) && is_string($data['url']) ? trim($data['url']) : '';
        $logo = isset($data['logo']) && is_string($data['logo']) ? trim($data['logo']) : '';
        $sameAs = isset($data['sameAs']) && is_array($data['sameAs'])
            ? array_values(array_filter($data['sameAs'], static fn (mixed $v): bool => is_string($v) && trim($v) !== ''))
            : [];

        $orgPayload = array_filter([
            'name' => $name,
            'url' => $url,
            'logo' => $logo !== '' ? $logo : null,
            'sameAs' => $sameAs !== [] ? $sameAs : null,
        ], static fn (mixed $v): bool => $v !== null);

        SchemaMarkup::query()->updateOrCreate(
            [
                'scope' => SchemaScope::Global->value,
                'schema_type' => 'Organization',
            ],
            [
                'payload' => $orgPayload,
                'is_active' => true,
                'priority' => 0,
            ],
        );

        SchemaMarkup::query()->updateOrCreate(
            [
                'scope' => SchemaScope::Global->value,
                'schema_type' => 'WebSite',
            ],
            [
                'payload' => [
                    'name' => $name,
                    'url' => $url,
                ],
                'is_active' => true,
                'priority' => 1,
            ],
        );
    }

    public static function hasCompleteSiteIdentity(): bool
    {
        $count = SchemaMarkup::query()
            ->where('scope', SchemaScope::Global->value)
            ->whereIn('schema_type', ['Organization', 'WebSite'])
            ->count();

        return $count >= 2;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSchemaMarkups::route('/'),
            'create' => CreateSchemaMarkup::route('/create'),
            'edit' => EditSchemaMarkup::route('/{record}/edit'),
        ];
    }
}

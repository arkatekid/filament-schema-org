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
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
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
                        ->visible(fn (Get $get): bool => $get('scope') === SchemaScope::Route->value)
                        ->required(fn (Get $get): bool => $get('scope') === SchemaScope::Route->value),
                    Select::make('schema_type')
                        ->label('Schema Type')
                        ->options(function (Get $get): array {
                            $scopeValue = $get('scope');
                            $scope = is_string($scopeValue) ? SchemaScope::tryFrom($scopeValue) : null;

                            return app(SchemaRegistry::class)->options($scope);
                        })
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
                    TextInput::make('priority')
                        ->label('Priority')
                        ->numeric()
                        ->default(0),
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
                    ->label('Schema Type')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('route_pattern')
                    ->label('Route Pattern')
                    ->placeholder('—')
                    ->searchable(),
                SchemaHealthColumn::make(),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('priority')
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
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

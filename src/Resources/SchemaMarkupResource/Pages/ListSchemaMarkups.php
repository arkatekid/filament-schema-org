<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Resources\SchemaMarkupResource\Pages;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Resources\SchemaMarkupResource;
use Arkatek\FilamentSchemaOrg\Support\JsonLdImporter;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use InvalidArgumentException;

class ListSchemaMarkups extends ListRecords
{
    protected static string $resource = SchemaMarkupResource::class;

    protected function getHeaderActions(): array
    {
        $actions = [];

        if (! SchemaMarkupResource::hasCompleteSiteIdentity()) {
            $actions[] = SchemaMarkupResource::makeSiteIdentityWizardAction();
        }

        $actions[] = Action::make('import_json_ld')
            ->label(__('filament-schema-org::schema-org.studio.import_action'))
            ->icon(Heroicon::OutlinedArrowDownTray)
            ->color('gray')
            ->modalHeading(__('filament-schema-org::schema-org.studio.import_heading'))
            ->modalDescription(__('filament-schema-org::schema-org.studio.import_description'))
            ->schema([
                Select::make('scope')
                    ->label('Scope')
                    ->options([
                        SchemaScope::Global->value => SchemaScope::Global->getLabel(),
                        SchemaScope::Route->value => SchemaScope::Route->getLabel(),
                    ])
                    ->default(SchemaScope::Global->value)
                    ->live()
                    ->required(),
                TextInput::make('route_pattern')
                    ->label('Route Pattern')
                    ->placeholder('/services/*')
                    ->visible(fn (Get $get): bool => $get('scope') === SchemaScope::Route->value)
                    ->required(fn (Get $get): bool => $get('scope') === SchemaScope::Route->value),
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
                    ->placeholder('https://example.com')
                    ->visible(fn (Get $get): bool => $get('mode') === 'url')
                    ->required(fn (Get $get): bool => $get('mode') === 'url'),
            ])
            ->action(function (array $data): void {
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

                $scope = is_string($data['scope'] ?? null) ? $data['scope'] : SchemaScope::Global->value;
                $routePattern = $scope === SchemaScope::Route->value && is_string($data['route_pattern'] ?? null)
                    ? trim($data['route_pattern'])
                    : null;

                foreach ($imported as $entity) {
                    SchemaMarkup::query()->create([
                        'scope' => $scope,
                        'route_pattern' => $routePattern,
                        'schema_type' => $entity['schema_type'],
                        'payload' => $entity['payload'],
                        'is_active' => $entity['is_active'],
                        'priority' => 0,
                    ]);
                }

                Notification::make()
                    ->title(__('filament-schema-org::schema-org.studio.import_success', ['count' => count($imported)]))
                    ->success()
                    ->send();
            });

        $actions[] = CreateAction::make();

        return $actions;
    }

    /**
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        $globalCount = SchemaMarkup::query()->where('scope', SchemaScope::Global->value)->count();
        $routeCount = SchemaMarkup::query()->where('scope', SchemaScope::Route->value)->count();
        $allCount = SchemaMarkup::query()->count();

        return [
            'global' => Tab::make(__('filament-schema-org::schema-org.tabs.global'))
                ->badge($globalCount)
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('scope', SchemaScope::Global->value)), // @phpstan-ignore argument.type
            'route' => Tab::make(__('filament-schema-org::schema-org.tabs.route'))
                ->badge($routeCount)
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('scope', SchemaScope::Route->value)), // @phpstan-ignore argument.type
            'all' => Tab::make(__('filament-schema-org::schema-org.tabs.all'))
                ->badge($allCount),
        ];
    }
}

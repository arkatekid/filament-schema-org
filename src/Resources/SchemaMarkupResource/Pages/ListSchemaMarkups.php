<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Resources\SchemaMarkupResource\Pages;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Resources\SchemaMarkupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListSchemaMarkups extends ListRecords
{
    protected static string $resource = SchemaMarkupResource::class;

    protected function getHeaderActions(): array
    {
        $actions = [];

        if (! SchemaMarkupResource::hasCompleteSiteIdentity()) {
            $actions[] = SchemaMarkupResource::makeSiteIdentityWizardAction();
        }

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

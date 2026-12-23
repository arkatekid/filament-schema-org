<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Resources\SchemaMarkupResource\Pages;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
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
        return [
            CreateAction::make(),
        ];
    }

    /**
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        return [
            'global' => Tab::make('Site Identity (Global)')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('scope', SchemaScope::Global->value)), // @phpstan-ignore argument.type
            'route' => Tab::make('Static Pages')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('scope', SchemaScope::Route->value)), // @phpstan-ignore argument.type
            'all' => Tab::make('All Markups'),
        ];
    }
}

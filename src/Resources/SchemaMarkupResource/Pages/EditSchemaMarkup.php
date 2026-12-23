<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Resources\SchemaMarkupResource\Pages;

use Arkatek\FilamentSchemaOrg\Resources\SchemaMarkupResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSchemaMarkup extends EditRecord
{
    protected static string $resource = SchemaMarkupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

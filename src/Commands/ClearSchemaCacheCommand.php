<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Commands;

use Arkatek\FilamentSchemaOrg\FilamentSchemaOrg;
use Illuminate\Console\Command;

class ClearSchemaCacheCommand extends Command
{
    public $signature = 'schema-org:cache-clear';

    public $description = 'Clear the compiled Filament Schema.org JSON-LD graph cache.';

    public function handle(FilamentSchemaOrg $schemaOrg): int
    {
        $schemaOrg->clearCache();

        $this->components->info('Filament Schema.org cache cleared successfully.');

        return self::SUCCESS;
    }
}

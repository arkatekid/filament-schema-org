<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Commands;

use Illuminate\Console\Command;

class FilamentSchemaOrgCommand extends Command
{
    public $signature = 'filament-schema-org';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}

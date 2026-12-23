<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Commands;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Illuminate\Console\Command;

class InstallCommand extends Command
{
    public $signature = 'schema-org:install
        {--seed : Seed starter Global Organization & WebSite markups}
        {--force : Overwrite existing published files}';

    public $description = 'Install Filament Schema.org configuration, migrations, and optional starter Global markups.';

    public function handle(): int
    {
        $force = (bool) $this->option('force');

        $this->call('vendor:publish', [
            '--tag' => 'filament-schema-org-config',
            '--force' => $force,
        ]);

        $this->call('vendor:publish', [
            '--tag' => 'filament-schema-org-migrations',
            '--force' => $force,
        ]);

        if ((bool) $this->option('seed')) {
            $this->seedStarterMarkups();
        }

        $this->components->info('Filament Schema.org installed successfully.');
        $this->newLine();
        $this->line('Next steps:');
        $this->line('  1. Run: <comment>php artisan migrate</comment>');
        $this->line('  2. Publish CSS assets: <comment>php artisan filament:assets</comment>');
        $this->line('  3. Register <comment>FilamentSchemaOrgPlugin::make()</comment> in your PanelProvider');
        $this->line('  4. Add <comment><x-filament-schema-org::head :model="$model ?? null" /></comment> inside <head>');

        return self::SUCCESS;
    }

    protected function seedStarterMarkups(): void
    {
        $appName = config('app.name', 'My Website');
        $appName = is_string($appName) && trim($appName) !== '' ? trim($appName) : 'My Website';

        $appUrl = config('app.url', 'https://example.com');
        $appUrl = is_string($appUrl) && trim($appUrl) !== '' ? rtrim(trim($appUrl), '/') : 'https://example.com';

        SchemaMarkup::query()->firstOrCreate(
            [
                'scope' => SchemaScope::Global->value,
                'schema_type' => 'Organization',
            ],
            [
                'payload' => [
                    'name' => $appName,
                    'url' => $appUrl,
                ],
                'is_active' => true,
                'priority' => 0,
            ],
        );

        SchemaMarkup::query()->firstOrCreate(
            [
                'scope' => SchemaScope::Global->value,
                'schema_type' => 'WebSite',
            ],
            [
                'payload' => [
                    'name' => $appName,
                    'url' => $appUrl,
                ],
                'is_active' => true,
                'priority' => 1,
            ],
        );

        $this->components->info("Seeded starter Global Organization & WebSite markups for {$appName}.");
    }
}

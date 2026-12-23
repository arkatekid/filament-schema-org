<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

class MakeSchemaPresetCommand extends Command
{
    public $signature = 'make:schema-preset
        {name : Preset class name, e.g. Course or CoursePreset}
        {--type= : Schema.org @type name}
        {--force : Overwrite existing file}';

    public $description = 'Scaffold a new custom Schema.org preset class extending AbstractSchemaPreset.';

    public function handle(Filesystem $files): int
    {
        $rawName = $this->argument('name');
        $name = trim($rawName);

        if ($name === '') {
            $this->components->error('Preset name is required.');

            return self::FAILURE;
        }

        $base = Str::studly(class_basename($name));
        $className = Str::endsWith($base, 'Preset') ? $base : $base . 'Preset';

        $typeOption = $this->option('type');
        $schemaType = is_string($typeOption) && trim($typeOption) !== ''
            ? trim($typeOption)
            : Str::beforeLast($className, 'Preset');

        $label = Str::headline($schemaType);
        $targetPath = app_path("SchemaOrg/Presets/{$className}.php");

        if ($files->exists($targetPath) && ! (bool) $this->option('force')) {
            $this->components->error("Preset already exists at {$targetPath}. Use --force to overwrite.");

            return self::FAILURE;
        }

        $customStub = base_path('stubs/filament-schema-org/schema-preset.php.stub');
        $packageStub = __DIR__ . '/../../stubs/schema-preset.php.stub';
        $stubPath = $files->exists($customStub) ? $customStub : $packageStub;

        if (! $files->exists($stubPath)) {
            $this->components->error("Stub file not found at {$stubPath}.");

            return self::FAILURE;
        }

        $contents = str_replace(
            ['{{ namespace }}', '{{ class }}', '{{ type }}', '{{ label }}'],
            ['App\\SchemaOrg\\Presets', $className, $schemaType, $label],
            $files->get($stubPath),
        );

        $files->ensureDirectoryExists(dirname($targetPath));
        $files->put($targetPath, $contents);

        $this->components->info("Created preset [{$targetPath}].");
        $this->line('Register it in your PanelProvider:');
        $this->line("  <comment>FilamentSchemaOrgPlugin::make()->schemas([\\App\\SchemaOrg\\Presets\\{$className}::class])</comment>");

        return self::SUCCESS;
    }
}

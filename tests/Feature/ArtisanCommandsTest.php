<?php

declare(strict_types=1);

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\FilamentSchemaOrg;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Illuminate\Support\Facades\File;

it('runs schema-org:install and seeds starter global markups with --seed', function (): void {
    config()->set('app.name', 'Arkatek Demo');
    config()->set('app.url', 'https://demo.arkatek.co.id');

    // Warm LazilyRefreshDatabase before vendor:publish copies the migration stub into Testbench.
    SchemaMarkup::query()->count();

    $existingMigrations = glob(database_path('migrations/*_create_schema_markups_table.php')) ?: [];

    try {
        $this->artisan('schema-org:install', ['--seed' => true, '--force' => true])
            ->assertSuccessful()
            ->expectsOutputToContain('Filament Schema.org installed successfully.')
            ->expectsOutputToContain('Seeded starter Global Organization & WebSite markups for Arkatek Demo.');

        expect(SchemaMarkup::query()->where('scope', SchemaScope::Global->value)->count())->toBe(2);

        $organization = SchemaMarkup::query()
            ->where('scope', SchemaScope::Global->value)
            ->where('schema_type', 'Organization')
            ->first();

        expect($organization)->not->toBeNull()
            ->and($organization?->payload)->toMatchArray([
                'name' => 'Arkatek Demo',
                'url' => 'https://demo.arkatek.co.id',
            ]);
    } finally {
        $publishedMigrations = glob(database_path('migrations/*_create_schema_markups_table.php')) ?: [];
        foreach (array_diff($publishedMigrations, $existingMigrations) as $file) {
            File::delete($file);
        }
        File::delete(config_path('schema-org.php'));
    }
});

it('scaffolds a custom preset class with make:schema-preset and protects existing files', function (): void {
    $targetPath = app_path('SchemaOrg/Presets/CoursePreset.php');
    File::delete($targetPath);

    try {
        $this->artisan('make:schema-preset', ['name' => 'Course'])
            ->assertSuccessful()
            ->expectsOutputToContain('Created preset');

        expect(File::exists($targetPath))->toBeTrue();

        $contents = File::get($targetPath);
        expect($contents)
            ->toContain('declare(strict_types=1);')
            ->toContain('class CoursePreset extends AbstractSchemaPreset')
            ->toContain("return 'Course';");

        $this->artisan('make:schema-preset', ['name' => 'Course'])
            ->assertFailed()
            ->expectsOutputToContain('already exists');

        $this->artisan('make:schema-preset', ['name' => 'Course', '--type' => 'OnlineCourse', '--force' => true])
            ->assertSuccessful();

        expect(File::get($targetPath))->toContain("return 'OnlineCourse';");
    } finally {
        File::delete($targetPath);
    }
});

it('clears the compiled schema cache via schema-org:cache-clear', function (): void {
    $service = app(FilamentSchemaOrg::class);
    $service->compileToArray(null, 'https://example.test/cache-cmd');

    $this->artisan('schema-org:cache-clear')
        ->assertSuccessful()
        ->expectsOutputToContain('Filament Schema.org cache cleared successfully.');
});

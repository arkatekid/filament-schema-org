<?php

declare(strict_types=1);

use Arkatek\FilamentSchemaOrg\FilamentSchemaOrgServiceProvider;
use Illuminate\Support\ServiceProvider;

it('merges the schema-org config file automatically', function (): void {
    expect(config('schema-org.table_name'))->toBe('schema_markups')
        ->and(config('schema-org.cache.prefix'))->toBe('filament_schema_org')
        ->and(config('schema-org.cache.enabled'))->toBeTrue();
});

it('registers the schema-org config file as publishable', function (): void {
    $paths = ServiceProvider::pathsToPublish(
        FilamentSchemaOrgServiceProvider::class,
        'filament-schema-org-config',
    );

    expect($paths)->not->toBeEmpty()
        ->and(array_values($paths))->toContain(config_path('schema-org.php'));
});

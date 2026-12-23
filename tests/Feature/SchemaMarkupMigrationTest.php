<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;

it('creates the schema_markups table with expected columns', function (): void {
    expect(Schema::hasTable('schema_markups'))->toBeTrue();

    expect(Schema::getColumnListing('schema_markups'))->toEqualCanonicalizing([
        'id',
        'scope',
        'model_type',
        'model_id',
        'route_pattern',
        'schema_type',
        'payload',
        'is_active',
        'priority',
        'created_at',
        'updated_at',
    ]);
});

it('creates the required indexes on schema_markups', function (): void {
    $indexes = collect(Schema::getIndexes('schema_markups'))
        ->pluck('columns')
        ->all();

    expect($indexes)
        ->toContain(['model_type', 'model_id'])
        ->toContain(['scope', 'is_active'])
        ->toContain(['route_pattern']);
});

it('drops the schema_markups table on rollback', function (): void {
    $migration = include __DIR__ . '/../../database/migrations/create_schema_markups_table.php.stub';

    $migration->down();

    expect(Schema::hasTable('schema_markups'))->toBeFalse();
});

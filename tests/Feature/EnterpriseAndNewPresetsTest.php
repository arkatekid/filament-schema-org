<?php

declare(strict_types=1);

use Arkatek\FilamentSchemaOrg\Compiler\SchemaGraphCompiler;
use Arkatek\FilamentSchemaOrg\Enums\SchemaHealthStatus;
use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Presets\CoursePreset;
use Arkatek\FilamentSchemaOrg\Presets\EventPreset;
use Arkatek\FilamentSchemaOrg\Presets\HowToPreset;
use Arkatek\FilamentSchemaOrg\Presets\ReviewPreset;
use Arkatek\FilamentSchemaOrg\Presets\SoftwareApplicationPreset;
use Arkatek\FilamentSchemaOrg\Presets\VideoObjectPreset;
use Arkatek\FilamentSchemaOrg\Registry\SchemaRegistry;
use Arkatek\FilamentSchemaOrg\Validation\RichResultsValidator;
use Illuminate\Support\Facades\Schema as DbSchema;

it('registers all 15 built-in presets and hydrates the 6 new v1.4 presets', function (): void {
    $registry = app(SchemaRegistry::class);

    expect($registry->all())->toHaveCount(15)
        ->toHaveKeys([
            'Course',
            'Event',
            'HowTo',
            'SoftwareApplication',
            'Review',
            'VideoObject',
        ]);

    $course = CoursePreset::hydrate([
        'name' => 'Laravel Mastery',
        'description' => 'Full Laravel & Filament training.',
        'provider_name' => 'Arkatek Academy',
        'price' => 1500000,
        'currency' => 'IDR',
    ])->toArray();

    expect($course['@type'])->toBe('Course')
        ->and($course['provider']['name'])->toBe('Arkatek Academy')
        ->and($course['offers']['priceCurrency'])->toBe('IDR');

    $event = EventPreset::hydrate([
        'name' => 'Laravel Meetup',
        'start_date' => '2026-12-30',
        'location_name' => 'Jakarta',
        'price' => 0,
        'currency' => 'IDR',
    ])->toArray();

    expect($event['@type'])->toBe('Event')
        ->and($event['location']['name'])->toBe('Jakarta');

    $howTo = HowToPreset::hydrate([
        'name' => 'Install Plugin',
        'total_time' => 'PT10M',
        'steps' => [
            ['name' => 'Require', 'text' => 'Run composer require arkatek/filament-schema-org'],
        ],
    ])->toArray();

    expect($howTo['@type'])->toBe('HowTo')
        ->and($howTo['step'][0]['@type'])->toBe('HowToStep')
        ->and($howTo['totalTime'])->toBe('PT10M');

    $software = SoftwareApplicationPreset::hydrate([
        'name' => 'Filament Schema.org',
        'application_category' => 'DeveloperApplication',
        'operating_system' => 'Web',
        'price' => 0,
        'currency' => 'USD',
    ])->toArray();

    expect($software['@type'])->toBe('SoftwareApplication')
        ->and($software['applicationCategory'])->toBe('DeveloperApplication');

    $review = ReviewPreset::hydrate([
        'item_name' => 'Arkatek Web Package',
        'author_name' => 'Budi',
        'rating_value' => 5,
        'best_rating' => 5,
        'rating_count' => 12,
        'review_body' => 'Excellent!',
    ])->toArray();

    expect($review['@type'])->toBe('Review')
        ->and($review['reviewRating']['ratingValue'])->toBe(5.0)
        ->and($review['itemReviewed']['aggregateRating']['ratingCount'])->toBe(12);

    $video = VideoObjectPreset::hydrate([
        'name' => 'Intro Video',
        'description' => 'Getting started guide.',
        'thumbnail_url' => 'https://arkatek.co.id/thumb.jpg',
        'upload_date' => '2026-12-24',
        'duration' => 'PT5M30S',
    ])->toArray();

    expect($video['@type'])->toBe('VideoObject')
        ->and($video['thumbnailUrl'])->toBe('https://arkatek.co.id/thumb.jpg')
        ->and($video['duration'])->toBe('PT5M30S');
});

it('runs the enterprise upgrade migration cleanly and isolates tenancy & localization scopes', function (): void {
    $migration = include __DIR__ . '/../../database/migrations/add_enterprise_columns_to_schema_markups_table.php.stub';
    $migration->up();

    try {
        expect(DbSchema::hasColumn('schema_markups', 'tenant_id'))->toBeTrue()
            ->and(DbSchema::hasColumn('schema_markups', 'locale'))->toBeTrue();

        // Tenancy opt-in isolation
        config()->set('schema-org.tenancy.enabled', true);
        SchemaMarkup::factory()->create([
            'scope' => SchemaScope::Global->value,
            'tenant_id' => 'tenant-a',
            'schema_type' => 'Organization',
            'payload' => ['name' => 'Tenant A Org', 'url' => 'https://a.example.com'],
        ]);
        SchemaMarkup::factory()->create([
            'scope' => SchemaScope::Global->value,
            'tenant_id' => 'tenant-b',
            'schema_type' => 'Organization',
            'payload' => ['name' => 'Tenant B Org', 'url' => 'https://b.example.com'],
        ]);

        expect(SchemaMarkup::query()->forTenant('tenant-a')->count())->toBe(1)
            ->and(SchemaMarkup::query()->forTenant('tenant-a')->first()?->payload['name'])->toBe('Tenant A Org');

        config()->set('schema-org.tenancy.enabled', false);

        // Localization opt-in & auto inLanguage
        config()->set('schema-org.localization.enabled', true);
        config()->set('schema-org.localization.auto_in_language', true);
        app()->setLocale('id');

        SchemaMarkup::query()->delete();
        SchemaMarkup::factory()->create([
            'scope' => SchemaScope::Global->value,
            'locale' => 'id',
            'schema_type' => 'WebSite',
            'payload' => ['name' => 'Situs ID', 'url' => 'https://example.id'],
        ]);
        SchemaMarkup::factory()->create([
            'scope' => SchemaScope::Global->value,
            'locale' => 'en',
            'schema_type' => 'WebSite',
            'payload' => ['name' => 'Site EN', 'url' => 'https://example.com'],
        ]);

        $compiled = app(SchemaGraphCompiler::class)->compileToArray(url: 'https://example.id/');
        $webSite = collect($compiled['@graph'])->firstWhere('@type', 'WebSite');

        expect($webSite['name'])->toBe('Situs ID')
            ->and($webSite['inLanguage'])->toBe('id');
    } finally {
        config()->set('schema-org.tenancy.enabled', false);
        config()->set('schema-org.localization.enabled', false);
        $migration->down();
    }
});

it('validates value formats and broken @id references in RichResultsValidator v2', function (): void {
    $validator = new RichResultsValidator;

    $invalid = $validator->validatePayload('Product', [
        'name' => 'Widget',
        'price' => 10000,
        'currency' => 'idr',
        'offer_url' => 'not-a-valid-url',
    ]);

    expect($invalid->status)->toBe(SchemaHealthStatus::Error)
        ->and(array_column($invalid->errors, 'field'))
        ->toContain('currency')
        ->toContain('offer_url');

    $warnings = $validator->validatePayload('VideoObject', [
        'name' => 'Demo',
        'description' => 'Video demo',
        'thumbnail_url' => 'https://arkatek.co.id/thumb.jpg',
        'upload_date' => '24/12/2026',
        'duration' => '5 minutes',
    ]);

    expect(array_column($warnings->warnings, 'field'))
        ->toContain('upload_date')
        ->toContain('duration');

    $graphResult = $validator->validateGraph([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Article',
                '@id' => 'https://arkatek.co.id/post#article',
                'headline' => 'Hello',
                'author_name' => 'Raka',
                'date_published' => '2026-12-24',
                'publisher' => ['@id' => 'https://arkatek.co.id/#missing-org'],
            ],
        ],
    ]);

    expect($graphResult->hasErrors())->toBeTrue()
        ->and(array_column($graphResult->errors, 'field'))->toContain('@id');
});

<?php

declare(strict_types=1);

use Arkatek\FilamentSchemaOrg\Compiler\SchemaGraphCompiler;
use Arkatek\FilamentSchemaOrg\Enums\SchemaHealthStatus;
use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\Facades\FilamentSchemaOrg;
use Arkatek\FilamentSchemaOrg\Support\RawSchemaType;
use Arkatek\FilamentSchemaOrg\Support\SchemaHydrator;
use Arkatek\FilamentSchemaOrg\Validation\RichResultsValidator;
use Illuminate\Support\Arr;
use Spatie\SchemaOrg\Graph;

it('has complete key parity between en and id translation files', function (): void {
    $en = require __DIR__ . '/../../resources/lang/en/schema-org.php';
    $id = require __DIR__ . '/../../resources/lang/id/schema-org.php';

    $enKeys = array_keys(Arr::dot($en));
    $idKeys = array_keys(Arr::dot($id));

    sort($enKeys);
    sort($idKeys);

    expect($idKeys)->toBe($enKeys);

    foreach (Arr::dot($en) as $value) {
        expect($value)->toBeString()->not->toBe('');
    }

    foreach (Arr::dot($id) as $value) {
        expect($value)->toBeString()->not->toBe('');
    }
});

it('renders Indonesian translations and native dark-mode classes in Blade views', function (): void {
    app()->setLocale('id');

    $validResult = app(RichResultsValidator::class)->validatePayload('Organization', [
        'name' => 'Arkatek',
        'url' => 'https://arkatek.co.id',
        'logo' => 'https://arkatek.co.id/logo.png',
        'sameAs' => ['https://github.com/arkatekid'],
        'contact_telephone' => '+62-812-0000-0000',
    ]);

    $validatorHtml = view('filament-schema-org::components.validator-panel', [
        'result' => $validResult,
    ])->render();

    expect($validatorHtml)
        ->toContain('Validator Rich Results')
        ->toContain('Siap untuk Google Rich Results')
        ->toContain('dark:border-white/10')
        ->toContain('dark:bg-white/5')
        ->toContain('dark:text-emerald-400');

    $previewHtml = view('filament-schema-org::components.json-ld-preview', [
        'json' => '{}',
    ])->render();

    expect($previewHtml)
        ->toContain('Pratinjau Langsung JSON-LD @graph')
        ->toContain('Salin JSON-LD')
        ->toContain('Uji Google Rich Results')
        ->toContain('dark:border-white/10');
});

it('covers enum labels, DTO serialization, RawSchemaType, unknown hydrator fallback, and uncached compiler mode', function (): void {
    expect(SchemaScope::Global->getLabel())->toBe('Global')
        ->and(SchemaScope::Route->getLabel())->toBe('Route')
        ->and(SchemaScope::Model->getLabel())->toBe('Model')
        ->and(SchemaHealthStatus::Valid->getLabel())->toBe('Valid')
        ->and(SchemaHealthStatus::Valid->getColor())->toBe('success')
        ->and(SchemaHealthStatus::Warning->getColor())->toBe('warning')
        ->and(SchemaHealthStatus::Error->getColor())->toBe('danger')
        ->and(SchemaHealthStatus::Missing->getColor())->toBe('gray');

    $raw = new RawSchemaType(['@type' => 'Course', 'name' => 'PHP 8.4']);
    expect($raw->jsonSerialize())->toBe(['@type' => 'Course', 'name' => 'PHP 8.4'])
        ->and((string) $raw)->toContain('<script type="application/ld+json">');

    $fallback = app(SchemaHydrator::class)->hydrateFromArray('UnregisteredCustomType', ['name' => 'Test']);
    expect($fallback)->toBeInstanceOf(RawSchemaType::class)
        ->and($fallback->toArray())->toBe(['@type' => 'UnregisteredCustomType', 'name' => 'Test']);

    $validationArray = app(RichResultsValidator::class)->validatePayload('Article', [])->toArray();
    expect($validationArray['status'])->toBe('error')
        ->and($validationArray['errors'])->not->toBeEmpty();

    config()->set('schema-org.cache.enabled', false);
    $graph = FilamentSchemaOrg::compile(url: 'https://arkatek.co.id/');
    expect($graph)->toBeInstanceOf(Graph::class);

    FilamentSchemaOrg::clearCache();
    expect(app(SchemaGraphCompiler::class)->compileToArray(url: 'https://arkatek.co.id/'))->toHaveKey('@graph');
});

<?php

declare(strict_types=1);

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Resources\SchemaMarkupResource;
use Arkatek\FilamentSchemaOrg\Resources\SchemaMarkupResource\Pages\ListSchemaMarkups;
use Arkatek\FilamentSchemaOrg\Tables\Columns\SchemaHealthColumn;
use Arkatek\FilamentSchemaOrg\Widgets\SchemaAuditWidget;

it('formats smart target labels for Global, Route, and Model markups', function (): void {
    $global = SchemaMarkup::factory()->create([
        'scope' => SchemaScope::Global->value,
        'schema_type' => 'Organization',
    ]);

    $route = SchemaMarkup::factory()->create([
        'scope' => SchemaScope::Route->value,
        'route_pattern' => '/layanan/*',
        'schema_type' => 'Service',
    ]);

    $model = SchemaMarkup::factory()->create([
        'scope' => SchemaScope::Model->value,
        'model_type' => 'App\\Models\\Article',
        'model_id' => 42,
        'schema_type' => 'FAQPage',
    ]);

    expect(SchemaMarkupResource::formatTargetLabel($global))->toBe('Sitewide (Global)')
        ->and(SchemaMarkupResource::formatTargetLabel($route))->toBe('/layanan/*')
        ->and(SchemaMarkupResource::formatTargetLabel($model))->toBe('Article #42');
});

it('attaches count badges to all ListSchemaMarkups tabs', function (): void {
    SchemaMarkup::factory()->create([
        'scope' => SchemaScope::Global->value,
        'schema_type' => 'Organization',
    ]);

    SchemaMarkup::factory()->create([
        'scope' => SchemaScope::Route->value,
        'route_pattern' => '/about',
        'schema_type' => 'Service',
    ]);

    $tabs = (new ListSchemaMarkups)->getTabs();

    expect($tabs['global']->getBadge())->toBe('1')
        ->and($tabs['route']->getBadge())->toBe('1')
        ->and($tabs['all']->getBadge())->toBe('2');
});

it('attaches a diagnostic modal action on SchemaHealthColumn for touch/mobile devices', function (): void {
    $column = SchemaHealthColumn::make();
    $action = $column->getAction();

    expect($action)->not->toBeNull()
        ->and($action?->getName())->toBe('inspect_schema_health');
});

it('creates Global Organization and WebSite via the Site Identity Setup Wizard', function (): void {
    expect(SchemaMarkupResource::hasCompleteSiteIdentity())->toBeFalse();

    SchemaMarkupResource::createOrUpdateSiteIdentity([
        'name' => 'PT Arka Inovasi Teknologi',
        'url' => 'https://arkatek.co.id',
        'logo' => 'https://arkatek.co.id/logo.png',
        'sameAs' => ['https://github.com/arkatekid'],
    ]);

    expect(SchemaMarkupResource::hasCompleteSiteIdentity())->toBeTrue();

    $org = SchemaMarkup::query()
        ->where('scope', SchemaScope::Global->value)
        ->where('schema_type', 'Organization')
        ->first();

    $site = SchemaMarkup::query()
        ->where('scope', SchemaScope::Global->value)
        ->where('schema_type', 'WebSite')
        ->first();

    expect($org)->not->toBeNull()
        ->and($org?->payload)->toMatchArray([
            'name' => 'PT Arka Inovasi Teknologi',
            'url' => 'https://arkatek.co.id',
            'logo' => 'https://arkatek.co.id/logo.png',
            'sameAs' => ['https://github.com/arkatekid'],
        ])
        ->and($site)->not->toBeNull()
        ->and($site?->payload)->toMatchArray([
            'name' => 'PT Arka Inovasi Teknologi',
            'url' => 'https://arkatek.co.id',
        ]);
});

it('builds SchemaAuditWidget stats with icons and health percentage safely without an active panel', function (): void {
    SchemaMarkup::factory()->create([
        'scope' => SchemaScope::Global->value,
        'schema_type' => 'Organization',
        'payload' => [
            'name' => 'Arkatek',
            'url' => 'https://arkatek.co.id',
            'logo' => 'https://arkatek.co.id/logo.png',
            'sameAs' => ['https://github.com/arkatekid'],
            'contact_telephone' => '+62-812-0000-0000',
        ],
        'is_active' => true,
    ]);

    $widget = new SchemaAuditWidget;
    $ref = new ReflectionMethod($widget, 'getStats');
    $stats = $ref->invoke($widget);

    expect($stats)->toHaveCount(4)
        ->and($stats[1]->getDescription())->toContain('100% healthy')
        ->and($stats[0]->getDescriptionIcon())->not->toBeNull();
});

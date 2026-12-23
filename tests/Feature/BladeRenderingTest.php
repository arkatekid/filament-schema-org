<?php

declare(strict_types=1);

use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Tests\Fixtures\TestArticle;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;

beforeEach(function (): void {
    if (! Schema::hasTable('test_articles')) {
        Schema::create('test_articles', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->timestamps();
        });
    }
});

it('renders empty string when graph has no entities', function (): void {
    $componentHtml = trim(Blade::render('<x-filament-schema-org::head url="https://arkatek.co.id/" />'));
    $directiveHtml = trim(Blade::render("@filamentSchemaOrg(null, 'https://arkatek.co.id/')"));

    expect($componentHtml)->toBe('')
        ->and($directiveHtml)->toBe('');
});

it('renders the head Blade component with model schema and optional nonce', function (): void {
    SchemaMarkup::factory()->global()->ofType('Organization', [
        'name' => 'Arkatek',
        'url' => 'https://arkatek.co.id',
    ])->create();

    $article = TestArticle::query()->create(['title' => 'Panduan Blade Schema']);

    $html = Blade::render(
        '<x-filament-schema-org::head :model="$article" url="https://arkatek.co.id/artikel/blade" nonce="csp-token" />',
        ['article' => $article],
    );

    expect($html)
        ->toContain('<script type="application/ld+json" nonce="csp-token">')
        ->toContain('"@context":"https://schema.org"')
        ->toContain('Panduan Blade Schema')
        ->toContain('Arkatek')
        ->toContain('BreadcrumbList');
});

it('renders the @filamentSchemaOrg Blade directive cleanly', function (): void {
    SchemaMarkup::factory()->global()->ofType('Organization', [
        'name' => 'Arkatek Directive',
        'url' => 'https://arkatek.co.id',
    ])->create();

    $article = TestArticle::query()->create(['title' => 'Directive Article']);

    $withModel = Blade::render(
        "@filamentSchemaOrg(\$article, 'https://arkatek.co.id/artikel/directive')",
        ['article' => $article],
    );

    $withoutArgs = Blade::render('@filamentSchemaOrg()');

    expect($withModel)
        ->toContain('<script type="application/ld+json">')
        ->toContain('Directive Article')
        ->and($withoutArgs)
        ->toContain('Arkatek Directive');
});

it('escapes XSS payloads safely using JSON_HEX_TAG', function (): void {
    SchemaMarkup::factory()->global()->ofType('Organization', [
        'name' => '</script><script>alert(1)</script>',
        'url' => 'https://arkatek.co.id',
    ])->create();

    $componentHtml = Blade::render('<x-filament-schema-org::head url="https://arkatek.co.id/" />');
    $directiveHtml = Blade::render("@filamentSchemaOrg(null, 'https://arkatek.co.id/')");

    expect($componentHtml)
        ->toContain('\u003C/script\u003E')
        ->not->toContain('<script>alert(1)</script>')
        ->and($directiveHtml)
        ->toContain('\u003C/script\u003E')
        ->not->toContain('<script>alert(1)</script>');
});

<?php

declare(strict_types=1);

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Tests\Fixtures\TestArticle;
use Illuminate\Database\Schema\Blueprint;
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

it('creates schema markup records with defaults and casts', function (): void {
    $markup = SchemaMarkup::factory()->create([
        'schema_type' => 'Organization',
        'payload' => ['name' => 'Arkatek', 'url' => 'https://arkatek.co.id'],
    ]);

    expect($markup->scope)->toBe(SchemaScope::Global)
        ->and($markup->payload)->toBe(['name' => 'Arkatek', 'url' => 'https://arkatek.co.id'])
        ->and($markup->is_active)->toBeTrue()
        ->and($markup->priority)->toBe(0);
});

it('auto-infers scope when creating without explicit scope', function (): void {
    $article = TestArticle::query()->create(['title' => 'Panduan JSON-LD']);

    $global = SchemaMarkup::query()->create([
        'schema_type' => 'Organization',
        'payload' => ['name' => 'Arkatek'],
    ]);

    $route = SchemaMarkup::query()->create([
        'route_pattern' => '/layanan/*',
        'schema_type' => 'Service',
        'payload' => ['name' => 'Konsultasi Software'],
    ]);

    $model = SchemaMarkup::query()->create([
        'model_type' => $article->getMorphClass(),
        'model_id' => $article->getKey(),
        'schema_type' => 'FAQPage',
        'payload' => ['mainEntity' => []],
    ]);

    expect($global->scope)->toBe(SchemaScope::Global)
        ->and($route->scope)->toBe(SchemaScope::Route)
        ->and($model->scope)->toBe(SchemaScope::Model);
});

it('supports query scopes for active, scope, route, model, type, and ordering', function (): void {
    $article = TestArticle::query()->create(['title' => 'Artikel Utama']);
    $otherArticle = TestArticle::query()->create(['title' => 'Artikel Lain']);

    $globalActive = SchemaMarkup::factory()->global()->ofType('Organization')->withPriority(20)->create();
    $globalInactive = SchemaMarkup::factory()->global()->inactive()->ofType('WebSite')->create();
    $routeHome = SchemaMarkup::factory()->forRoute('/')->ofType('WebSite')->withPriority(1)->create();
    $routeServices = SchemaMarkup::factory()->forRoute('/layanan/*')->ofType('Service')->withPriority(10)->create();
    $modelMarkup = SchemaMarkup::factory()->forModel($article)->ofType('FAQPage')->withPriority(15)->create();
    SchemaMarkup::factory()->forModel($otherArticle)->ofType('FAQPage')->withPriority(25)->create();

    expect(SchemaMarkup::query()->active()->count())->toBe(5)
        ->and(SchemaMarkup::query()->global()->pluck('id')->all())->toEqualCanonicalizing([$globalActive->id, $globalInactive->id])
        ->and(SchemaMarkup::query()->forScope(SchemaScope::Route)->count())->toBe(2)
        ->and(SchemaMarkup::query()->forScope('global')->count())->toBe(2)
        ->and(SchemaMarkup::query()->forRoute('/')->pluck('id')->all())->toBe([$routeHome->id])
        ->and(SchemaMarkup::query()->forRoute('/layanan/*')->pluck('id')->all())->toBe([$routeServices->id])
        ->and(SchemaMarkup::query()->forModel($article)->pluck('id')->all())->toBe([$modelMarkup->id])
        ->and(SchemaMarkup::query()->ofType('FAQPage')->count())->toBe(2)
        ->and(SchemaMarkup::query()->active()->ordered()->first()?->id)->toBe($routeHome->id);
});

it('resolves the polymorphic parent model relation', function (): void {
    $article = TestArticle::query()->create(['title' => 'Artikel Relasi']);
    $markup = SchemaMarkup::factory()->forModel($article)->create();

    expect($markup->model)->toBeInstanceOf(TestArticle::class)
        ->and($markup->model?->getKey())->toBe($article->getKey());
});

it('matches exact, normalized, wildcard, and named routes', function (): void {
    $exact = SchemaMarkup::factory()->forRoute('/tentang-kami')->make();
    $wildcard = SchemaMarkup::factory()->forRoute('/layanan/*')->make();
    $named = SchemaMarkup::factory()->forRoute('pricing.index')->make();
    $global = SchemaMarkup::factory()->global()->make();

    expect($exact->matchesRoute('/tentang-kami'))->toBeTrue()
        ->and($exact->matchesRoute('tentang-kami'))->toBeTrue()
        ->and($exact->matchesRoute('/kontak'))->toBeFalse()
        ->and($wildcard->matchesRoute('/layanan/web-development'))->toBeTrue()
        ->and($wildcard->matchesRoute('layanan/mobile'))->toBeTrue()
        ->and($wildcard->matchesRoute('/artikel/test'))->toBeFalse()
        ->and($named->matchesRoute('/harga', 'pricing.index'))->toBeTrue()
        ->and($named->matchesRoute('/harga', 'home'))->toBeFalse()
        ->and($global->matchesRoute('/'))->toBeFalse();
});

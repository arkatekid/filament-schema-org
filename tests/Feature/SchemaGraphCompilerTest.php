<?php

declare(strict_types=1);

use Arkatek\FilamentSchemaOrg\Compiler\SchemaGraphCompiler;
use Arkatek\FilamentSchemaOrg\Facades\FilamentSchemaOrg;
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

    config()->set('schema-org.auto_breadcrumbs', true);
    config()->set('schema-org.cache.enabled', true);
});

it('compiles global, route, model default, and model DB markups into one @graph with @id links', function (): void {
    SchemaMarkup::factory()->global()->ofType('Organization', [
        'name' => 'PT Arka Inovasi Teknologi',
        'url' => 'https://arkatek.co.id',
    ])->create();

    SchemaMarkup::factory()->global()->ofType('WebSite', [
        'name' => 'Arkatek',
        'url' => 'https://arkatek.co.id',
    ])->create();

    SchemaMarkup::factory()->forRoute('/artikel/*')->ofType('Service', [
        'name' => 'Konsultasi Software',
    ])->create();

    $article = TestArticle::query()->create(['title' => 'Panduan JSON-LD']);

    $article->schemaMarkups()->create([
        'schema_type' => 'FAQPage',
        'payload' => [
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'Apa itu JSON-LD?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Format data terstruktur berbasis JSON.',
                    ],
                ],
            ],
        ],
    ]);

    $result = FilamentSchemaOrg::compileToArray(
        model: $article,
        url: 'https://arkatek.co.id/artikel/panduan-json-ld',
    );

    expect($result['@context'])->toBe('https://schema.org')
        ->and($result['@graph'])->toBeArray();

    $graph = collect($result['@graph']);
    $org = $graph->firstWhere('@type', 'Organization');
    $webSite = $graph->firstWhere('@type', 'WebSite');
    $articleNode = $graph->firstWhere('@type', 'Article');
    $service = $graph->firstWhere('@type', 'Service');
    $faq = $graph->firstWhere('@type', 'FAQPage');
    $breadcrumb = $graph->firstWhere('@type', 'BreadcrumbList');

    expect($org)->not->toBeNull()
        ->and($org['@id'])->toBe('https://arkatek.co.id/#organization')
        ->and($webSite['@id'])->toBe('https://arkatek.co.id/#website')
        ->and($webSite['publisher'])->toBe(['@id' => 'https://arkatek.co.id/#organization'])
        ->and($articleNode['headline'])->toBe('Panduan JSON-LD')
        ->and($articleNode['publisher'])->toBe(['@id' => 'https://arkatek.co.id/#organization'])
        ->and($service['name'])->toBe('Konsultasi Software')
        ->and($faq['mainEntity'])->toHaveCount(1)
        ->and($breadcrumb)->not->toBeNull();
});

it('merges DB override properties into existing defaultSchemaOrg node without duplication', function (): void {
    $article = TestArticle::query()->create(['title' => 'Judul Asli']);

    $article->schemaMarkups()->create([
        'schema_type' => 'Article',
        'payload' => [
            'headline' => 'Judul Override SEO',
            'image' => 'https://arkatek.co.id/cover.jpg',
        ],
    ]);

    $result = app(SchemaGraphCompiler::class)->compileToArray(
        model: $article,
        url: 'https://arkatek.co.id/artikel/override',
    );

    $articles = collect($result['@graph'])->where('@type', 'Article')->values();

    expect($articles)->toHaveCount(1)
        ->and($articles[0]['headline'])->toBe('Judul Override SEO')
        ->and($articles[0]['image'])->toBe('https://arkatek.co.id/cover.jpg');
});

it('includes multiple CustomJsonLd markups without colliding', function (): void {
    SchemaMarkup::factory()->global()->ofType('CustomJsonLd', [
        '@type' => 'SoftwareApplication',
        'name' => 'App Satu',
    ])->create();

    SchemaMarkup::factory()->global()->ofType('CustomJsonLd', [
        '@type' => 'SoftwareApplication',
        'name' => 'App Dua',
    ])->create();

    $result = app(SchemaGraphCompiler::class)->compileToArray(url: 'https://arkatek.co.id/');
    $names = collect($result['@graph'])->pluck('name')->all();

    expect($names)->toContain('App Satu', 'App Dua');
});

it('generates auto breadcrumbs, supports custom breadcrumbs, and respects config toggle', function (): void {
    $compiler = app(SchemaGraphCompiler::class);

    $root = $compiler->compileToArray(url: 'https://arkatek.co.id/');
    expect(collect($root['@graph'])->firstWhere('@type', 'BreadcrumbList'))->toBeNull();

    $auto = $compiler->compileToArray(url: 'https://arkatek.co.id/artikel/panduan-seo');
    $autoCrumb = collect($auto['@graph'])->firstWhere('@type', 'BreadcrumbList');
    expect($autoCrumb['itemListElement'])->toHaveCount(3)
        ->and($autoCrumb['itemListElement'][0]['name'])->toBe('Home')
        ->and($autoCrumb['itemListElement'][2]['name'])->toBe('Panduan Seo');

    $custom = $compiler->compileToArray(
        url: 'https://arkatek.co.id/artikel/panduan-seo',
        breadcrumbs: [
            ['name' => 'Beranda', 'url' => 'https://arkatek.co.id/'],
            ['name' => 'Panduan SEO Lengkap'],
        ],
    );
    $customCrumb = collect($custom['@graph'])->firstWhere('@type', 'BreadcrumbList');
    expect($customCrumb['itemListElement'])->toHaveCount(2)
        ->and($customCrumb['itemListElement'][0]['name'])->toBe('Beranda');

    config()->set('schema-org.auto_breadcrumbs', false);
    $disabled = $compiler->compileToArray(url: 'https://arkatek.co.id/artikel/tanpa-breadcrumb');
    expect(collect($disabled['@graph'])->firstWhere('@type', 'BreadcrumbList'))->toBeNull();
});

it('renders XSS-safe script tags with optional nonce and empty string when graph is empty', function (): void {
    $compiler = app(SchemaGraphCompiler::class);

    expect($compiler->compileToScript(url: 'https://arkatek.co.id/'))->toBe('');

    SchemaMarkup::factory()->global()->ofType('Organization', [
        'name' => '</script><script>alert(1)</script>',
        'url' => 'https://arkatek.co.id',
    ])->create();

    $script = $compiler->compileToScript(url: 'https://arkatek.co.id/', nonce: 'abc123');

    expect($script)->toStartWith('<script type="application/ld+json" nonce="abc123">')
        ->and($script)->toEndWith('</script>')
        ->and($script)->toContain('\u003C/script\u003E')
        ->and($script)->not->toContain('<script>alert(1)</script>');
});

it('caches compiled graphs and automatically invalidates via SchemaMarkupObserver and model events', function (): void {
    $compiler = app(SchemaGraphCompiler::class);

    $org = SchemaMarkup::factory()->global()->ofType('Organization', [
        'name' => 'Arkatek Awal',
        'url' => 'https://arkatek.co.id',
    ])->create();

    $articleA = TestArticle::query()->create(['title' => 'Artikel A']);
    $articleB = TestArticle::query()->create(['title' => 'Artikel B']);

    $firstGlobal = $compiler->compileToArray(url: 'https://arkatek.co.id/');
    expect(collect($firstGlobal['@graph'])->firstWhere('@type', 'Organization')['name'])->toBe('Arkatek Awal');

    // Updating Global markup invalidates global graph cache via SchemaMarkupObserver
    $org->update(['payload' => ['name' => 'Arkatek Baru', 'url' => 'https://arkatek.co.id']]);
    $updatedGlobal = $compiler->compileToArray(url: 'https://arkatek.co.id/');
    expect(collect($updatedGlobal['@graph'])->firstWhere('@type', 'Organization')['name'])->toBe('Arkatek Baru');

    // Warm caches for both articles
    $compiler->compileToArray(model: $articleA, url: 'https://arkatek.co.id/a');
    $compiler->compileToArray(model: $articleB, url: 'https://arkatek.co.id/b');

    // Adding a model markup on Article A invalidates Article A's compiled graph
    $faqA = $articleA->schemaMarkups()->create([
        'schema_type' => 'FAQPage',
        'payload' => ['mainEntity' => []],
    ]);

    $recompiledA = $compiler->compileToArray(model: $articleA, url: 'https://arkatek.co.id/a');
    expect(collect($recompiledA['@graph'])->firstWhere('@type', 'FAQPage'))->not->toBeNull();

    // Deleting the model markup removes it from Article A's compiled graph
    $faqA->delete();
    $afterDeleteA = $compiler->compileToArray(model: $articleA, url: 'https://arkatek.co.id/a');
    expect(collect($afterDeleteA['@graph'])->firstWhere('@type', 'FAQPage'))->toBeNull();

    // Updating parent model invalidates its compiled graph
    $articleB->update(['title' => 'Artikel B Diperbarui']);
    $recompiledB = $compiler->compileToArray(model: $articleB, url: 'https://arkatek.co.id/b');
    expect(collect($recompiledB['@graph'])->firstWhere('@type', 'Article')['headline'])->toBe('Artikel B Diperbarui');
});

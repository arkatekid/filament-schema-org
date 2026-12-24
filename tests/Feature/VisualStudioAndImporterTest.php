<?php

declare(strict_types=1);

use Arkatek\FilamentSchemaOrg\Compiler\SchemaGraphCompiler;
use Arkatek\FilamentSchemaOrg\Concerns\InteractsWithSchemaOrg;
use Arkatek\FilamentSchemaOrg\Contracts\HasSchemaOrg;
use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\Forms\Components\SchemaOrgBuilder;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Support\GraphInspector;
use Arkatek\FilamentSchemaOrg\Support\JsonLdImporter;
use Arkatek\FilamentSchemaOrg\Support\ModelSchemaExtractor;
use Arkatek\FilamentSchemaOrg\Validation\RichResultsValidator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Spatie\SchemaOrg\Schema;

it('compiles a full-page merged @graph with unsaved live overrides without touching the DB', function (): void {
    SchemaMarkup::factory()->create([
        'scope' => SchemaScope::Global->value,
        'schema_type' => 'Organization',
        'payload' => ['name' => 'Arkatek', 'url' => 'https://arkatek.co.id'],
        'is_active' => true,
        'priority' => 0,
    ]);

    $compiler = app(SchemaGraphCompiler::class);
    $graph = $compiler->compileWithLiveOverrides(null, [
        [
            'schema_type' => 'FAQPage',
            'is_active' => true,
            'payload' => [
                'questions' => [
                    ['question' => 'Is it fast?', 'answer' => 'Yes, cached and lightweight.'],
                ],
            ],
        ],
        [
            'schema_type' => 'Service',
            'is_active' => false,
            'payload' => ['name' => 'Inactive Service'],
        ],
    ], 'https://arkatek.co.id/faq');

    $types = array_column($graph['@graph'], '@type');

    expect($types)->toContain('Organization')
        ->toContain('FAQPage')
        ->not->toContain('Service');
});

it('inspects @id links and reports unresolved broken references', function (): void {
    $inspection = GraphInspector::inspect([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => 'https://arkatek.co.id/#organization',
                'name' => 'Arkatek',
            ],
            [
                '@type' => 'Article',
                '@id' => 'https://arkatek.co.id/post/#article',
                'headline' => 'Connected Graph',
                'publisher' => ['@id' => 'https://arkatek.co.id/#organization'],
                'author' => ['@id' => 'https://arkatek.co.id/#missing-author'],
            ],
        ],
    ]);

    expect($inspection['nodes'])->toHaveCount(2)
        ->and($inspection['nodes'][0]['incoming_count'])->toBe(1)
        ->and($inspection['broken_references'])->toHaveCount(1)
        ->and($inspection['broken_references'][0]['target_id'])->toBe('https://arkatek.co.id/#missing-author');
});

it('computes completeness percentage and renders Click-to-Focus validator + 4-tab studio preview', function (): void {
    $validator = new RichResultsValidator;
    $partial = $validator->validatePayload('Organization', [
        'name' => 'Arkatek',
        'url' => 'https://arkatek.co.id',
    ]);

    expect($partial->completeness)->toBe(40); // 2 of 5 (2 required + 3 recommended)

    $validatorHtml = view('filament-schema-org::components.validator-panel', [
        'result' => $partial,
    ])->render();

    expect($validatorHtml)
        ->toContain('fso-validator__progress-bar')
        ->toContain('40%')
        ->toContain('data-focus-field="logo"');

    $previewHtml = view('filament-schema-org::components.json-ld-preview', [
        'json' => '{"@type":"Product"}',
        'fullPageJson' => '{"@graph":[]}',
        'graphInspection' => [
            'nodes' => [['type' => 'Product', 'id' => '#p1', 'label' => 'Pro Plan', 'outgoing' => [], 'incoming_count' => 0]],
            'broken_references' => [],
        ],
        'serpPreview' => SchemaOrgBuilder::buildSerpPreview('Product', [
            'name' => 'Pro Plan',
            'description' => 'All features included.',
            'price' => 1500000,
            'currency' => 'IDR',
            'availability' => 'https://schema.org/InStock',
        ]),
    ])->render();

    expect($previewHtml)
        ->toContain('Entity JSON-LD')
        ->toContain('Full Page @graph')
        ->toContain('Google SERP Preview')
        ->toContain('@id Inspector')
        ->toContain('IDR 1.500.000');
});

it('extracts default schema properties from HasSchemaOrg models and provides starter templates', function (): void {
    $model = new class extends Model implements HasSchemaOrg
    {
        use InteractsWithSchemaOrg;

        public function defaultSchemaOrg(): array
        {
            return [
                Schema::blogPosting()
                    ->headline('My Post')
                    ->description('Post summary')
                    ->author(Schema::person()->name('Raka Haikal'))
                    ->setProperty('datePublished', '2026-12-24'),
            ];
        }
    };

    $extracted = ModelSchemaExtractor::extractFromModel($model, 'Article');

    expect($extracted)->toMatchArray([
        'article_type' => 'BlogPosting',
        'headline' => 'My Post',
        'description' => 'Post summary',
        'author_name' => 'Raka Haikal',
        'date_published' => '2026-12-24',
    ]);

    expect(ModelSchemaExtractor::starterTemplate('Organization'))->toHaveKey('name')
        ->and(ModelSchemaExtractor::starterTemplate('FAQPage'))->toHaveKey('questions')
        ->and(ModelSchemaExtractor::starterTemplate('CustomJsonLd'))->toHaveKey('json');
});

it('imports JSON-LD from raw JSON, HTML script tags, @graph, and guards against SSRF URLs', function (): void {
    $html = <<<'HTML'
    <html><head>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {"@type": "Organization", "name": "Arkatek", "url": "https://arkatek.co.id"},
        {"@type": "PodcastSeries", "name": "Laravel Mastery"}
      ]
    }
    </script>
    </head></html>
    HTML;

    $entities = JsonLdImporter::parseInput($html);

    expect($entities)->toHaveCount(2)
        ->and($entities[0]['schema_type'])->toBe('Organization')
        ->and($entities[0]['payload']['name'])->toBe('Arkatek')
        ->and($entities[1]['schema_type'])->toBe('CustomJsonLd')
        ->and($entities[1]['payload']['json'])->toContain('Laravel Mastery');

    // SSRF guards
    expect(JsonLdImporter::isSafePublicUrl('http://127.0.0.1/admin'))->toBeFalse()
        ->and(JsonLdImporter::isSafePublicUrl('http://localhost/test'))->toBeFalse()
        ->and(JsonLdImporter::isSafePublicUrl('http://169.254.169.254/latest/meta-data/'))->toBeFalse()
        ->and(JsonLdImporter::isSafePublicUrl('file:///etc/passwd'))->toBeFalse()
        ->and(JsonLdImporter::isSafePublicUrl('https://arkatek.co.id/blog'))->toBeTrue();

    expect(fn () => JsonLdImporter::fetchFromUrl('http://127.0.0.1/secret'))
        ->toThrow(InvalidArgumentException::class);

    Http::fake([
        'https://arkatek.co.id/*' => Http::response('<script type="application/ld+json">{"@type":"WebSite","name":"Arkatek","url":"https://arkatek.co.id"}</script>', 200),
    ]);

    $fetched = JsonLdImporter::fetchFromUrl('https://arkatek.co.id/home');
    expect($fetched)->toHaveCount(1)
        ->and($fetched[0]['schema_type'])->toBe('WebSite');
});

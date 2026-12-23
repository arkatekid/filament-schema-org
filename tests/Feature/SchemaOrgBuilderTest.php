<?php

declare(strict_types=1);

use Arkatek\FilamentSchemaOrg\Enums\SchemaHealthStatus;
use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\Forms\Components\SchemaOrgBuilder;
use Arkatek\FilamentSchemaOrg\Validation\RichResultsValidator;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;

it('instantiates SchemaOrgBuilder as a configured Filament Section', function (): void {
    $builder = SchemaOrgBuilder::make()
        ->scope(SchemaScope::Route)
        ->schemaRelationship('customMarkups')
        ->withoutRelationship()
        ->showPreview(false)
        ->showValidator(false);

    expect($builder)->toBeInstanceOf(Section::class)
        ->and($builder->getSchemaScope())->toBe(SchemaScope::Route)
        ->and($builder->getSchemaRelationshipName())->toBe('customMarkups')
        ->and($builder->shouldUseRelationship())->toBeFalse()
        ->and($builder->shouldShowPreview())->toBeFalse()
        ->and($builder->shouldShowValidator())->toBeFalse();
});

it('resolves dynamic preset form fields for selected schema types', function (): void {
    expect(SchemaOrgBuilder::resolvePayloadFields(null))->toBe([])
        ->and(SchemaOrgBuilder::resolvePayloadFields('UnknownType'))->toBe([]);

    foreach (['Organization', 'Article', 'FAQPage', 'Product', 'CustomJsonLd'] as $type) {
        $fields = SchemaOrgBuilder::resolvePayloadFields($type);
        expect($fields)->not->toBeEmpty()
            ->and($fields[0])->toBeInstanceOf(Component::class);
    }
});

it('validates live payloads and builds pretty-printed @graph preview JSON', function (): void {
    expect(SchemaOrgBuilder::validateLivePayload(null, []))->toBeNull();

    $errorResult = SchemaOrgBuilder::validateLivePayload('Article', []);
    expect($errorResult?->status)->toBe(SchemaHealthStatus::Error);

    $validResult = SchemaOrgBuilder::validateLivePayload('Organization', [
        'name' => 'PT Arka Inovasi Teknologi',
        'url' => 'https://arkatek.co.id',
        'logo' => 'https://arkatek.co.id/logo.png',
        'sameAs' => ['https://github.com/arkatekid'],
        'contact_telephone' => '+62-812-0000-0000',
    ]);
    expect($validResult?->status)->toBe(SchemaHealthStatus::Valid);

    $preview = SchemaOrgBuilder::buildLivePreview('FAQPage', [
        'questions' => [
            ['question' => 'Apa itu JSON-LD?', 'answer' => 'Format data terstruktur.'],
        ],
    ]);

    $decoded = json_decode($preview, true);
    expect($decoded)->toBeArray()
        ->and($decoded['@context'])->toBe('https://schema.org')
        ->and($decoded['@graph'][0]['@type'])->toBe('FAQPage');

    $customPreview = SchemaOrgBuilder::buildLivePreview('CustomJsonLd', [
        'json' => '{"@type":"Course","name":"Filament v5"}',
    ]);
    expect(json_decode($customPreview, true)['@graph'][0]['name'])->toBe('Filament v5');
});

it('renders validator-panel and json-ld-preview Blade views cleanly', function (): void {
    $result = app(RichResultsValidator::class)->validatePayload('Product', [
        'name' => 'Website Laravel',
    ]);

    $validatorHtml = view('filament-schema-org::components.validator-panel', [
        'result' => $result,
    ])->render();

    expect($validatorHtml)
        ->toContain('Rich Results Validator')
        ->toContain('2 Errors')
        ->toContain('Required field');

    $previewHtml = view('filament-schema-org::components.json-ld-preview', [
        'json' => '{"@context":"https://schema.org","@graph":[]}',
        'richResultsUrl' => SchemaOrgBuilder::RICH_RESULTS_TEST_URL,
    ])->render();

    expect($previewHtml)
        ->toContain('Copy JSON-LD')
        ->toContain('Google Rich Results Test')
        ->toContain('https://search.google.com/test/rich-results');
});

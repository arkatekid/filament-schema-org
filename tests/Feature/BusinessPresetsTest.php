<?php

declare(strict_types=1);

use Arkatek\FilamentSchemaOrg\Compiler\SchemaGraphCompiler;
use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Presets\CustomJsonLdPreset;
use Arkatek\FilamentSchemaOrg\Presets\FAQPagePreset;
use Arkatek\FilamentSchemaOrg\Presets\LocalBusinessPreset;
use Arkatek\FilamentSchemaOrg\Presets\ProductPreset;
use Arkatek\FilamentSchemaOrg\Presets\ServicePreset;
use Arkatek\FilamentSchemaOrg\Registry\SchemaRegistry;
use Arkatek\FilamentSchemaOrg\Support\RawSchemaType;
use Filament\Forms\Components\CodeEditor;
use Spatie\SchemaOrg\FAQPage;
use Spatie\SchemaOrg\LocalBusiness;
use Spatie\SchemaOrg\Product;
use Spatie\SchemaOrg\Service;

it('registers all 9 built-in presets in SchemaRegistry and filters scopes accurately', function (): void {
    $registry = app(SchemaRegistry::class);

    expect($registry->all())->toHaveKeys([
        'Organization',
        'WebSite',
        'Article',
        'BreadcrumbList',
        'FAQPage',
        'Product',
        'Service',
        'LocalBusiness',
        'CustomJsonLd',
    ]);

    expect($registry->options(SchemaScope::Global))
        ->toHaveKeys(['Organization', 'WebSite', 'LocalBusiness', 'CustomJsonLd'])
        ->not->toHaveKey('FAQPage')
        ->not->toHaveKey('Product')
        ->not->toHaveKey('Service');
});

it('hydrates FAQPagePreset repeater items into Question and Answer entities', function (): void {
    expect(FAQPagePreset::formSchema())->not->toBeEmpty();

    $schema = FAQPagePreset::hydrate([
        'questions' => [
            [
                'question' => 'Berapa lama pembuatan website?',
                'answer' => 'Rata-rata 3 sampai 6 minggu tergantung kompleksitas.',
            ],
        ],
    ]);

    expect($schema)->toBeInstanceOf(FAQPage::class);

    $data = $schema->toArray();
    expect($data['mainEntity'])->toHaveCount(1)
        ->and($data['mainEntity'][0]['@type'])->toBe('Question')
        ->and($data['mainEntity'][0]['name'])->toBe('Berapa lama pembuatan website?')
        ->and($data['mainEntity'][0]['acceptedAnswer']['@type'])->toBe('Answer');
});

it('hydrates ProductPreset with sku, brand, and offers', function (): void {
    expect(ProductPreset::formSchema())->not->toBeEmpty();

    $schema = ProductPreset::hydrate([
        'name' => 'Paket Website Korporat',
        'description' => 'Website Laravel & Filament v5 siap produksi.',
        'sku' => 'ARK-WEB-001',
        'brand' => 'Arkatek',
        'price' => 15000000,
        'currency' => 'IDR',
        'availability' => 'https://schema.org/InStock',
        'offer_url' => 'https://arkatek.co.id/harga',
    ]);

    expect($schema)->toBeInstanceOf(Product::class);

    $data = $schema->toArray();
    expect($data['sku'])->toBe('ARK-WEB-001')
        ->and($data['brand']['name'])->toBe('Arkatek')
        ->and($data['offers']['@type'])->toBe('Offer')
        ->and($data['offers']['price'])->toBe(15000000.0)
        ->and($data['offers']['priceCurrency'])->toBe('IDR')
        ->and($data['offers']['availability'])->toBe('https://schema.org/InStock');
});

it('hydrates ServicePreset with provider, areaServed, and offers', function (): void {
    expect(ServicePreset::formSchema())->not->toBeEmpty();

    $schema = ServicePreset::hydrate([
        'name' => 'Custom Software Engineering',
        'service_type' => 'Web Application Development',
        'provider_name' => 'PT Arka Inovasi Teknologi',
        'provider_url' => 'https://arkatek.co.id',
        'area_served' => 'Indonesia',
        'price' => 25000000,
        'currency' => 'IDR',
    ]);

    expect($schema)->toBeInstanceOf(Service::class);

    $data = $schema->toArray();
    expect($data['serviceType'])->toBe('Web Application Development')
        ->and($data['areaServed'])->toBe('Indonesia')
        ->and($data['provider']['@type'])->toBe('Organization')
        ->and($data['provider']['name'])->toBe('PT Arka Inovasi Teknologi')
        ->and($data['offers']['priceCurrency'])->toBe('IDR');
});

it('hydrates LocalBusinessPreset with address, geo coordinates, and opening hours', function (): void {
    expect(LocalBusinessPreset::formSchema())->not->toBeEmpty();

    $schema = LocalBusinessPreset::hydrate([
        'name' => 'Arkatek HQ',
        'telephone' => '+62-812-0000-0000',
        'price_range' => '$$',
        'street_address' => 'Jl. Sudirman No. 10',
        'address_locality' => 'Jakarta Selatan',
        'address_region' => 'DKI Jakarta',
        'postal_code' => '12190',
        'address_country' => 'ID',
        'latitude' => -6.2241,
        'longitude' => 106.8095,
        'opening_hours' => ['Mo-Fr 09:00-17:00'],
        'has_map' => 'https://maps.google.com/?q=-6.2241,106.8095',
    ]);

    expect($schema)->toBeInstanceOf(LocalBusiness::class);

    $data = $schema->toArray();
    expect($data['address']['@type'])->toBe('PostalAddress')
        ->and($data['address']['addressLocality'])->toBe('Jakarta Selatan')
        ->and($data['geo']['@type'])->toBe('GeoCoordinates')
        ->and($data['geo']['latitude'])->toBe(-6.2241)
        ->and($data['openingHours'])->toBe(['Mo-Fr 09:00-17:00'])
        ->and($data['hasMap'])->toBe('https://maps.google.com/?q=-6.2241,106.8095');
});

it('hydrates CustomJsonLdPreset from JSON string and array payloads and compiles via SchemaGraphCompiler', function (): void {
    $fields = CustomJsonLdPreset::formSchema();
    expect($fields[0])->toBeInstanceOf(CodeEditor::class);

    $fromJsonString = CustomJsonLdPreset::hydrate([
        'json' => '{"@context":"https://schema.org","@type":"SoftwareApplication","name":"Arkatek CLI"}',
    ]);

    expect($fromJsonString)->toBeInstanceOf(RawSchemaType::class)
        ->and($fromJsonString->toArray())->toBe([
            '@type' => 'SoftwareApplication',
            'name' => 'Arkatek CLI',
        ]);

    SchemaMarkup::factory()->global()->ofType('CustomJsonLd', [
        'json' => '{"@type":"Course","name":"Laravel Mastery"}',
    ])->create();

    $compiled = app(SchemaGraphCompiler::class)->compileToArray(url: 'https://arkatek.co.id/');
    $course = collect($compiled['@graph'])->firstWhere('@type', 'Course');

    expect($course['name'])->toBe('Laravel Mastery');
});

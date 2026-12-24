<?php

declare(strict_types=1);

use Arkatek\FilamentSchemaOrg\Presets\ArticlePreset;
use Arkatek\FilamentSchemaOrg\Presets\LocalBusinessPreset;
use Arkatek\FilamentSchemaOrg\Presets\OrganizationPreset;
use Arkatek\FilamentSchemaOrg\Presets\ProductPreset;
use Arkatek\FilamentSchemaOrg\Presets\ServicePreset;
use Arkatek\FilamentSchemaOrg\Registry\SchemaRegistry;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Livewire\Component as LivewireComponent;

/**
 * @param  array<int, Component>  $components
 * @return array<string, Field>
 */
function flattenPresetFields(array $components): array
{
    $fields = [];

    foreach ($components as $component) {
        if ($component instanceof Field) {
            $fields[$component->getName()] = $component;

            continue;
        }

        if (method_exists($component, 'getDefaultChildComponents')) {
            /** @var array<int, Component> $children */
            $children = $component->getDefaultChildComponents();
            $fields = array_merge($fields, flattenPresetFields($children));
        }
    }

    return $fields;
}

it('adds helper text to every field across all 9 built-in presets', function (): void {
    $registry = new SchemaRegistry;
    $livewire = new class extends LivewireComponent implements HasSchemas
    {
        use InteractsWithSchemas;
    };

    foreach ($registry->all() as $type => $presetClass) {
        $components = $presetClass::formSchema();

        expect($components)->not->toBeEmpty("Expected preset [{$type}] to expose form fields.");

        $schema = Schema::make($livewire)->components($components);
        $fields = flattenPresetFields($components);

        expect($fields)->not->toBeEmpty("Expected preset [{$type}] to expose nested form fields.");

        foreach ($fields as $name => $field) {
            $field->container($schema);
            $belowSchema = $field->getChildSchema($field::BELOW_CONTENT_SCHEMA_KEY);
            expect($belowSchema)->not->toBeNull("Expected field [{$name}] in preset [{$type}] to define helper text.")
                ->and($belowSchema?->getComponents())->not->toBeEmpty("Expected field [{$name}] in preset [{$type}] to have helper text content.");
        }
    }
});

it('uses comma-split TagsInput for multi-value fields', function (): void {
    $orgFields = flattenPresetFields(OrganizationPreset::formSchema());
    $articleFields = flattenPresetFields(ArticlePreset::formSchema());
    $productFields = flattenPresetFields(ProductPreset::formSchema());
    $serviceFields = flattenPresetFields(ServicePreset::formSchema());
    $businessFields = flattenPresetFields(LocalBusinessPreset::formSchema());

    foreach ([
        $orgFields['sameAs'],
        $articleFields['image'],
        $productFields['image'],
        $serviceFields['area_served'],
        $businessFields['image'],
        $businessFields['opening_hours'],
    ] as $component) {
        expect($component)->toBeInstanceOf(TagsInput::class);
    }

    expect($orgFields['name'])->toBeInstanceOf(TextInput::class);
});

it('hydrates both legacy single string and multi-value array payloads backward-compatibly', function (): void {
    $singleArticle = ArticlePreset::hydrate([
        'headline' => 'Single Image',
        'image' => 'https://example.com/one.jpg',
    ])->toArray();

    $multiArticle = ArticlePreset::hydrate([
        'headline' => 'Multiple Images',
        'image' => ['https://example.com/one.jpg', 'https://example.com/two.jpg'],
    ])->toArray();

    expect($singleArticle['image'])->toBe('https://example.com/one.jpg')
        ->and($multiArticle['image'])->toBe(['https://example.com/one.jpg', 'https://example.com/two.jpg']);

    $singleProduct = ProductPreset::hydrate([
        'name' => 'Single Photo',
        'image' => 'https://example.com/p1.jpg',
    ])->toArray();

    $multiProduct = ProductPreset::hydrate([
        'name' => 'Multi Photo',
        'image' => ['https://example.com/p1.jpg', 'https://example.com/p2.jpg'],
    ])->toArray();

    expect($singleProduct['image'])->toBe('https://example.com/p1.jpg')
        ->and($multiProduct['image'])->toBe(['https://example.com/p1.jpg', 'https://example.com/p2.jpg']);

    $singleService = ServicePreset::hydrate([
        'name' => 'Consulting',
        'area_served' => 'Indonesia',
    ])->toArray();

    $multiService = ServicePreset::hydrate([
        'name' => 'Consulting',
        'area_served' => ['Indonesia', 'Singapore'],
    ])->toArray();

    expect($singleService['areaServed'])->toBe('Indonesia')
        ->and($multiService['areaServed'])->toBe(['Indonesia', 'Singapore']);

    $singleBusiness = LocalBusinessPreset::hydrate([
        'name' => 'Cafe',
        'image' => 'https://example.com/b1.jpg',
        'opening_hours' => 'Mo-Fr 09:00-17:00',
    ])->toArray();

    expect($singleBusiness['image'])->toBe('https://example.com/b1.jpg')
        ->and($singleBusiness['openingHours'])->toBe(['Mo-Fr 09:00-17:00']);
});

<?php

declare(strict_types=1);

use Arkatek\FilamentSchemaOrg\Enums\SchemaHealthStatus;
use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Validation\ValidationResult;
use Filament\Support\Facades\FilamentAsset;
use Livewire\Component;
use Livewire\Livewire;

it('registers CSP-safe compiled stylesheet via FilamentAsset without inline style tags', function (): void {
    $styles = FilamentAsset::getStyles(['arkatek/filament-schema-org']);

    expect($styles)->not->toBeEmpty();

    $styleIds = array_map(static fn ($asset): string => $asset->getId(), $styles);
    expect($styleIds)->toContain('filament-schema-org-styles');

    $cssPath = __DIR__ . '/../../resources/dist/filament-schema-org.css';
    expect(file_exists($cssPath))->toBeTrue();

    $validatorHtml = view('filament-schema-org::components.validator-panel', [
        'result' => new ValidationResult(
            status: SchemaHealthStatus::Valid,
            errors: [],
            warnings: [],
        ),
    ])->render();

    $previewHtml = view('filament-schema-org::components.json-ld-preview', [
        'json' => '{}',
        'richResultsUrl' => 'https://search.google.com/test/rich-results',
    ])->render();

    expect($validatorHtml)
        ->toContain('fso-validator')
        ->not->toContain('<style>');

    expect($previewHtml)
        ->toContain('fso-preview')
        ->not->toContain('<style>');
});

it('provides Livewire testing helpers for rendered JSON-LD @graph assertions', function (): void {
    config()->set('app.key', 'base64:' . base64_encode(random_bytes(32)));

    SchemaMarkup::factory()->create([
        'scope' => SchemaScope::Global->value,
        'schema_type' => 'Organization',
        'payload' => [
            'name' => 'Arkatek Studio',
            'url' => 'https://arkatek.co.id',
            'logo' => 'https://arkatek.co.id/logo.png',
        ],
        'is_active' => true,
        'priority' => 0,
    ]);

    $component = new class extends Component
    {
        public function render(): string
        {
            return '<div><x-filament-schema-org::head /></div>';
        }
    };

    Livewire::test($component)
        ->assertSchemaScriptRendered()
        ->assertHasSchemaType('Organization')
        ->assertSchemaProperty('Organization', 'name', 'Arkatek Studio')
        ->assertSchemaProperty('Organization', 'url', 'https://arkatek.co.id')
        ->assertSchemaGraphValid();
});

<?php

declare(strict_types=1);

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\FilamentSchemaOrgPlugin;
use Arkatek\FilamentSchemaOrg\Presets\ArticlePreset;
use Arkatek\FilamentSchemaOrg\Presets\LocalBusinessPreset;
use Arkatek\FilamentSchemaOrg\Presets\OrganizationPreset;
use Arkatek\FilamentSchemaOrg\Presets\ProductPreset;
use Arkatek\FilamentSchemaOrg\Presets\ServicePreset;
use Arkatek\FilamentSchemaOrg\Presets\WebSitePreset;
use Arkatek\FilamentSchemaOrg\Registry\SchemaRegistry;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Facades\Storage;

it('builds rich HTML options for the guided preset picker with escaped content', function (): void {
    $registry = new SchemaRegistry;
    $options = $registry->richOptions(SchemaScope::Global);

    expect($options)->toHaveKeys(['Organization', 'WebSite', 'LocalBusiness', 'CustomJsonLd'])
        ->and($options['Organization'])
        ->toContain('fso-preset-option')
        ->toContain('Organization')
        ->toContain('Best for:')
        ->and($options)->not->toHaveKey('Article');
});

it('groups multi-field presets with a collapsed Advanced section', function (): void {
    foreach ([
        OrganizationPreset::class,
        WebSitePreset::class,
        ArticlePreset::class,
        ProductPreset::class,
        ServicePreset::class,
        LocalBusinessPreset::class,
    ] as $presetClass) {
        $components = $presetClass::formSchema();
        $sections = array_filter($components, static fn ($c): bool => $c instanceof Section);

        expect($sections)->not->toBeEmpty("Expected [{$presetClass}] to include a collapsed Advanced section.");

        foreach ($sections as $section) {
            expect($section->isCollapsed())->toBeTrue();
        }
    }
});

it('switches image inputs to FileUpload when enabled and resolves storage URLs on hydration', function (): void {
    Storage::fake('public');

    $plugin = FilamentSchemaOrgPlugin::make()->useFileUpload(true, 'public', 'seo-images');
    expect($plugin->shouldUseFileUpload())->toBeTrue()
        ->and($plugin->getMediaDisk())->toBe('public')
        ->and($plugin->getMediaDirectory())->toBe('seo-images');

    config()->set('schema-org.media.use_file_upload', true);
    config()->set('schema-org.media.disk', 'public');
    config()->set('schema-org.media.directory', 'seo-images');

    $articleFields = ArticlePreset::formSchema();
    $foundFileUpload = false;

    foreach ($articleFields as $component) {
        if (method_exists($component, 'getDefaultChildComponents')) {
            foreach ($component->getDefaultChildComponents() as $child) {
                if ($child instanceof FileUpload && $child->getName() === 'image') {
                    $foundFileUpload = true;
                }
            }
        }
    }

    expect($foundFileUpload)->toBeTrue();

    $orgData = OrganizationPreset::hydrate([
        'name' => 'Arkatek',
        'logo' => 'seo-images/logo.png',
    ])->toArray();

    expect($orgData['logo'])->toBe(Storage::disk('public')->url('seo-images/logo.png'));

    config()->set('schema-org.media.use_file_upload', false);
});

# Changelog

All notable changes to `filament-schema-org` will be documented in this file.

## v1.1.0 - DX, Quality & Human-Friendly Forms - 2026-12-24

- Added official Artisan CLI commands: `schema-org:install` (with `--seed` & `--force`), `make:schema-preset`, and `schema-org:cache-clear` (removed skeleton stub command)
- Added Livewire testing helpers via `TestsFilamentSchemaOrg` (`assertSchemaScriptRendered`, `assertHasSchemaType`, `assertSchemaProperty`, `assertSchemaGraphValid`)
- Migrated builder `.fso-*` styles to a CSP-safe compiled stylesheet (`resources/dist/filament-schema-org.css`) registered through `FilamentAsset::register()`, removing inline `<style>` tags
- Added plain-language `helperText`, realistic `placeholder`, and comma-split `TagsInput` multi-value support (`sameAs`, `image`, `area_served`, `opening_hours`) across all 9 built-in presets with 100% EN & ID translation parity and backward-compatible hydration
- Upgraded static analysis to PHPStan Level 8 (0 errors, empty baseline) and added a `>= 90%` Pest coverage gate job to GitHub Actions CI

**Full Changelog**: https://github.com/arkatekid/filament-schema-org/compare/v1.0.2...v1.1.0

## v1.2.0 - Guided Forms & Smart Resource UX - 2026-12-24

- Added Guided Preset Picker (`SchemaRegistry::richOptions()`) with plain-language descriptions and "Best for" badges in `SchemaOrgBuilder` and `SchemaMarkupResource`
- Grouped multi-field presets (`Organization`, `WebSite`, `Article`, `Product`, `Service`, `LocalBusiness`) into 2-column grids with collapsed `Advanced Options` sections and recursive live-on-blur reactivity
- Added opt-in `FileUpload` media support via `FilamentSchemaOrgPlugin::useFileUpload()` and `config('schema-org.media.*')` with automatic storage URL hydration
- Upgraded `SchemaMarkupResource` table with smart Target/Model link column, tab count badges, Scope/Type/Active filters, inline `ToggleColumn`, `Duplicate` action, and `Preview JSON-LD` SlideOver
- Added mobile-friendly diagnostic modal on `SchemaHealthColumn`, Heroicons + health percentage + clickable resource links on `SchemaAuditWidget`, and One-Click Site Identity Setup Wizard (`Organization` + `WebSite`)

**Full Changelog**: https://github.com/arkatekid/filament-schema-org/compare/v1.1.0...v1.2.0

## v1.3.0 - Visual JSON-LD Studio & SERP Simulator - 2026-12-24

- Added Full-Page Merged `@graph` Live Preview (`SchemaGraphCompiler::compileWithLiveOverrides()`) inside `SchemaOrgBuilder`
- Added Visual `@id` & Node Graph Relationship Inspector (`GraphInspector`) highlighting outgoing/incoming links and unresolved `@id` references
- Upgraded `json-ld-preview` into a 4-tab Visual Studio (`Entity JSON-LD`, `Full Page @graph`, `Google SERP Preview`, and `@id Inspector`) with Light & Dark mode support
- Added Schema Completeness Progress Bar (`ValidationResult::$completeness`) and Click-to-Focus Error/Warning jump links in `validator-panel`
- Added `Fill from Model` and `Load Template` actions (`ModelSchemaExtractor`) with confirmation inside `SchemaOrgBuilder`
- Added SSRF-safe `Import JSON-LD` action (`JsonLdImporter`) supporting raw JSON, HTML `<script type="application/ld+json">`, `@graph`, and public URL fetching in `SchemaOrgBuilder` and `ListSchemaMarkups`

**Full Changelog**: https://github.com/arkatekid/filament-schema-org/compare/v1.2.0...v1.3.0

## v1.3.0 - 2026-12-24

- Added Full-Page Merged `@graph` Live Preview (`SchemaGraphCompiler::compileWithLiveOverrides()`) inside `SchemaOrgBuilder`
- Added Visual `@id` & Node Graph Relationship Inspector (`GraphInspector`) highlighting outgoing/incoming links and unresolved `@id` references
- Upgraded `json-ld-preview` into a 4-tab Visual Studio (`Entity JSON-LD`, `Full Page @graph`, `Google SERP Preview`, and `@id Inspector`) with Light & Dark mode support
- Added Schema Completeness Progress Bar (`ValidationResult::$completeness`) and Click-to-Focus Error/Warning jump links in `validator-panel`
- Added `Fill from Model` and `Load Template` actions (`ModelSchemaExtractor`) with confirmation inside `SchemaOrgBuilder`
- Added SSRF-safe `Import JSON-LD` action (`JsonLdImporter`) supporting raw JSON, HTML `<script type="application/ld+json">`, `@graph`, and public URL fetching in `SchemaOrgBuilder` and `ListSchemaMarkups`

## v1.2.0 - 2026-12-24

- Added Guided Preset Picker (`SchemaRegistry::richOptions()`) with plain-language descriptions and "Best for" badges in `SchemaOrgBuilder` and `SchemaMarkupResource`
- Grouped multi-field presets (`Organization`, `WebSite`, `Article`, `Product`, `Service`, `LocalBusiness`) into 2-column grids with collapsed `Advanced Options` sections and recursive live-on-blur reactivity
- Added opt-in `FileUpload` media support via `FilamentSchemaOrgPlugin::useFileUpload()` and `config('schema-org.media.*')` with automatic storage URL hydration
- Upgraded `SchemaMarkupResource` table with smart Target/Model link column, tab count badges, Scope/Type/Active filters, inline `ToggleColumn`, `Duplicate` action, and `Preview JSON-LD` SlideOver
- Added mobile-friendly diagnostic modal on `SchemaHealthColumn`, Heroicons + health percentage + clickable resource links on `SchemaAuditWidget`, and One-Click Site Identity Setup Wizard (`Organization` + `WebSite`)

## v1.1.0 - 2026-12-24

- Added official Artisan CLI commands: `schema-org:install` (with `--seed` & `--force`), `make:schema-preset`, and `schema-org:cache-clear` (removed skeleton stub command)
- Added Livewire testing helpers via `TestsFilamentSchemaOrg` (`assertSchemaScriptRendered`, `assertHasSchemaType`, `assertSchemaProperty`, `assertSchemaGraphValid`)
- Migrated builder `.fso-*` styles to a CSP-safe compiled stylesheet (`resources/dist/filament-schema-org.css`) registered through `FilamentAsset::register()`, removing inline `<style>` tags
- Added plain-language `helperText`, realistic `placeholder`, and comma-split `TagsInput` multi-value support (`sameAs`, `image`, `area_served`, `opening_hours`) across all 9 built-in presets with 100% EN & ID translation parity and backward-compatible hydration
- Upgraded static analysis to PHPStan Level 8 (0 errors, empty baseline) and added a `>= 90%` Pest coverage gate job to GitHub Actions CI

## v1.0.2 - 2026-12-23

- Added self-contained Light/Dark mode `.fso-*` styling to `validator-panel` and `json-ld-preview` Blade views so `SchemaOrgBuilder` renders cleanly out of the box without requiring a custom Vite theme
- Added Dark/Light mode UI screenshots (`art/screenshots/`) and banner showcase to `README.md`

## v1.0.1 - 2026-12-23

- Added support for `spatie/schema-org` `^3.23`, `^4.0`, and `^5.0` (verified on `v5.0.3`)
- Added Arkatek banner & 16:9 cover artwork for Filament Plugin Directory and GitHub
- Updated CI workflow to ignore upstream unpatched `openspout/openspout` advisory
- Added "Migrating from standalone `spatie/schema-org`" guide to `README.md`

## v1.0.0 - 2026-12-23

- Added polymorphic `schema_markups` migration stub with composite indexes `(model_type, model_id)`, `(scope, is_active)`, and `route_pattern`
- Added `SchemaScope` and `SchemaHealthStatus` backed enums, `SchemaMarkup` model, and `SchemaMarkupFactory`
- Added `HasSchemaOrg` contract and `InteractsWithSchemaOrg` trait with cache invalidation and relationship cleanup
- Added `SchemaGraphCompiler` powered by `Spatie\SchemaOrg\Graph` with `@id` entity linking, DB override merging, auto `BreadcrumbList`, XSS-safe `JSON_HEX_TAG` script output, CSP `nonce`, and driver-agnostic versioned caching
- Added `SchemaMarkupObserver` for automatic cache invalidation on create/update/delete/restore
- Added extensible `SchemaRegistry`, `AbstractSchemaPreset`, and 9 built-in presets (`Organization`, `WebSite`, `Article`/`BlogPosting`/`NewsArticle`, `BreadcrumbList`, `FAQPage`, `Product`, `Service`, `LocalBusiness`, `CustomJsonLd`)
- Added `RichResultsValidator`, `ValidationIssue`, and `ValidationResult` for real-time Google Rich Results checks
- Added `SchemaOrgBuilder` Filament v5 form component with live `@graph` preview, validator panel, Copy JSON-LD button, and Google Rich Results Test link
- Added `SchemaMarkupResource` (Site Identity Global, Static Pages, All Markups tabs), `SchemaHealthColumn`, and `SchemaAuditWidget` with Laravel Policy support
- Added `<x-filament-schema-org::head>` Blade component and `@filamentSchemaOrg` directive
- Added complete English (`en`) and Indonesian (`id`) translations with 100% key parity and native Dark Mode support
- Fixed `config/schema-org.php` auto-merge/publish tag registration and PHPStan Level 6 compliance

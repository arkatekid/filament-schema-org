# Changelog

All notable changes to `filament-schema-org` will be documented in this file.

## v1.0.0 - 2026-12-23

### Changelog

All notable changes to `filament-schema-org` will be documented in this file.

#### 1.0.0 - 2026-12-23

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

## 1.0.0 - 2026-12-23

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

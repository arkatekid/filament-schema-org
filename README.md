# Filament Schema.org

![Filament Schema.org Banner](art/filament-schema-org-banner.png)

**Visual JSON-LD & Structured Data Studio for Filament v5, powered by `spatie/schema-org`.**

[![Latest Version on Packagist](https://img.shields.io/packagist/v/arkatek/filament-schema-org.svg?style=flat-square)](https://packagist.org/packages/arkatek/filament-schema-org)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/arkatekid/filament-schema-org/tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/arkatekid/filament-schema-org/actions?query=workflow%3Atests+branch%3Amain)
[![PHPStan](https://img.shields.io/github/actions/workflow/status/arkatekid/filament-schema-org/phpstan.yml?branch=main&label=phpstan&style=flat-square)](https://github.com/arkatekid/filament-schema-org/actions?query=workflow%3Aphpstan+branch%3Amain)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/arkatekid/filament-schema-org/fix-code-style.yml?branch=main&label=code%20style&style=flat-square)](https://github.com/arkatekid/filament-schema-org/actions?query=workflow%3Afix-code-style+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/arkatek/filament-schema-org.svg?style=flat-square)](https://packagist.org/packages/arkatek/filament-schema-org)

`arkatek/filament-schema-org` brings a complete, zero-lock-in Schema.org JSON-LD workflow to Laravel & Filament v5 — combining **code-driven auto-mapping** (`HasSchemaOrg`) with a **visual Filament builder**, **real-time Google Rich Results validation**, **live `@graph` preview**, and **driver-agnostic cached rendering**.

## Screenshots

Automatically adapts to your GitHub Light/Dark theme — every UI component ships with native Filament v5 Dark Mode support.

### Visual Schema Builder, Live Validator & `@graph` Preview

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="art/screenshots/schema-builder-dark.png">
  <source media="(prefers-color-scheme: light)" srcset="art/screenshots/schema-builder-light.png">
  <img alt="SchemaOrgBuilder with Live Rich Results Validator and JSON-LD @graph Preview" src="art/screenshots/schema-builder-light.png">
</picture>

### Centralized Schema Markups Resource (Global, Static Pages & All)

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="art/screenshots/schema-markups-dark.png">
  <source media="(prefers-color-scheme: light)" srcset="art/screenshots/schema-markups-light.png">
  <img alt="SchemaMarkupResource with Site Identity, Static Pages, and All Markups tabs" src="art/screenshots/schema-markups-light.png">
</picture>

### Dashboard Schema Audit Widget

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="art/screenshots/dashboard-widget-dark.png">
  <source media="(prefers-color-scheme: light)" srcset="art/screenshots/dashboard-widget-light.png">
  <img alt="SchemaAuditWidget displaying Active, Valid, Warnings, and Errors metrics" src="art/screenshots/dashboard-widget-light.png">
</picture>

## Features

- **Dual-Mode Experience**: Auto-generate defaults from Eloquent models via `HasSchemaOrg` and override/extend them visually inside Filament.
- **Single Connected `@graph`**: Merges Global (`Organization`, `WebSite`), Static Route, Model default, DB override, and auto `BreadcrumbList` entities into one `Spatie\SchemaOrg\Graph` with consistent `@id` links.
- **9 Built-In Presets + Extensible Registry**: Ships with `Organization`, `WebSite`, `Article`/`BlogPosting`/`NewsArticle`, `BreadcrumbList`, `FAQPage`, `Product`, `Service`, `LocalBusiness`, and `CustomJsonLd`. Extend `AbstractSchemaPreset` to register your own.
- **Real-Time `RichResultsValidator`**: Classifies entries as `Valid`, `Warning` (missing recommended fields), `Error` (missing required fields / invalid JSON), or `Missing`.
- **1-Line Filament v5 UI**: Drop in `SchemaOrgBuilder::make()`, `SchemaHealthColumn::make()`, `SchemaMarkupResource`, and `SchemaAuditWidget`.
- **1-Line Frontend Rendering**: `<x-filament-schema-org::head :model="$article" />` or `@filamentSchemaOrg($article)` with XSS-safe `JSON_HEX_TAG` encoding and optional CSP `nonce`.
- **Automatic Cache Invalidation**: Driver-agnostic versioned caching automatically invalidated via `SchemaMarkupObserver` and model lifecycle hooks.
- **Native Dark Mode & i18n**: Ships with complete English (`en`) and Indonesian (`id`) translations.

## Installation

Install the package via Composer:

```bash
composer require arkatek/filament-schema-org
```

Publish and run the migrations:

```bash
php artisan vendor:publish --tag="filament-schema-org-migrations"
php artisan migrate
```

Publish the configuration file:

```bash
php artisan vendor:publish --tag="filament-schema-org-config"
```

Optionally publish the views or translations:

```bash
php artisan vendor:publish --tag="filament-schema-org-views"
php artisan vendor:publish --tag="filament-schema-org-translations"
```

If you are using a custom Filament theme, include the package's Blade views in your theme CSS:

```css
@source '../../../../vendor/arkatek/filament-schema-org/resources/**/*.blade.php';
```

### Quick Install with Artisan CLI

You can run the interactive installer to publish config, migrations, and optionally seed starter Global `Organization` & `WebSite` markups:

```bash
php artisan schema-org:install --seed
php artisan migrate
php artisan filament:assets
```

Other built-in Artisan commands:

```bash
# Scaffold a custom Schema.org preset class in app/SchemaOrg/Presets/
php artisan make:schema-preset Course --type=Course

# Flush the compiled JSON-LD @graph cache
php artisan schema-org:cache-clear
```

`filament:assets` publishes the package's CSP-safe compiled stylesheet (`filament-schema-org-styles`) so `SchemaOrgBuilder` renders cleanly in Light and Dark mode without inline `<style>` tags or a custom Vite theme.

### Configuration (`config/schema-org.php`)

```php
return [
    'table_name' => 'schema_markups',

    'auto_breadcrumbs' => true,

    'cache' => [
        'enabled' => true,
        'store' => null,
        'ttl' => 3600,
        'prefix' => 'filament_schema_org',
    ],
];
```

### Register the Plugin

Register `FilamentSchemaOrgPlugin` inside your Filament `PanelProvider`:

```php
use Arkatek\FilamentSchemaOrg\FilamentSchemaOrgPlugin;
use Filament\Panel;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->plugins([
            FilamentSchemaOrgPlugin::make()
                ->navigationGroup('SEO')
                ->navigationSort(10)
                ->registerResource(true)
                ->registerWidget(true)
                ->schemas([
                    // CustomPreset::class,
                ]),
        ]);
}
```

## Usage

### 1. Code-Driven Model Mapping

Implement `HasSchemaOrg` and use the `InteractsWithSchemaOrg` trait on any Eloquent model:

```php
use Arkatek\FilamentSchemaOrg\Concerns\InteractsWithSchemaOrg;
use Arkatek\FilamentSchemaOrg\Contracts\HasSchemaOrg;
use Illuminate\Database\Eloquent\Model;
use Spatie\SchemaOrg\Schema;

class Article extends Model implements HasSchemaOrg
{
    use InteractsWithSchemaOrg;

    public function defaultSchemaOrg(): array
    {
        return [
            Schema::article()
                ->headline($this->title)
                ->description($this->excerpt)
                ->author(Schema::person()->name($this->author_name))
                ->datePublished($this->published_at)
                ->dateModified($this->updated_at),
        ];
    }
}
```

### 2. Visual Builder in Filament Resource Forms

Drop `SchemaOrgBuilder::make()` into any Filament v5 Resource form:

```php
use Arkatek\FilamentSchemaOrg\Forms\Components\SchemaOrgBuilder;

SchemaOrgBuilder::make()
    ->columnSpanFull();
```

### 3. Health Column in Filament Tables

Display a color-coded status badge (`Valid`, `N Warnings`, `N Errors`, or `Missing`) with full diagnostic tooltips:

```php
use Arkatek\FilamentSchemaOrg\Tables\Columns\SchemaHealthColumn;

SchemaHealthColumn::make();
```

### 4. Centralized Global & Static Route Management

`SchemaMarkupResource` is automatically registered under the `SEO` navigation group with tabs for **Site Identity (Global)**, **Static Pages**, and **All Markups**. `SchemaAuditWidget` summarizes active, valid, warning, and error counts on the dashboard.

Authorization follows standard Laravel policies automatically:

```php
use App\Policies\SchemaMarkupPolicy;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Illuminate\Support\Facades\Gate;

Gate::policy(SchemaMarkup::class, SchemaMarkupPolicy::class);
```

### 5. Frontend Blade Rendering

Render the compiled, XSS-safe `<script type="application/ld+json">` tag inside your `<head>`:

```blade
{{-- Blade Component --}}
<x-filament-schema-org::head :model="$article ?? null" />

{{-- With optional CSP nonce & custom breadcrumbs --}}
<x-filament-schema-org::head
    :model="$article"
    :breadcrumbs="[['name' => 'Home', 'url' => url('/')], ['name' => $article->title]]"
    nonce="{{ $cspNonce }}"
/>

{{-- Or Blade Directive --}}
@filamentSchemaOrg($article ?? null)
```

### 6. Custom Schema Presets

Extend `AbstractSchemaPreset` and register your class via `->schemas([...])` on `FilamentSchemaOrgPlugin`:

```php
use Arkatek\FilamentSchemaOrg\Presets\AbstractSchemaPreset;
use Filament\Forms\Components\TextInput;
use Spatie\SchemaOrg\Schema;
use Spatie\SchemaOrg\Type;

class CoursePreset extends AbstractSchemaPreset
{
    public static function type(): string
    {
        return 'Course';
    }

    public static function label(): string
    {
        return 'Course';
    }

    public static function description(): string
    {
        return 'Online or offline course structured data.';
    }

    public static function requiredFields(): array
    {
        return ['name'];
    }

    public static function formSchema(): array
    {
        return [
            TextInput::make('name')->required(),
        ];
    }

    public static function hydrate(array $payload): Type
    {
        return Schema::course()->name((string) ($payload['name'] ?? ''));
    }
}
```

### 7. Programmatic API (Facade)

```php
use Arkatek\FilamentSchemaOrg\Facades\FilamentSchemaOrg;

$graph = FilamentSchemaOrg::compile($article);
$array = FilamentSchemaOrg::compileToArray($article);
$script = FilamentSchemaOrg::compileToScript($article, nonce: 'abc123');
$validation = FilamentSchemaOrg::validateModel($article);
FilamentSchemaOrg::clearCache($article);
```

## Migrating from standalone `spatie/schema-org`

If your project already has `spatie/schema-org` installed, **keep it installed** — do not remove it. `arkatek/filament-schema-org` supports `spatie/schema-org` `^3.23`, `^4.0`, and `^5.0` side by side with zero lock-in:

1. **Install the plugin alongside your existing dependency:**
   ```bash
   composer require arkatek/filament-schema-org
   ```
2. **Move your existing `Schema::*()` builders into your model's `defaultSchemaOrg(): array` method** (implement `HasSchemaOrg` and use `InteractsWithSchemaOrg`) so they automatically join the unified `@graph` and can be overridden from Filament.
3. **Replace manual `{!! $schema->toScript() !!}` tags in Blade** with `<x-filament-schema-org::head :model="$model ?? null" />` (or `@filamentSchemaOrg($model ?? null)`) to avoid duplicate `<script type="application/ld+json">` output.

## Built-In Presets

| Preset | Type | Default Scopes | Required Fields |
| :--- | :--- | :--- | :--- |
| `OrganizationPreset` | `Organization` | Global, Route, Model | `name`, `url` |
| `WebSitePreset` | `WebSite` | Global, Route | `name`, `url` |
| `ArticlePreset` | `Article` (`BlogPosting`, `NewsArticle`) | Model, Route | `headline`, `author_name`, `date_published` |
| `BreadcrumbListPreset` | `BreadcrumbList` | Route, Model | `items` |
| `FAQPagePreset` | `FAQPage` | Model, Route | `questions` |
| `ProductPreset` | `Product` | Model, Route | `name`, `price`, `currency` |
| `ServicePreset` | `Service` | Model, Route | `name` |
| `LocalBusinessPreset` | `LocalBusiness` | Global, Route, Model | `name`, `street_address`, `address_locality` |
| `CustomJsonLdPreset` | `CustomJsonLd` | Global, Route, Model | `json` |

## Testing & Quality

### Livewire Testing Helpers

The package automatically registers assertion helpers on `Livewire\Features\SupportTesting\Testable`:

```php
Livewire::test(ArticlePage::class)
    ->assertSchemaScriptRendered()
    ->assertHasSchemaType('Article')
    ->assertSchemaProperty('Article', 'headline', 'My Article')
    ->assertSchemaGraphValid();
```

### Package Checks

```bash
composer test
composer analyse
composer test:lint
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](.github/CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](.github/SECURITY.md) on how to report security vulnerabilities.

## Credits

- [Raka Haikal](https://github.com/arkatekid)
- [PT Arka Inovasi Teknologi (Arkatek)](https://arkatek.co.id)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

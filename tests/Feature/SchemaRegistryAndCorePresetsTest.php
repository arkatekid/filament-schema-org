<?php

declare(strict_types=1);

use Arkatek\FilamentSchemaOrg\Compiler\SchemaGraphCompiler;
use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\FilamentSchemaOrgPlugin;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Presets\AbstractSchemaPreset;
use Arkatek\FilamentSchemaOrg\Presets\ArticlePreset;
use Arkatek\FilamentSchemaOrg\Presets\BreadcrumbListPreset;
use Arkatek\FilamentSchemaOrg\Presets\OrganizationPreset;
use Arkatek\FilamentSchemaOrg\Presets\WebSitePreset;
use Arkatek\FilamentSchemaOrg\Registry\SchemaRegistry;
use Filament\Forms\Components\TextInput;
use Filament\Panel;
use Filament\Schemas\Components\Component;
use Spatie\SchemaOrg\Article;
use Spatie\SchemaOrg\BlogPosting;
use Spatie\SchemaOrg\BreadcrumbList;
use Spatie\SchemaOrg\NewsArticle;
use Spatie\SchemaOrg\Organization;
use Spatie\SchemaOrg\Schema;
use Spatie\SchemaOrg\Type;
use Spatie\SchemaOrg\WebSite;

class CustomEventPreset extends AbstractSchemaPreset
{
    public static function type(): string
    {
        return 'Event';
    }

    public static function label(): string
    {
        return 'Event';
    }

    public static function description(): string
    {
        return 'Custom event preset.';
    }

    public static function formSchema(): array
    {
        return [
            TextInput::make('name')->required(),
        ];
    }

    public static function hydrate(array $payload): Type
    {
        return Schema::event()->name((string) ($payload['name'] ?? ''));
    }
}

it('registers the 4 core presets by default and filters by scope', function (): void {
    $registry = app(SchemaRegistry::class);

    expect($registry->all())->toHaveKeys([
        'Organization',
        'WebSite',
        'Article',
        'BreadcrumbList',
    ]);

    expect($registry->options(SchemaScope::Global))
        ->toHaveKeys(['Organization', 'WebSite'])
        ->not->toHaveKey('Article')
        ->not->toHaveKey('BreadcrumbList');

    expect($registry->options(SchemaScope::Model))
        ->toHaveKeys(['Organization', 'Article', 'BreadcrumbList'])
        ->not->toHaveKey('WebSite');
});

it('supports registering custom presets via SchemaRegistry and plugin schemas()', function (): void {
    $registry = new SchemaRegistry;
    $registry->register(CustomEventPreset::class);

    expect($registry->has('Event'))->toBeTrue()
        ->and($registry->get('Event'))->toBe(CustomEventPreset::class)
        ->and($registry->formSchemaFor('Event')[0])->toBeInstanceOf(Component::class);

    $plugin = FilamentSchemaOrgPlugin::make()->schemas([CustomEventPreset::class]);
    expect($plugin->getSchemas())->toBe([CustomEventPreset::class]);

    $plugin->boot(Panel::make()->id('test'));
    expect(app(SchemaRegistry::class)->has('Event'))->toBeTrue();
});

it('throws when registering a class that does not extend AbstractSchemaPreset', function (): void {
    $registry = new SchemaRegistry;
    $registry->register(stdClass::class);
})->throws(InvalidArgumentException::class);

it('hydrates OrganizationPreset with contact point and sameAs', function (): void {
    expect(OrganizationPreset::formSchema())->not->toBeEmpty();

    $schema = OrganizationPreset::hydrate([
        'name' => 'PT Arka Inovasi Teknologi',
        'url' => 'https://arkatek.co.id',
        'logo' => 'https://arkatek.co.id/logo.png',
        'sameAs' => ['https://github.com/arkatekid'],
        'contact_telephone' => '+62-812-0000-0000',
        'contact_type' => 'sales',
        'contact_email' => 'hello@arkatek.co.id',
    ]);

    expect($schema)->toBeInstanceOf(Organization::class);

    $data = $schema->toArray();
    expect($data['name'])->toBe('PT Arka Inovasi Teknologi')
        ->and($data['sameAs'])->toBe(['https://github.com/arkatekid'])
        ->and($data['contactPoint']['@type'])->toBe('ContactPoint')
        ->and($data['contactPoint']['telephone'])->toBe('+62-812-0000-0000')
        ->and($data['contactPoint']['email'])->toBe('hello@arkatek.co.id');
});

it('hydrates WebSitePreset with SearchAction', function (): void {
    expect(WebSitePreset::formSchema())->not->toBeEmpty();

    $schema = WebSitePreset::hydrate([
        'name' => 'Arkatek',
        'url' => 'https://arkatek.co.id',
        'alternate_name' => 'Arkatek ID',
        'search_url_template' => 'https://arkatek.co.id/search?q={search_term_string}',
    ]);

    expect($schema)->toBeInstanceOf(WebSite::class);

    $data = $schema->toArray();
    expect($data['alternateName'])->toBe('Arkatek ID')
        ->and($data['potentialAction']['@type'])->toBe('SearchAction')
        ->and($data['potentialAction']['target'])->toBe('https://arkatek.co.id/search?q={search_term_string}');
});

it('hydrates ArticlePreset as Article, BlogPosting, or NewsArticle', function (): void {
    expect(ArticlePreset::formSchema())->not->toBeEmpty();

    $article = ArticlePreset::hydrate([
        'article_type' => 'Article',
        'headline' => 'Panduan Filament v5',
        'author_name' => 'Raka Haikal',
        'date_published' => '2026-12-23T10:00:00+07:00',
    ]);

    $blog = ArticlePreset::hydrate([
        'article_type' => 'BlogPosting',
        'headline' => 'Catatan Engineering',
        'author_name' => 'Raka Haikal',
    ]);

    $news = ArticlePreset::hydrate([
        'article_type' => 'NewsArticle',
        'headline' => 'Rilis v1.0',
        'author_name' => 'Raka Haikal',
    ]);

    expect($article)->toBeInstanceOf(Article::class)
        ->and($article->toArray()['author']['name'])->toBe('Raka Haikal')
        ->and($article->toArray()['datePublished'])->toBe('2026-12-23T10:00:00+07:00')
        ->and($blog)->toBeInstanceOf(BlogPosting::class)
        ->and($news)->toBeInstanceOf(NewsArticle::class);
});

it('hydrates BreadcrumbListPreset and compiles preset payloads through SchemaGraphCompiler', function (): void {
    expect(BreadcrumbListPreset::formSchema())->not->toBeEmpty();

    $breadcrumb = BreadcrumbListPreset::hydrate([
        'items' => [
            ['name' => 'Home', 'url' => 'https://arkatek.co.id/'],
            ['name' => 'Artikel', 'url' => 'https://arkatek.co.id/artikel'],
            ['name' => 'Panduan'],
        ],
    ]);

    expect($breadcrumb)->toBeInstanceOf(BreadcrumbList::class)
        ->and($breadcrumb->toArray()['itemListElement'])->toHaveCount(3)
        ->and($breadcrumb->toArray()['itemListElement'][2]['name'])->toBe('Panduan');

    SchemaMarkup::factory()->global()->ofType('Organization', [
        'name' => 'Arkatek',
        'url' => 'https://arkatek.co.id',
        'contact_telephone' => '+62-812-0000-0000',
    ])->create();

    $compiled = app(SchemaGraphCompiler::class)->compileToArray(url: 'https://arkatek.co.id/');
    $org = collect($compiled['@graph'])->firstWhere('@type', 'Organization');

    expect($org['contactPoint']['@type'])->toBe('ContactPoint')
        ->and($org['contactPoint']['telephone'])->toBe('+62-812-0000-0000');
});

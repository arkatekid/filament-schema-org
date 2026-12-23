<?php

declare(strict_types=1);

use Arkatek\FilamentSchemaOrg\Contracts\HasSchemaOrg;
use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Tests\Fixtures\InvalidSchemaArticle;
use Arkatek\FilamentSchemaOrg\Tests\Fixtures\TestArticle;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Spatie\SchemaOrg\Article;

beforeEach(function (): void {
    if (! Schema::hasTable('test_articles')) {
        Schema::create('test_articles', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->timestamps();
        });
    }
});

it('implements HasSchemaOrg and resolves BaseType entities', function (): void {
    $article = TestArticle::query()->create(['title' => 'Structured Data Laravel']);

    $resolved = $article->resolveDefaultSchemaOrg();

    expect($article)->toBeInstanceOf(HasSchemaOrg::class)
        ->and($resolved)->toHaveCount(1)
        ->and($resolved[0])->toBeInstanceOf(Article::class)
        ->and($resolved[0]->toArray()['headline'])->toBe('Structured Data Laravel');
});

it('throws an exception when defaultSchemaOrg returns non-BaseType items', function (): void {
    $invalid = InvalidSchemaArticle::query()->create(['title' => 'Invalid']);

    $invalid->resolveDefaultSchemaOrg();
})->throws(InvalidArgumentException::class);

it('manages model schemaMarkups relation with ordering and active filtering', function (): void {
    $article = TestArticle::query()->create(['title' => 'Artikel FAQ']);

    $second = $article->schemaMarkups()->create([
        'schema_type' => 'FAQPage',
        'payload' => ['mainEntity' => []],
        'priority' => 20,
    ]);

    $first = $article->schemaMarkups()->create([
        'schema_type' => 'Article',
        'payload' => ['headline' => 'Artikel FAQ'],
        'priority' => 10,
    ]);

    $article->schemaMarkups()->create([
        'schema_type' => 'Service',
        'payload' => ['name' => 'Inactive Service'],
        'is_active' => false,
        'priority' => 5,
    ]);

    expect($first->scope)->toBe(SchemaScope::Model)
        ->and($first->model_type)->toBe($article->getMorphClass())
        ->and($first->model_id)->toBe($article->getKey())
        ->and($article->schemaMarkups()->count())->toBe(3)
        ->and($article->activeSchemaMarkups()->pluck('id')->all())->toBe([$first->id, $second->id]);
});

it('clears cache on save and removes related markups on delete', function (): void {
    $article = TestArticle::query()->create(['title' => 'Artikel Cache']);
    $markup = $article->schemaMarkups()->create([
        'schema_type' => 'FAQPage',
        'payload' => ['mainEntity' => []],
    ]);

    $cacheKey = $article->getSchemaOrgCacheKey();

    Cache::put($cacheKey, '{"@graph":[]}', 600);
    expect(Cache::has($cacheKey))->toBeTrue();

    $article->update(['title' => 'Artikel Cache Updated']);
    expect(Cache::has($cacheKey))->toBeFalse();

    Cache::put($cacheKey, '{"@graph":[]}', 600);
    $article->delete();

    expect(Cache::has($cacheKey))->toBeFalse()
        ->and(SchemaMarkup::query()->find($markup->id))->toBeNull();
});

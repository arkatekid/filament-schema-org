<?php

declare(strict_types=1);

use Arkatek\FilamentSchemaOrg\Enums\SchemaHealthStatus;
use Arkatek\FilamentSchemaOrg\Facades\FilamentSchemaOrg;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Tests\Fixtures\TestArticle;
use Arkatek\FilamentSchemaOrg\Validation\RichResultsValidator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

beforeEach(function (): void {
    if (! Schema::hasTable('test_articles')) {
        Schema::create('test_articles', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->timestamps();
        });
    }
});

it('classifies complete Organization payload as Valid', function (): void {
    $result = FilamentSchemaOrg::validatePayload('Organization', [
        'name' => 'PT Arka Inovasi Teknologi',
        'url' => 'https://arkatek.co.id',
        'logo' => 'https://arkatek.co.id/logo.png',
        'sameAs' => ['https://github.com/arkatekid'],
        'contact_telephone' => '+62-812-0000-0000',
    ]);

    expect($result->status)->toBe(SchemaHealthStatus::Valid)
        ->and($result->isValid())->toBeTrue()
        ->and($result->errorCount())->toBe(0)
        ->and($result->warningCount())->toBe(0)
        ->and($result->summaryLabel())->toBe('Valid');
});

it('reports Error when required fields are missing', function (): void {
    $result = app(RichResultsValidator::class)->validatePayload('Product', [
        'description' => 'Produk tanpa nama dan harga',
    ]);

    expect($result->status)->toBe(SchemaHealthStatus::Error)
        ->and($result->hasErrors())->toBeTrue()
        ->and($result->errorCount())->toBe(3)
        ->and($result->summaryLabel())->toBe('3 Errors')
        ->and($result->errors[0]->message)->toContain('Required field');
});

it('reports Warning when required fields pass but recommended fields are missing', function (): void {
    $result = app(RichResultsValidator::class)->validatePayload('Article', [
        'headline' => 'Judul Artikel',
        'author_name' => 'Raka Haikal',
        'date_published' => '2026-12-23T10:00:00+07:00',
    ]);

    expect($result->status)->toBe(SchemaHealthStatus::Warning)
        ->and($result->hasErrors())->toBeFalse()
        ->and($result->hasWarnings())->toBeTrue()
        ->and($result->warningCount())->toBe(3)
        ->and($result->summaryLabel())->toBe('3 Warnings')
        ->and($result->warnings[0]->message)->toContain('Recommended field');
});

it('validates FAQPage and BreadcrumbList item completeness', function (): void {
    $invalidFaq = FilamentSchemaOrg::validatePayload('FAQPage', [
        'questions' => [
            ['question' => 'Pertanyaan tanpa jawaban', 'answer' => ''],
        ],
    ]);

    expect($invalidFaq->status)->toBe(SchemaHealthStatus::Error)
        ->and($invalidFaq->errors[0]->message)->toContain('at least one complete question');

    $validFaq = FilamentSchemaOrg::validatePayload('FAQPage', [
        'questions' => [
            ['question' => 'Apa itu Arkatek?', 'answer' => 'Software engineering consultancy.'],
        ],
    ]);

    expect($validFaq->status)->toBe(SchemaHealthStatus::Valid);

    $invalidBreadcrumb = FilamentSchemaOrg::validatePayload('BreadcrumbList', [
        'items' => [
            ['name' => ''],
        ],
    ]);

    expect($invalidBreadcrumb->status)->toBe(SchemaHealthStatus::Error)
        ->and($invalidBreadcrumb->errors[0]->message)->toContain('at least one item');
});

it('validates CustomJsonLd syntax and @type recommendation', function (): void {
    $invalid = FilamentSchemaOrg::validatePayload('CustomJsonLd', [
        'json' => '{invalid json',
    ]);

    expect($invalid->status)->toBe(SchemaHealthStatus::Error)
        ->and($invalid->errors[0]->message)->toContain('invalid JSON syntax');

    $noType = FilamentSchemaOrg::validatePayload('CustomJsonLd', [
        'json' => '{"name":"Tanpa Type"}',
    ]);

    expect($noType->status)->toBe(SchemaHealthStatus::Warning)
        ->and($noType->warnings[0]->field)->toBe('@type');

    $valid = FilamentSchemaOrg::validatePayload('CustomJsonLd', [
        'json' => '{"@type":"Course","name":"Laravel Mastery"}',
    ]);

    expect($valid->status)->toBe(SchemaHealthStatus::Valid);
});

it('validates models including Missing state and aggregated DB markups', function (): void {
    $plainModel = new class extends Model
    {
        protected $table = 'test_articles';

        protected $guarded = [];
    };
    $plainModel->forceFill(['id' => 999, 'title' => 'Plain']);

    $missing = FilamentSchemaOrg::validateModel($plainModel);
    expect($missing->status)->toBe(SchemaHealthStatus::Missing)
        ->and($missing->summaryLabel())->toBe('Missing');

    $article = TestArticle::query()->create(['title' => 'Artikel Validasi']);
    $article->schemaMarkups()->create([
        'schema_type' => 'FAQPage',
        'payload' => [
            'questions' => [
                ['question' => 'Valid?', 'answer' => 'Yes.'],
            ],
        ],
    ]);

    $markup = SchemaMarkup::query()->forModel($article)->firstOrFail();
    expect(FilamentSchemaOrg::validateMarkup($markup)->isValid())->toBeTrue();

    $modelResult = FilamentSchemaOrg::validateModel($article);
    expect($modelResult->status)->toBe(SchemaHealthStatus::Error)
        ->and($modelResult->hasErrors())->toBeTrue();
});

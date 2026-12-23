<?php

declare(strict_types=1);

use Arkatek\FilamentSchemaOrg\Enums\SchemaHealthStatus;
use Arkatek\FilamentSchemaOrg\FilamentSchemaOrgPlugin;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Resources\SchemaMarkupResource;
use Arkatek\FilamentSchemaOrg\Resources\SchemaMarkupResource\Pages\ListSchemaMarkups;
use Arkatek\FilamentSchemaOrg\Tables\Columns\SchemaHealthColumn;
use Arkatek\FilamentSchemaOrg\Tests\Fixtures\TestArticle;
use Arkatek\FilamentSchemaOrg\Widgets\SchemaAuditWidget;
use Filament\Panel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Gate;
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

it('resolves SchemaHealthColumn status, color, and tooltip for markups and models', function (): void {
    $validMarkup = SchemaMarkup::factory()->global()->ofType('Organization', [
        'name' => 'Arkatek',
        'url' => 'https://arkatek.co.id',
        'logo' => 'https://arkatek.co.id/logo.png',
        'sameAs' => ['https://github.com/arkatekid'],
        'contact_telephone' => '+62-812-0000-0000',
    ])->create();

    $errorMarkup = SchemaMarkup::factory()->global()->ofType('Product', [])->create();

    expect(SchemaHealthColumn::resolveValidation($validMarkup)->status)->toBe(SchemaHealthStatus::Valid)
        ->and(SchemaHealthColumn::resolveTooltip($validMarkup))->toBe('Ready for Google Rich Results')
        ->and(SchemaHealthColumn::resolveValidation($errorMarkup)->status)->toBe(SchemaHealthStatus::Error)
        ->and(SchemaHealthColumn::resolveTooltip($errorMarkup))->toContain('Required field');

    $plainModel = new class extends Model
    {
        protected $table = 'test_articles';

        protected $guarded = [];
    };
    $plainModel->forceFill(['id' => 1, 'title' => 'No Schema']);

    expect(SchemaHealthColumn::resolveValidation($plainModel)->status)->toBe(SchemaHealthStatus::Missing)
        ->and(SchemaHealthColumn::resolveTooltip($plainModel))->toBe('No structured data configured');

    $article = TestArticle::query()->create(['title' => 'Artikel Audit']);
    expect(SchemaHealthColumn::resolveValidation($article)->status)->toBe(SchemaHealthStatus::Error);
});

it('computes accurate metrics in SchemaAuditWidget', function (): void {
    SchemaMarkup::factory()->global()->ofType('Organization', [
        'name' => 'Arkatek',
        'url' => 'https://arkatek.co.id',
        'logo' => 'https://arkatek.co.id/logo.png',
        'sameAs' => ['https://github.com/arkatekid'],
        'contact_telephone' => '+62-812-0000-0000',
    ])->create();

    SchemaMarkup::factory()->global()->ofType('Organization', [
        'name' => 'Arkatek Warning',
        'url' => 'https://arkatek.co.id',
    ])->create();

    SchemaMarkup::factory()->forRoute('/layanan/*')->ofType('Product', [])->create();
    SchemaMarkup::factory()->global()->inactive()->ofType('Organization', [])->create();

    $metrics = SchemaAuditWidget::computeMetrics();

    expect($metrics)->toBe([
        'total' => 3,
        'valid' => 1,
        'warnings' => 1,
        'errors' => 1,
        'inactive' => 1,
    ]);
});

it('defines Global, Static Pages, and All tabs on ListSchemaMarkups', function (): void {
    $page = new ListSchemaMarkups;
    $tabs = $page->getTabs();

    expect($tabs)->toHaveKeys(['global', 'route', 'all'])
        ->and($tabs['global']->getLabel())->toBe('Site Identity (Global)')
        ->and($tabs['route']->getLabel())->toBe('Static Pages');
});

it('respects Gate policy authorization on SchemaAuditWidget and SchemaMarkupResource', function (): void {
    expect(SchemaAuditWidget::canView())->toBeTrue();

    $policy = new class
    {
        public function viewAny(): bool
        {
            return false;
        }
    };

    Gate::policy(SchemaMarkup::class, $policy::class);

    expect(SchemaAuditWidget::canView())->toBeFalse()
        ->and(Gate::allows('viewAny', SchemaMarkup::class))->toBeFalse();
});

it('registers SchemaMarkupResource and SchemaAuditWidget via FilamentSchemaOrgPlugin', function (): void {
    $panel = Panel::make()->id('admin-default');
    FilamentSchemaOrgPlugin::make()->register($panel);

    expect($panel->getResources())->toContain(SchemaMarkupResource::class)
        ->and($panel->getWidgets())->toContain(SchemaAuditWidget::class);

    $minimalPanel = Panel::make()->id('admin-minimal');
    FilamentSchemaOrgPlugin::make()
        ->registerResource(false)
        ->registerWidget(false)
        ->register($minimalPanel);

    expect($minimalPanel->getResources())->not->toContain(SchemaMarkupResource::class)
        ->and($minimalPanel->getWidgets())->not->toContain(SchemaAuditWidget::class);
});

<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg;

use Arkatek\FilamentSchemaOrg\Presets\AbstractSchemaPreset;
use Arkatek\FilamentSchemaOrg\Registry\SchemaRegistry;
use Arkatek\FilamentSchemaOrg\Resources\SchemaMarkupResource;
use Arkatek\FilamentSchemaOrg\Widgets\SchemaAuditWidget;
use Filament\Contracts\Plugin;
use Filament\Panel;

class FilamentSchemaOrgPlugin implements Plugin
{
    /**
     * @var array<int, class-string<AbstractSchemaPreset>>
     */
    protected array $customSchemas = [];

    protected bool $shouldRegisterResource = true;

    protected bool $shouldRegisterWidget = true;

    protected ?string $navigationGroup = 'SEO';

    protected ?int $navigationSort = null;

    public function getId(): string
    {
        return 'filament-schema-org';
    }

    /**
     * Register custom schema preset classes extending AbstractSchemaPreset.
     *
     * @param  array<int, class-string<AbstractSchemaPreset>>  $schemas
     */
    public function schemas(array $schemas): static
    {
        $this->customSchemas = array_merge($this->customSchemas, $schemas);

        return $this;
    }

    /**
     * @return array<int, class-string<AbstractSchemaPreset>>
     */
    public function getSchemas(): array
    {
        return $this->customSchemas;
    }

    public function registerResource(bool $condition = true): static
    {
        $this->shouldRegisterResource = $condition;

        return $this;
    }

    public function shouldRegisterResource(): bool
    {
        return $this->shouldRegisterResource;
    }

    public function registerWidget(bool $condition = true): static
    {
        $this->shouldRegisterWidget = $condition;

        return $this;
    }

    public function shouldRegisterWidget(): bool
    {
        return $this->shouldRegisterWidget;
    }

    public function navigationGroup(?string $group = 'SEO'): static
    {
        $this->navigationGroup = $group;

        return $this;
    }

    public function getNavigationGroup(): ?string
    {
        return $this->navigationGroup;
    }

    public function navigationSort(?int $sort = null): static
    {
        $this->navigationSort = $sort;

        return $this;
    }

    public function getNavigationSort(): ?int
    {
        return $this->navigationSort;
    }

    public function register(Panel $panel): void
    {
        if ($this->shouldRegisterResource) {
            $panel->resources([
                SchemaMarkupResource::class,
            ]);
        }

        if ($this->shouldRegisterWidget) {
            $panel->widgets([
                SchemaAuditWidget::class,
            ]);
        }
    }

    public function boot(Panel $panel): void
    {
        if ($this->customSchemas !== []) {
            app(SchemaRegistry::class)->registerMany($this->customSchemas);
        }
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }
}

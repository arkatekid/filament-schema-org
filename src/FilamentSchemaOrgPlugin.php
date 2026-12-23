<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg;

use Arkatek\FilamentSchemaOrg\Presets\AbstractSchemaPreset;
use Arkatek\FilamentSchemaOrg\Registry\SchemaRegistry;
use Filament\Contracts\Plugin;
use Filament\Panel;

class FilamentSchemaOrgPlugin implements Plugin
{
    /**
     * @var array<int, class-string<AbstractSchemaPreset>>
     */
    protected array $customSchemas = [];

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

    public function register(Panel $panel): void
    {
        //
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

<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Concerns;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Cache;
use InvalidArgumentException;
use Spatie\SchemaOrg\BaseType;

/**
 * @mixin Model
 */
trait InteractsWithSchemaOrg
{
    public static function bootInteractsWithSchemaOrg(): void
    {
        static::saved(function (Model $model): void {
            /** @var self $model */
            $model->clearSchemaOrgCache();
        });

        static::deleted(function (Model $model): void {
            /** @var self $model */
            if (! method_exists($model, 'isForceDeleting') || $model->isForceDeleting()) {
                $model->schemaMarkups()->delete();
            }

            $model->clearSchemaOrgCache();
        });
    }

    /**
     * @return MorphMany<SchemaMarkup, $this>
     */
    public function schemaMarkups(): MorphMany
    {
        return $this->morphMany(SchemaMarkup::class, 'model')
            ->where('scope', SchemaScope::Model->value)
            ->orderBy('priority')
            ->orderBy('id');
    }

    /**
     * @return MorphMany<SchemaMarkup, $this>
     */
    public function activeSchemaMarkups(): MorphMany
    {
        return $this->schemaMarkups()->where('is_active', true);
    }

    /**
     * Return the default Schema.org entities for this model.
     *
     * @return array<int, BaseType>
     */
    public function defaultSchemaOrg(): array
    {
        return [];
    }

    /**
     * Resolve and validate the default Schema.org entities returned by this model.
     *
     * @return array<int, BaseType>
     */
    public function resolveDefaultSchemaOrg(): array
    {
        $items = $this->defaultSchemaOrg();

        foreach ($items as $index => $item) {
            if (! $item instanceof BaseType) {
                throw new InvalidArgumentException(sprintf(
                    'Model [%s] must return instances of %s from defaultSchemaOrg(); invalid item at index %s.',
                    $this::class,
                    BaseType::class,
                    $index,
                ));
            }
        }

        return array_values($items);
    }

    public function getSchemaOrgCacheKey(): string
    {
        $prefix = config('schema-org.cache.prefix', 'filament_schema_org');
        $prefix = is_string($prefix) && $prefix !== '' ? $prefix : 'filament_schema_org';

        return sprintf(
            '%s:model:%s:%s',
            $prefix,
            $this->getMorphClass(),
            (string) $this->getKey(),
        );
    }

    public function clearSchemaOrgCache(): void
    {
        $store = config('schema-org.cache.store');
        $storeName = is_string($store) && $store !== '' ? $store : null;

        Cache::store($storeName)->forget($this->getSchemaOrgCacheKey());
    }
}

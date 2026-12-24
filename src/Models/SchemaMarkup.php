<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Models;

use Arkatek\FilamentSchemaOrg\Database\Factories\SchemaMarkupFactory;
use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Throwable;

/**
 * @property int $id
 * @property SchemaScope $scope
 * @property int|string|null $tenant_id
 * @property string|null $locale
 * @property string|null $model_type
 * @property int|string|null $model_id
 * @property string|null $route_pattern
 * @property string $schema_type
 * @property array<string, mixed> $payload
 * @property bool $is_active
 * @property int $priority
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class SchemaMarkup extends Model
{
    /** @use HasFactory<SchemaMarkupFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'scope',
        'tenant_id',
        'locale',
        'model_type',
        'model_id',
        'route_pattern',
        'schema_type',
        'payload',
        'is_active',
        'priority',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_active' => true,
        'priority' => 0,
    ];

    protected static function newFactory(): SchemaMarkupFactory
    {
        return SchemaMarkupFactory::new();
    }

    public function getTable(): string
    {
        $tableName = config('schema-org.table_name', 'schema_markups');

        return is_string($tableName) && $tableName !== '' ? $tableName : 'schema_markups';
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scope' => SchemaScope::class,
            'payload' => 'array',
            'is_active' => 'boolean',
            'priority' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $markup): void {
            if (! array_key_exists('scope', $markup->attributes) || $markup->attributes['scope'] === null) {
                $markup->scope = match (true) {
                    $markup->model_type !== null => SchemaScope::Model,
                    $markup->route_pattern !== null => SchemaScope::Route,
                    default => SchemaScope::Global,
                };
            }

            if ((bool) config('schema-org.tenancy.enabled', false)) {
                $column = static::tenantColumn();

                if (! array_key_exists($column, $markup->attributes) || $markup->attributes[$column] === null) {
                    $tenantId = static::resolveCurrentTenantId();

                    if ($tenantId !== null) {
                        $markup->setAttribute($column, $tenantId);
                    }
                }
            }
        });
    }

    public static function tenantColumn(): string
    {
        $column = config('schema-org.tenancy.column', 'tenant_id');

        return is_string($column) && trim($column) !== '' ? trim($column) : 'tenant_id';
    }

    public static function resolveCurrentTenantId(): int | string | null
    {
        try {
            $tenant = filament()->getTenant();
            $key = $tenant?->getKey();

            return is_int($key) || is_string($key) ? $key : null;
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeForTenant(Builder $query, int | string | null $tenantId = null): Builder
    {
        if (! (bool) config('schema-org.tenancy.enabled', false)) {
            return $query;
        }

        $resolved = $tenantId ?? static::resolveCurrentTenantId();

        return $query->where(static::tenantColumn(), $resolved);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeForLocale(Builder $query, ?string $locale = null): Builder
    {
        if (! (bool) config('schema-org.localization.enabled', false)) {
            return $query;
        }

        $resolved = $locale ?? app()->getLocale();

        return $query->where(function (Builder $subQuery) use ($resolved): void {
            $subQuery
                ->where('locale', $resolved)
                ->orWhereNull('locale');
        });
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function model(): MorphTo
    {
        return $this->morphTo('model');
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeForScope(Builder $query, SchemaScope | string $scope): Builder
    {
        $value = $scope instanceof SchemaScope ? $scope->value : $scope;

        return $query->where('scope', $value);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeGlobal(Builder $query): Builder
    {
        return $query->where('scope', SchemaScope::Global->value);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeForRoute(Builder $query, ?string $routePattern = null): Builder
    {
        $query->where('scope', SchemaScope::Route->value);

        if ($routePattern !== null) {
            $query->where('route_pattern', $routePattern);
        }

        return $query;
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeForModel(Builder $query, Model $model): Builder
    {
        return $query
            ->where('scope', SchemaScope::Model->value)
            ->where('model_type', $model->getMorphClass())
            ->where('model_id', $model->getKey());
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeOfType(Builder $query, string $schemaType): Builder
    {
        return $query->where('schema_type', $schemaType);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('priority')->orderBy('id');
    }

    public function matchesRoute(string $path, ?string $routeName = null): bool
    {
        if ($this->scope !== SchemaScope::Route || $this->route_pattern === null || $this->route_pattern === '') {
            return false;
        }

        $pattern = $this->normalizePath($this->route_pattern);
        $normalizedPath = $this->normalizePath($path);

        if (Str::is($pattern, $normalizedPath)) {
            return true;
        }

        if ($routeName !== null && Str::is($this->route_pattern, $routeName)) {
            return true;
        }

        return false;
    }

    private function normalizePath(string $path): string
    {
        $trimmed = trim($path, '/');

        return $trimmed === '' ? '/' : '/' . $trimmed;
    }
}

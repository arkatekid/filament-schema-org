<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Facades;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Facade;
use Spatie\SchemaOrg\Graph;

/**
 * @method static Graph compile(?Model $model = null, ?string $url = null, ?string $routeName = null, array<int, array{name: string, url?: string|null}>|null $breadcrumbs = null)
 * @method static array<string, mixed> compileToArray(?Model $model = null, ?string $url = null, ?string $routeName = null, array<int, array{name: string, url?: string|null}>|null $breadcrumbs = null)
 * @method static string compileToScript(?Model $model = null, ?string $url = null, ?string $routeName = null, array<int, array{name: string, url?: string|null}>|null $breadcrumbs = null, ?string $nonce = null)
 * @method static void clearCache(?Model $model = null)
 *
 * @see \Arkatek\FilamentSchemaOrg\FilamentSchemaOrg
 */
class FilamentSchemaOrg extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Arkatek\FilamentSchemaOrg\FilamentSchemaOrg::class;
    }
}

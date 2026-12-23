<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Arkatek\FilamentSchemaOrg\FilamentSchemaOrg
 */
class FilamentSchemaOrg extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Arkatek\FilamentSchemaOrg\FilamentSchemaOrg::class;
    }
}

<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Contracts;

use Spatie\SchemaOrg\BaseType;

interface HasSchemaOrg
{
    /**
     * Return the default Schema.org entities for this model.
     *
     * @return array<int, BaseType>
     */
    public function defaultSchemaOrg(): array;
}

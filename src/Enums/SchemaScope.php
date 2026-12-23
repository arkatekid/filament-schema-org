<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Enums;

enum SchemaScope: string
{
    case Global = 'global';
    case Route = 'route';
    case Model = 'model';

    public function getLabel(): string
    {
        return match ($this) {
            self::Global => 'Global',
            self::Route => 'Route',
            self::Model => 'Model',
        };
    }
}

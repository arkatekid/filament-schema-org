<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Enums;

enum SchemaHealthStatus: string
{
    case Valid = 'valid';
    case Warning = 'warning';
    case Error = 'error';
    case Missing = 'missing';

    public function getLabel(): string
    {
        return match ($this) {
            self::Valid => 'Valid',
            self::Warning => 'Warning',
            self::Error => 'Error',
            self::Missing => 'Missing',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Valid => 'success',
            self::Warning => 'warning',
            self::Error => 'danger',
            self::Missing => 'gray',
        };
    }
}

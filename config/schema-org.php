<?php

declare(strict_types=1);

return [
    'table_name' => 'schema_markups',

    'auto_breadcrumbs' => true,

    'morph_key_type' => 'int',

    'cache' => [
        'enabled' => true,
        'store' => null,
        'ttl' => 3600,
        'prefix' => 'filament_schema_org',
    ],

    'media' => [
        'use_file_upload' => false,
        'disk' => 'public',
        'directory' => 'schema-org',
    ],

    'tenancy' => [
        'enabled' => false,
        'column' => 'tenant_id',
    ],

    'localization' => [
        'enabled' => false,
        'auto_in_language' => true,
    ],
];

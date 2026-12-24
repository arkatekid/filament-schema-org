<?php

declare(strict_types=1);

return [
    'table_name' => 'schema_markups',

    'auto_breadcrumbs' => true,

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
];

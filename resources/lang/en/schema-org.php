<?php

declare(strict_types=1);

return [
    'navigation' => [
        'group' => 'SEO',
        'label' => 'Schema Markups',
    ],

    'builder' => [
        'heading' => 'Schema.org Structured Data',
        'description' => 'Configure JSON-LD structured data with real-time Google Rich Results validation and live @graph preview.',
        'repeater_label' => 'Structured Data Entities',
        'add_entity' => 'Add Schema Entity',
        'new_schema' => 'New Schema',
        'schema_type' => 'Schema Type',
        'active' => 'Active',
    ],

    'validator' => [
        'title' => 'Rich Results Validator',
        'ready' => 'Ready for Google Rich Results. All required and recommended fields are filled.',
        'error_tag' => '[Error]',
        'warning_tag' => '[Warning]',
    ],

    'preview' => [
        'title' => 'Live JSON-LD @graph Preview',
        'copy' => 'Copy JSON-LD',
        'copied' => 'Copied!',
        'google_test' => 'Google Rich Results Test',
    ],

    'tabs' => [
        'global' => 'Site Identity (Global)',
        'route' => 'Static Pages',
        'all' => 'All Markups',
    ],

    'health' => [
        'valid' => 'Valid',
        'warning' => 'Warning',
        'error' => 'Error',
        'missing' => 'Missing',
        'tooltip_valid' => 'Ready for Google Rich Results',
        'tooltip_missing' => 'No structured data configured',
    ],

    'scopes' => [
        'global' => 'Global',
        'route' => 'Route',
        'model' => 'Model',
    ],

    'widget' => [
        'active_schemas' => 'Active Schemas',
        'inactive_count' => ':count inactive',
        'valid' => 'Valid',
        'valid_desc' => 'Ready for Rich Results',
        'warnings' => 'Warnings',
        'warnings_desc' => 'Missing recommended fields',
        'errors' => 'Errors',
        'errors_desc' => 'Missing required fields',
    ],
];

<?php

declare(strict_types=1);

return [
    'navigation' => [
        'group' => 'SEO',
        'label' => 'Schema Markup',
    ],

    'builder' => [
        'heading' => 'Data Terstruktur Schema.org',
        'description' => 'Konfigurasi data terstruktur JSON-LD dengan validasi real-time Google Rich Results dan pratinjau @graph langsung.',
        'repeater_label' => 'Entitas Data Terstruktur',
        'add_entity' => 'Tambah Entitas Schema',
        'new_schema' => 'Schema Baru',
        'schema_type' => 'Tipe Schema',
        'active' => 'Aktif',
    ],

    'validator' => [
        'title' => 'Validator Rich Results',
        'ready' => 'Siap untuk Google Rich Results. Seluruh field wajib dan rekomendasi sudah terisi.',
        'error_tag' => '[Error]',
        'warning_tag' => '[Peringatan]',
    ],

    'preview' => [
        'title' => 'Pratinjau Langsung JSON-LD @graph',
        'copy' => 'Salin JSON-LD',
        'copied' => 'Tersalin!',
        'google_test' => 'Uji Google Rich Results',
    ],

    'tabs' => [
        'global' => 'Identitas Situs (Global)',
        'route' => 'Halaman Statis',
        'all' => 'Semua Markup',
    ],

    'health' => [
        'valid' => 'Valid',
        'warning' => 'Peringatan',
        'error' => 'Error',
        'missing' => 'Kosong',
        'tooltip_valid' => 'Siap untuk Google Rich Results',
        'tooltip_missing' => 'Belum ada data terstruktur',
    ],

    'scopes' => [
        'global' => 'Global',
        'route' => 'Rute',
        'model' => 'Model',
    ],

    'widget' => [
        'active_schemas' => 'Schema Aktif',
        'inactive_count' => ':count nonaktif',
        'valid' => 'Valid',
        'valid_desc' => 'Siap untuk Rich Results',
        'warnings' => 'Peringatan',
        'warnings_desc' => 'Field rekomendasi kosong',
        'errors' => 'Error',
        'errors_desc' => 'Field wajib kosong',
    ],
];

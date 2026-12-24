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
        'advanced_section' => 'Pengaturan Lanjutan',
        'advanced_description' => 'Detail opsional untuk mesin pencari. Anda boleh membiarkannya tertutup untuk pengaturan cepat.',
    ],

    'validator' => [
        'title' => 'Validator Rich Results',
        'ready' => 'Siap untuk Google Rich Results. Seluruh field wajib dan rekomendasi sudah terisi.',
        'error_tag' => '[Error]',
        'warning_tag' => '[Peringatan]',
        'completeness' => 'Kelengkapan (:percent%)',
        'click_to_focus' => 'Klik untuk langsung menuju field ini',
    ],

    'preview' => [
        'title' => 'Pratinjau Langsung JSON-LD @graph',
        'copy' => 'Salin JSON-LD',
        'copied' => 'Tersalin!',
        'google_test' => 'Uji Google Rich Results',
    ],

    'studio' => [
        'tab_entity' => 'JSON-LD Entitas',
        'tab_full_graph' => '@graph Halaman Penuh',
        'tab_serp' => 'Simulasi Google SERP',
        'tab_inspector' => 'Inspektor @id',
        'broken_refs_title' => 'Referensi @id tidak ditemukan',
        'fill_from_model' => 'Isi dari Model',
        'load_template' => 'Muat Template',
        'import_action' => 'Impor JSON-LD',
        'import_heading' => 'Impor JSON-LD yang Ada',
        'import_description' => 'Tempel JSON mentah, tag HTML <script type="application/ld+json">, atau ambil dari URL halaman publik.',
        'import_mode' => 'Sumber Impor',
        'import_mode_paste' => 'Tempel JSON / HTML',
        'import_mode_url' => 'Ambil dari URL',
        'import_payload' => 'Potongan JSON-LD / HTML',
        'import_url' => 'URL Halaman Publik',
        'import_success' => ':count entitas schema berhasil diimpor.',
        'import_empty' => 'Tidak ditemukan data terstruktur JSON-LD yang valid.',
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
        'modal_heading' => 'Diagnostik Kesehatan Schema',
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
        'health_rate' => ':rate% sehat',
    ],

    'resource' => [
        'target_label' => 'Target',
        'target_global' => 'Seluruh Situs (Global)',
        'preview_action' => 'Pratinjau JSON-LD',
        'preview_heading' => 'Pratinjau JSON-LD @graph',
        'duplicate_action' => 'Duplikat',
        'duplicate_success' => 'Schema markup berhasil diduplikasi.',
        'filter_scope' => 'Scope',
        'filter_type' => 'Tipe Schema',
        'filter_active' => 'Status Aktif',
    ],

    'wizard' => [
        'action_label' => 'Setup Identitas Situs',
        'modal_heading' => 'Setup Cepat Identitas Situs',
        'modal_description' => 'Buat schema Global Organization dan WebSite sekaligus dalam satu klik agar Google langsung mengenali brand Anda.',
        'submit_label' => 'Buat Identitas Situs',
        'success_title' => 'Identitas Situs selesai dikonfigurasi',
        'success_body' => 'Schema Global Organization dan WebSite kini sudah aktif.',
    ],

    'presets' => [
        'organization' => [
            'name' => [
                'label' => 'Nama Organisasi / Brand',
                'placeholder' => 'PT Arka Inovasi Teknologi',
                'helper' => 'Nama resmi perusahaan, brand, atau lembaga yang ditampilkan di Panel Pengetahuan Google.',
            ],
            'url' => [
                'label' => 'URL Website Utama',
                'placeholder' => 'https://contoh.co.id',
                'helper' => 'Alamat beranda lengkap yang diawali dengan https://.',
            ],
            'logo' => [
                'label' => 'URL Logo',
                'placeholder' => 'https://contoh.co.id/images/logo.png',
                'helper' => 'Tautan langsung ke file logo Anda (minimal 112x112 px, format PNG/JPG/WebP).',
            ],
            'sameAs' => [
                'label' => 'Profil Media Sosial',
                'placeholder' => 'Tempel URL lalu tekan Enter atau koma',
                'helper' => 'Tautan akun resmi Instagram, LinkedIn, YouTube, atau GitHub. Pisahkan beberapa tautan dengan koma atau Enter.',
            ],
            'contact_telephone' => [
                'label' => 'Nomor Telepon Kontak',
                'placeholder' => '+62-812-3456-7890',
                'helper' => 'Nomor layanan pelanggan lengkap dengan kode negara.',
            ],
            'contact_type' => [
                'label' => 'Departemen Kontak',
                'helper' => 'Pilih tim yang menangani nomor telepon atau email ini.',
                'options' => [
                    'customer service' => 'Layanan Pelanggan',
                    'technical support' => 'Dukungan Teknis',
                    'sales' => 'Penjualan & Konsultasi',
                    'billing support' => 'Penagihan & Pembayaran',
                    'reservations' => 'Reservasi / Pemesanan',
                ],
            ],
            'contact_email' => [
                'label' => 'Email Kontak',
                'placeholder' => 'halo@contoh.co.id',
                'helper' => 'Alamat email publik yang dapat dihubungi pengunjung atau pelanggan.',
            ],
        ],

        'website' => [
            'name' => [
                'label' => 'Nama Situs',
                'placeholder' => 'Arkatek',
                'helper' => 'Nama singkat brand yang ditampilkan Google di atas tautan website Anda.',
            ],
            'url' => [
                'label' => 'URL Situs',
                'placeholder' => 'https://contoh.co.id',
                'helper' => 'URL beranda utama yang diawali dengan https://.',
            ],
            'alternate_name' => [
                'label' => 'Nama Alternatif',
                'placeholder' => 'Arkatek ID',
                'helper' => 'Nama panggilan atau singkatan lain yang sering dicari orang untuk menemukan situs Anda.',
            ],
            'search_url_template' => [
                'label' => 'URL Pencarian Situs',
                'placeholder' => 'https://contoh.co.id/cari?q={search_term_string}',
                'helper' => 'Mengaktifkan kotak pencarian di hasil Google. Biarkan {search_term_string} di posisi kata kunci.',
            ],
            'search_query_input' => [
                'label' => 'Parameter Kata Kunci',
                'placeholder' => 'required name=search_term_string',
                'helper' => 'Biarkan nilai bawaan kecuali developer Anda mengubah nama variabel URL pencarian.',
            ],
        ],

        'article' => [
            'article_type' => [
                'label' => 'Jenis Artikel',
                'helper' => 'Pilih BlogPosting untuk artikel blog, NewsArticle untuk berita, atau Article untuk panduan umum.',
            ],
            'headline' => [
                'label' => 'Judul Artikel',
                'placeholder' => 'Cara Meningkatkan Kecepatan Website dalam 5 Menit',
                'helper' => 'Judul utama artikel. Buat jelas dan sebaiknya di bawah 110 karakter agar tampil rapi di Google.',
            ],
            'description' => [
                'label' => 'Ringkasan Artikel',
                'placeholder' => 'Panduan langkah demi langkah praktis untuk mempercepat website Anda...',
                'helper' => 'Ringkasan singkat yang menjelaskan manfaat membaca artikel ini.',
            ],
            'image' => [
                'label' => 'URL Gambar Sampul',
                'placeholder' => 'Tempel URL gambar lalu tekan Enter atau koma',
                'helper' => 'Tambahkan satu atau lebih gambar sampul beresolusi tinggi (disarankan lebar 1200 px). Pisahkan dengan koma atau Enter.',
            ],
            'author_name' => [
                'label' => 'Nama Penulis',
                'placeholder' => 'Raka Haikal',
                'helper' => 'Nama lengkap penulis atau praktisi yang menyusun artikel ini.',
            ],
            'author_url' => [
                'label' => 'URL Profil Penulis',
                'placeholder' => 'https://contoh.co.id/penulis/raka-haikal',
                'helper' => 'Opsional: tautan halaman profil penulis atau LinkedIn untuk memperkuat kredibilitas.',
            ],
            'date_published' => [
                'label' => 'Tanggal Terbit',
                'placeholder' => 'Pilih tanggal & waktu terbit',
                'helper' => 'Waktu pertama kali artikel ini dipublikasikan.',
            ],
            'date_modified' => [
                'label' => 'Tanggal Pembaruan Terakhir',
                'placeholder' => 'Pilih tanggal & waktu pembaruan',
                'helper' => 'Waktu terakhir kali isi artikel ini diperbarui secara bermakna.',
            ],
        ],

        'breadcrumb' => [
            'items' => [
                'label' => 'Urutan Navigasi (Breadcrumb)',
                'helper' => 'Tambahkan jalur halaman berurutan dari Beranda hingga halaman ini agar Google menampilkan navigasi yang jelas.',
            ],
            'name' => [
                'label' => 'Nama Langkah',
                'placeholder' => 'Beranda',
                'helper' => 'Teks singkat yang tampil untuk langkah ini (mis. Beranda, Blog, Panduan SEO).',
            ],
            'url' => [
                'label' => 'URL Langkah',
                'placeholder' => 'https://contoh.co.id/blog',
                'helper' => 'Tautan untuk langkah ini. Opsional untuk halaman terakhir (halaman aktif).',
            ],
        ],

        'faq' => [
            'questions' => [
                'label' => 'Daftar Pertanyaan & Jawaban',
                'helper' => 'Tambahkan pertanyaan umum pelanggan sesuai yang tampil di halaman. Setiap pasang dapat muncul langsung di Google.',
            ],
            'question' => [
                'label' => 'Pertanyaan',
                'placeholder' => 'Berapa lama proses pembuatan website?',
                'helper' => 'Tulis pertanyaan lengkap dengan bahasa sehari-hari yang mudah dipahami.',
            ],
            'answer' => [
                'label' => 'Jawaban',
                'placeholder' => 'Website perusahaan standar biasanya selesai dalam 2 hingga 4 minggu sejak desain disetujui.',
                'helper' => 'Berikan jawaban yang jelas, lengkap, dan langsung ke inti tanpa promosi berlebihan.',
            ],
        ],

        'product' => [
            'name' => [
                'label' => 'Nama Produk',
                'placeholder' => 'Paket Website Korporat',
                'helper' => 'Nama produk persis seperti yang dilihat calon pembeli di halaman.',
            ],
            'description' => [
                'label' => 'Deskripsi Produk',
                'placeholder' => 'Website perusahaan custom dengan kecepatan tinggi dan optimasi SEO lengkap...',
                'helper' => 'Penjelasan singkat mengenai produk dan keunggulannya bagi pembeli.',
            ],
            'image' => [
                'label' => 'URL Foto Produk',
                'placeholder' => 'Tempel URL foto lalu tekan Enter atau koma',
                'helper' => 'Tambahkan satu atau lebih foto produk yang jelas. Pisahkan beberapa URL dengan koma atau Enter.',
            ],
            'sku' => [
                'label' => 'Kode Produk / SKU',
                'placeholder' => 'ARK-WEB-001',
                'helper' => 'Opsional: kode katalog atau inventaris internal.',
            ],
            'brand' => [
                'label' => 'Nama Merek / Brand',
                'placeholder' => 'Arkatek',
                'helper' => 'Merek atau produsen dari produk ini.',
            ],
            'price' => [
                'label' => 'Harga',
                'placeholder' => '15000000',
                'helper' => 'Isi angka saja tanpa simbol mata uang atau titik (contoh: 15000000).',
            ],
            'currency' => [
                'label' => 'Kode Mata Uang',
                'placeholder' => 'IDR',
                'helper' => 'Kode mata uang 3 huruf seperti IDR, USD, atau EUR.',
            ],
            'availability' => [
                'label' => 'Ketersediaan Stok',
                'helper' => 'Memungkinkan Google menampilkan status apakah produk siap dipesan.',
            ],
            'offer_url' => [
                'label' => 'URL Pembelian / Produk',
                'placeholder' => 'https://contoh.co.id/produk/website-korporat',
                'helper' => 'Tautan langsung ke halaman tempat pelanggan dapat membeli atau memesan produk ini.',
            ],
        ],

        'service' => [
            'name' => [
                'label' => 'Nama Layanan',
                'placeholder' => 'Pengembangan Aplikasi Web Custom',
                'helper' => 'Nama jelas dari layanan yang Anda tawarkan.',
            ],
            'service_type' => [
                'label' => 'Kategori Layanan',
                'placeholder' => 'Pengembangan Perangkat Lunak',
                'helper' => 'Jenis layanan secara umum (mis. Desain Web, Konsultasi Hukum, Perbaikan AC).',
            ],
            'description' => [
                'label' => 'Deskripsi Layanan',
                'placeholder' => 'Layanan desain, pengembangan, dan pemeliharaan aplikasi web dari awal hingga rilis...',
                'helper' => 'Jelaskan singkat siapa yang dibantu oleh layanan ini dan apa saja cakupannya.',
            ],
            'provider_name' => [
                'label' => 'Nama Penyedia',
                'placeholder' => 'PT Arka Inovasi Teknologi',
                'helper' => 'Nama perusahaan atau pihak yang memberikan layanan ini.',
            ],
            'provider_url' => [
                'label' => 'URL Website Penyedia',
                'placeholder' => 'https://contoh.co.id',
                'helper' => 'Opsional: tautan ke beranda penyedia layanan.',
            ],
            'area_served' => [
                'label' => 'Area Layanan',
                'placeholder' => 'Ketik kota/negara lalu tekan Enter atau koma',
                'helper' => 'Negara, provinsi, atau kota yang dilayani (mis. Indonesia, Jakarta, Bandung).',
            ],
            'price' => [
                'label' => 'Harga Mulai Dari',
                'placeholder' => '5000000',
                'helper' => 'Opsional: isi angka saja tanpa titik atau simbol mata uang (contoh: 5000000).',
            ],
            'currency' => [
                'label' => 'Kode Mata Uang',
                'placeholder' => 'IDR',
                'helper' => 'Kode mata uang 3 huruf seperti IDR, USD, atau EUR.',
            ],
        ],

        'local_business' => [
            'name' => [
                'label' => 'Nama Bisnis / Cabang',
                'placeholder' => 'Arkatek Software House',
                'helper' => 'Nama toko, kantor, atau cabang sebagaimana dikenal pengunjung.',
            ],
            'url' => [
                'label' => 'URL Website',
                'placeholder' => 'https://contoh.co.id',
                'helper' => 'URL beranda atau halaman cabang yang diawali dengan https://.',
            ],
            'image' => [
                'label' => 'URL Foto Lokasi Bisnis',
                'placeholder' => 'Tempel URL foto lalu tekan Enter atau koma',
                'helper' => 'Foto tampak depan, ruang kantor, atau tim. Pisahkan beberapa URL dengan koma atau Enter.',
            ],
            'telephone' => [
                'label' => 'Nomor Telepon',
                'placeholder' => '+62-21-555-0199',
                'helper' => 'Nomor telepon langsung yang bisa dihubungi pengunjung lengkap dengan kode negara.',
            ],
            'price_range' => [
                'label' => 'Rentang Harga',
                'placeholder' => '$$',
                'helper' => 'Perkiraan kisaran harga di hasil pencarian (mis. $, $$, $$$).',
            ],
            'street_address' => [
                'label' => 'Alamat Jalan',
                'placeholder' => 'Jl. Sudirman No. 10',
                'helper' => 'Alamat jalan lengkap termasuk nomor gedung atau unit.',
            ],
            'address_locality' => [
                'label' => 'Kota / Kabupaten',
                'placeholder' => 'Jakarta Selatan',
                'helper' => 'Kota atau kabupaten tempat lokasi bisnis berada.',
            ],
            'address_region' => [
                'label' => 'Provinsi / Wilayah',
                'placeholder' => 'DKI Jakarta',
                'helper' => 'Nama provinsi atau wilayah administratif.',
            ],
            'postal_code' => [
                'label' => 'Kode Pos',
                'placeholder' => '12190',
                'helper' => 'Kode pos untuk ketepatan lokasi di peta.',
            ],
            'address_country' => [
                'label' => 'Kode Negara',
                'placeholder' => 'ID',
                'helper' => 'Kode negara 2 huruf (mis. ID untuk Indonesia, US untuk Amerika Serikat).',
            ],
            'latitude' => [
                'label' => 'Latitude (Lintang)',
                'placeholder' => '-6.2088',
                'helper' => 'Opsional: koordinat lintang dari Google Maps.',
            ],
            'longitude' => [
                'label' => 'Longitude (Bujur)',
                'placeholder' => '106.8456',
                'helper' => 'Opsional: koordinat bujur dari Google Maps.',
            ],
            'opening_hours' => [
                'label' => 'Jam Operasional',
                'placeholder' => 'Mo-Fr 09:00-17:00',
                'helper' => 'Format: Hari Jam-24 (mis. Mo-Fr 09:00-17:00, Sa 09:00-13:00). Pisahkan dengan koma atau Enter.',
            ],
            'has_map' => [
                'label' => 'URL Google Maps',
                'placeholder' => 'https://maps.google.com/?q=...',
                'helper' => 'Tautan langsung ke titik lokasi bisnis Anda di Google Maps.',
            ],
        ],

        'custom_json_ld' => [
            'json' => [
                'label' => 'Isi JSON-LD',
                'placeholder' => '{"@type": "Event", "name": "Pertemuan Komunitas Laravel"}',
                'helper' => 'Opsi lanjutan: tempel objek JSON-LD valid dengan properti @type. Jangan sertakan tag <script> atau @context.',
            ],
        ],

        'course' => [
            'name' => ['label' => 'Nama Kursus / Kelas', 'placeholder' => 'Mastery Laravel & Filament', 'helper' => 'Judul jelas kursus, bootcamp, atau workshop.'],
            'description' => ['label' => 'Deskripsi Kursus', 'placeholder' => 'Pelatihan praktik Laravel modern, Livewire, dan Filament...', 'helper' => 'Ringkasan materi yang akan dipelajari peserta.'],
            'provider_name' => ['label' => 'Nama Penyelenggara', 'placeholder' => 'Arkatek Academy', 'helper' => 'Lembaga, perusahaan, atau pengajar penyelenggara kelas.'],
            'provider_url' => ['label' => 'URL Penyelenggara', 'placeholder' => 'https://contoh.co.id', 'helper' => 'Opsional: tautan beranda penyelenggara.'],
            'url' => ['label' => 'URL Pendaftaran Kursus', 'placeholder' => 'https://contoh.co.id/kelas/laravel', 'helper' => 'Tautan langsung ke halaman pendaftaran kursus.'],
            'price' => ['label' => 'Biaya Kursus', 'placeholder' => '1500000', 'helper' => 'Angka saja tanpa simbol mata uang (isi 0 jika gratis).'],
            'currency' => ['label' => 'Kode Mata Uang', 'placeholder' => 'IDR', 'helper' => 'Kode mata uang ISO-4217 3 huruf (mis. IDR, USD).'],
        ],

        'event' => [
            'name' => ['label' => 'Nama Acara', 'placeholder' => 'Laravel Indonesia Meetup', 'helper' => 'Judul resmi acara, seminar, atau webinar.'],
            'start_date' => ['label' => 'Waktu Mulai', 'placeholder' => 'Pilih waktu mulai', 'helper' => 'Tanggal dan jam acara dimulai.'],
            'end_date' => ['label' => 'Waktu Selesai', 'placeholder' => 'Pilih waktu selesai', 'helper' => 'Opsional: tanggal dan jam acara berakhir.'],
            'location_name' => ['label' => 'Nama Lokasi / Tempat', 'placeholder' => 'Jakarta Convention Center atau Online', 'helper' => 'Nama gedung atau tulis "Online" untuk acara daring.'],
            'location_address' => ['label' => 'Alamat Lokasi', 'placeholder' => 'Jl. Gatot Subroto, Jakarta', 'helper' => 'Alamat lengkap untuk acara luring/offline.'],
            'description' => ['label' => 'Deskripsi Acara', 'placeholder' => 'Pertemuan komunitas membahas Laravel 12 & Filament v5...', 'helper' => 'Ringkasan agenda atau pembicara acara.'],
            'image' => ['label' => 'URL Poster Acara', 'placeholder' => 'https://contoh.co.id/event.jpg', 'helper' => 'Opsional: gambar banner atau poster acara.'],
            'url' => ['label' => 'URL Registrasi', 'placeholder' => 'https://contoh.co.id/acara/meetup', 'helper' => 'Tautan untuk pendaftaran atau pembelian tiket.'],
            'price' => ['label' => 'Harga Tiket', 'placeholder' => '0', 'helper' => 'Angka saja (isi 0 jika acara gratis).'],
            'currency' => ['label' => 'Kode Mata Uang', 'placeholder' => 'IDR', 'helper' => 'Kode mata uang ISO-4217 3 huruf (mis. IDR, USD).'],
        ],

        'how_to' => [
            'name' => ['label' => 'Judul Panduan', 'placeholder' => 'Cara Memasang Filament Schema.org', 'helper' => 'Judul yang menjelaskan tugas dari panduan ini.'],
            'description' => ['label' => 'Gambaran Singkat', 'placeholder' => 'Langkah-langkah memasang JSON-LD di Filament v5...', 'helper' => 'Pengantar singkat mengenai hasil akhir panduan.'],
            'steps' => ['label' => 'Langkah-Langkah', 'helper' => 'Susun setiap instruksi sesuai urutan yang harus diikuti pembaca.'],
            'step_name' => ['label' => 'Judul Langkah', 'placeholder' => 'Pasang lewat Composer', 'helper' => 'Judul pendek untuk langkah ini.'],
            'step_text' => ['label' => 'Instruksi Langkah', 'placeholder' => 'Jalankan composer require arkatek/filament-schema-org di root proyek Anda.', 'helper' => 'Penjelasan jelas tindakan pada langkah ini.'],
            'total_time' => ['label' => 'Estimasi Durasi', 'placeholder' => 'PT15M', 'helper' => 'Format durasi ISO-8601 (mis. PT15M = 15 menit, PT1H = 1 jam).'],
            'image' => ['label' => 'URL Gambar Utama', 'placeholder' => 'https://contoh.co.id/howto.jpg', 'helper' => 'Opsional: gambar yang memperlihatkan hasil akhir.'],
        ],

        'software_application' => [
            'name' => ['label' => 'Nama Aplikasi / Software', 'placeholder' => 'Filament Schema.org', 'helper' => 'Nama resmi software, SaaS, atau plugin Anda.'],
            'application_category' => ['label' => 'Kategori Aplikasi', 'placeholder' => 'DeveloperApplication', 'helper' => 'Mis. BusinessApplication, DeveloperApplication, atau EducationalApplication.'],
            'operating_system' => ['label' => 'Sistem Operasi / Platform', 'placeholder' => 'Web, Linux, Windows, macOS', 'helper' => 'Platform atau lingkungan yang didukung.'],
            'url' => ['label' => 'URL Produk', 'placeholder' => 'https://contoh.co.id', 'helper' => 'Tautan halaman utama atau repositori resmi.'],
            'description' => ['label' => 'Deskripsi', 'placeholder' => 'Visual JSON-LD Studio untuk Filament v5...', 'helper' => 'Ringkasan singkat fungsi software ini.'],
            'price' => ['label' => 'Harga', 'placeholder' => '0', 'helper' => 'Angka saja (isi 0 untuk aplikasi gratis/open-source).'],
            'currency' => ['label' => 'Kode Mata Uang', 'placeholder' => 'USD', 'helper' => 'Kode mata uang ISO-4217 3 huruf (mis. USD, IDR).'],
            'download_url' => ['label' => 'URL Unduh / Instalasi', 'placeholder' => 'https://packagist.org/packages/arkatek/filament-schema-org', 'helper' => 'Opsional: tautan langsung unduhan atau marketplace.'],
        ],

        'review' => [
            'item_name' => ['label' => 'Nama Item yang Diulas', 'placeholder' => 'Paket Website Arkatek', 'helper' => 'Nama produk, layanan, atau bisnis yang diulas.'],
            'author_name' => ['label' => 'Nama Pemberi Ulasan', 'placeholder' => 'Budi Santoso', 'helper' => 'Nama pelanggan atau penulis ulasan.'],
            'rating_value' => ['label' => 'Nilai Rating', 'placeholder' => '5', 'helper' => 'Skor rating angka (mis. 4.8 atau 5).'],
            'best_rating' => ['label' => 'Skala Maksimal', 'placeholder' => '5', 'helper' => 'Nilai tertinggi pada skala rating (default 5).'],
            'worst_rating' => ['label' => 'Skala Minimal', 'placeholder' => '1', 'helper' => 'Nilai terendah pada skala rating (default 1).'],
            'review_body' => ['label' => 'Isi Ulasan / Testimoni', 'placeholder' => 'Pengerjaan cepat dan arsitektur Laravel sangat rapi.', 'helper' => 'Kutipan asli testimoni dari pelanggan.'],
            'rating_count' => ['label' => 'Total Jumlah Ulasan', 'placeholder' => '24', 'helper' => 'Opsional: total ulasan untuk membentuk AggregateRating.'],
        ],

        'video_object' => [
            'name' => ['label' => 'Judul Video', 'placeholder' => 'Memulai Filament v5', 'helper' => 'Judul video yang ditampilkan kepada penonton.'],
            'description' => ['label' => 'Deskripsi Video', 'placeholder' => 'Panduan singkat membuat data terstruktur di Filament v5...', 'helper' => 'Ringkasan singkat isi video.'],
            'thumbnail_url' => ['label' => 'URL Gambar Thumbnail', 'placeholder' => 'https://contoh.co.id/thumb.jpg', 'helper' => 'Gambar pratinjau video beresolusi tinggi.'],
            'upload_date' => ['label' => 'Tanggal Unggah', 'placeholder' => 'Pilih tanggal unggah', 'helper' => 'Tanggal video pertama kali dipublikasikan.'],
            'duration' => ['label' => 'Durasi', 'placeholder' => 'PT5M30S', 'helper' => 'Format durasi ISO-8601 (mis. PT5M30S = 5 menit 30 detik).'],
            'content_url' => ['label' => 'URL File Video Langsung', 'placeholder' => 'https://cdn.contoh.co.id/video.mp4', 'helper' => 'Opsional: tautan langsung ke file video.'],
            'embed_url' => ['label' => 'URL Embed', 'placeholder' => 'https://www.youtube.com/embed/...', 'helper' => 'Opsional: URL iframe embed (YouTube/Vimeo).'],
        ],
    ],
];

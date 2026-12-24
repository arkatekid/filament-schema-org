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
        'advanced_section' => 'Advanced Options',
        'advanced_description' => 'Optional details for search engines. You can leave these collapsed for a quick setup.',
    ],

    'validator' => [
        'title' => 'Rich Results Validator',
        'ready' => 'Ready for Google Rich Results. All required and recommended fields are filled.',
        'error_tag' => '[Error]',
        'warning_tag' => '[Warning]',
        'completeness' => 'Completeness (:percent%)',
        'click_to_focus' => 'Click to jump to this field',
    ],

    'preview' => [
        'title' => 'Live JSON-LD @graph Preview',
        'copy' => 'Copy JSON-LD',
        'copied' => 'Copied!',
        'google_test' => 'Google Rich Results Test',
    ],

    'studio' => [
        'tab_entity' => 'Entity JSON-LD',
        'tab_full_graph' => 'Full Page @graph',
        'tab_serp' => 'Google SERP Preview',
        'tab_inspector' => '@id Inspector',
        'broken_refs_title' => 'Unresolved @id references',
        'fill_from_model' => 'Fill from Model',
        'load_template' => 'Load Template',
        'import_action' => 'Import JSON-LD',
        'import_heading' => 'Import Existing JSON-LD',
        'import_description' => 'Paste raw JSON, an HTML <script type="application/ld+json"> tag, or fetch a public page URL.',
        'import_mode' => 'Import Source',
        'import_mode_paste' => 'Paste JSON / HTML',
        'import_mode_url' => 'Fetch from URL',
        'import_payload' => 'JSON-LD / HTML Snippet',
        'import_url' => 'Public Page URL',
        'import_success' => ':count schema entity(ies) imported.',
        'import_empty' => 'No valid JSON-LD structured data found.',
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
        'modal_heading' => 'Schema Health Diagnostics',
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
        'health_rate' => ':rate% healthy',
    ],

    'resource' => [
        'target_label' => 'Target',
        'target_global' => 'Sitewide (Global)',
        'preview_action' => 'Preview JSON-LD',
        'preview_heading' => 'JSON-LD @graph Preview',
        'duplicate_action' => 'Duplicate',
        'duplicate_success' => 'Schema markup duplicated successfully.',
        'filter_scope' => 'Scope',
        'filter_type' => 'Schema Type',
        'filter_active' => 'Active Status',
    ],

    'wizard' => [
        'action_label' => 'Setup Site Identity',
        'modal_heading' => 'Quick Site Identity Setup',
        'modal_description' => 'Create both Global Organization and WebSite schemas in one click so Google immediately recognizes your brand.',
        'submit_label' => 'Create Site Identity',
        'success_title' => 'Site Identity configured',
        'success_body' => 'Global Organization and WebSite schemas are now active.',
    ],

    'presets' => [
        'organization' => [
            'name' => [
                'label' => 'Organization Name',
                'placeholder' => 'PT Arka Inovasi Teknologi',
                'helper' => 'Official name of your company, brand, or institution shown in Google Knowledge Panels.',
            ],
            'url' => [
                'label' => 'Website URL',
                'placeholder' => 'https://example.com',
                'helper' => 'Full homepage address starting with https://.',
            ],
            'logo' => [
                'label' => 'Logo URL',
                'placeholder' => 'https://example.com/images/logo.png',
                'helper' => 'Direct link to your square or horizontal logo (at least 112x112 px, PNG/JPG/WebP).',
            ],
            'sameAs' => [
                'label' => 'Social Profiles',
                'placeholder' => 'Paste URL then press Enter or comma',
                'helper' => 'Links to your official Instagram, LinkedIn, YouTube, or GitHub pages. Separate multiple links with a comma or Enter.',
            ],
            'contact_telephone' => [
                'label' => 'Contact Telephone',
                'placeholder' => '+62-812-3456-7890',
                'helper' => 'Customer service phone number including country code.',
            ],
            'contact_type' => [
                'label' => 'Contact Department',
                'helper' => 'Choose which team answers this phone number or email.',
                'options' => [
                    'customer service' => 'Customer Service',
                    'technical support' => 'Technical Support',
                    'sales' => 'Sales & Inquiries',
                    'billing support' => 'Billing & Payments',
                    'reservations' => 'Reservations / Booking',
                ],
            ],
            'contact_email' => [
                'label' => 'Contact Email',
                'placeholder' => 'hello@example.com',
                'helper' => 'Public email address where visitors or customers can reach your team.',
            ],
        ],

        'website' => [
            'name' => [
                'label' => 'Site Name',
                'placeholder' => 'Arkatek',
                'helper' => 'Short brand name Google displays above your website link in search results.',
            ],
            'url' => [
                'label' => 'Site URL',
                'placeholder' => 'https://example.com',
                'helper' => 'Main homepage URL starting with https://.',
            ],
            'alternate_name' => [
                'label' => 'Alternate Name',
                'placeholder' => 'Arkatek ID',
                'helper' => 'Optional nickname or abbreviation people also use to search for your site.',
            ],
            'search_url_template' => [
                'label' => 'Site Search URL',
                'placeholder' => 'https://example.com/search?q={search_term_string}',
                'helper' => 'Enables a search box inside Google results. Keep {search_term_string} where the keyword goes.',
            ],
            'search_query_input' => [
                'label' => 'Search Keyword Parameter',
                'placeholder' => 'required name=search_term_string',
                'helper' => 'Leave the default value unless your developer customized the search URL variable name.',
            ],
        ],

        'article' => [
            'article_type' => [
                'label' => 'Article Type',
                'helper' => 'Choose BlogPosting for blog posts, NewsArticle for news coverage, or Article for general guides.',
            ],
            'headline' => [
                'label' => 'Headline',
                'placeholder' => 'How to Improve Website Speed in 5 Minutes',
                'helper' => 'Main title of the article. Keep it clear and under 110 characters for best Google display.',
            ],
            'description' => [
                'label' => 'Summary / Description',
                'placeholder' => 'A step-by-step guide covering practical ways to speed up your site...',
                'helper' => 'Short summary explaining what readers will learn from this article.',
            ],
            'image' => [
                'label' => 'Featured Image URLs',
                'placeholder' => 'Paste image URL then press Enter or comma',
                'helper' => 'Add one or more high-resolution cover images (recommended 1200px wide). Separate multiple URLs with a comma or Enter.',
            ],
            'author_name' => [
                'label' => 'Author Name',
                'placeholder' => 'Raka Haikal',
                'helper' => 'Full name of the writer or expert who authored this article.',
            ],
            'author_url' => [
                'label' => 'Author Profile URL',
                'placeholder' => 'https://example.com/authors/raka-haikal',
                'helper' => 'Optional link to the author bio page or LinkedIn profile to strengthen credibility.',
            ],
            'date_published' => [
                'label' => 'Date Published',
                'placeholder' => 'Select publish date & time',
                'helper' => 'When this article was first made public.',
            ],
            'date_modified' => [
                'label' => 'Date Last Updated',
                'placeholder' => 'Select last updated date & time',
                'helper' => 'When this article received its most recent meaningful update.',
            ],
        ],

        'breadcrumb' => [
            'items' => [
                'label' => 'Breadcrumb Steps',
                'helper' => 'Add navigation steps in order from Homepage to the current page so Google shows a clear path.',
            ],
            'name' => [
                'label' => 'Step Label',
                'placeholder' => 'Home',
                'helper' => 'Short text shown for this step (e.g., Home, Blog, SEO Guide).',
            ],
            'url' => [
                'label' => 'Step URL',
                'placeholder' => 'https://example.com/blog',
                'helper' => 'Link for this step. Optional for the final (current) page.',
            ],
        ],

        'faq' => [
            'questions' => [
                'label' => 'Questions & Answers',
                'helper' => 'Add common customer questions exactly as shown on the page. Each pair may appear directly in search results.',
            ],
            'question' => [
                'label' => 'Question',
                'placeholder' => 'How long does website development take?',
                'helper' => 'Write the full question in natural everyday language.',
            ],
            'answer' => [
                'label' => 'Answer',
                'placeholder' => 'A standard company website typically takes 2 to 4 weeks from design approval to launch.',
                'helper' => 'Give a clear, complete, and direct answer without promotional fluff.',
            ],
        ],

        'product' => [
            'name' => [
                'label' => 'Product Name',
                'placeholder' => 'Corporate Website Package',
                'helper' => 'Exact product name customers see on the page.',
            ],
            'description' => [
                'label' => 'Product Description',
                'placeholder' => 'Custom company website built with fast loading speed and SEO setup...',
                'helper' => 'Short explanation of what the product is and why customers buy it.',
            ],
            'image' => [
                'label' => 'Product Image URLs',
                'placeholder' => 'Paste image URL then press Enter or comma',
                'helper' => 'Add one or more clear product photos. Separate multiple URLs with a comma or Enter.',
            ],
            'sku' => [
                'label' => 'SKU / Product Code',
                'placeholder' => 'ARK-WEB-001',
                'helper' => 'Optional internal catalog or inventory code.',
            ],
            'brand' => [
                'label' => 'Brand Name',
                'placeholder' => 'Arkatek',
                'helper' => 'Brand or manufacturer name behind this product.',
            ],
            'price' => [
                'label' => 'Price',
                'placeholder' => '15000000',
                'helper' => 'Numbers only, without currency symbol or dots (e.g., 15000000).',
            ],
            'currency' => [
                'label' => 'Currency Code',
                'placeholder' => 'IDR',
                'helper' => '3-letter currency code such as IDR, USD, or EUR.',
            ],
            'availability' => [
                'label' => 'Stock Availability',
                'helper' => 'Let Google show whether this item is ready to order.',
            ],
            'offer_url' => [
                'label' => 'Purchase / Product URL',
                'placeholder' => 'https://example.com/products/corporate-website',
                'helper' => 'Direct link to the page where customers can buy or order this product.',
            ],
        ],

        'service' => [
            'name' => [
                'label' => 'Service Name',
                'placeholder' => 'Custom Web Application Development',
                'helper' => 'Clear name of the service you offer.',
            ],
            'service_type' => [
                'label' => 'Service Category',
                'placeholder' => 'Software Development',
                'helper' => 'General type of service (e.g., Web Design, Legal Consulting, Plumbing).',
            ],
            'description' => [
                'label' => 'Service Description',
                'placeholder' => 'End-to-end web application design, development, and ongoing maintenance...',
                'helper' => 'Explain briefly who this service helps and what is included.',
            ],
            'provider_name' => [
                'label' => 'Provider Name',
                'placeholder' => 'PT Arka Inovasi Teknologi',
                'helper' => 'Company or person delivering this service.',
            ],
            'provider_url' => [
                'label' => 'Provider Website URL',
                'placeholder' => 'https://example.com',
                'helper' => 'Optional link to the provider homepage.',
            ],
            'area_served' => [
                'label' => 'Areas Served',
                'placeholder' => 'Type city/country then press Enter or comma',
                'helper' => 'Countries, provinces, or cities where this service is available (e.g., Indonesia, Jakarta, Bandung).',
            ],
            'price' => [
                'label' => 'Starting Price',
                'placeholder' => '5000000',
                'helper' => 'Optional starting price using numbers only (e.g., 5000000).',
            ],
            'currency' => [
                'label' => 'Currency Code',
                'placeholder' => 'IDR',
                'helper' => '3-letter currency code such as IDR, USD, or EUR.',
            ],
        ],

        'local_business' => [
            'name' => [
                'label' => 'Business Name',
                'placeholder' => 'Arkatek Software House',
                'helper' => 'Name of your store, office, or branch as visitors know it.',
            ],
            'url' => [
                'label' => 'Website URL',
                'placeholder' => 'https://example.com',
                'helper' => 'Homepage or branch page URL starting with https://.',
            ],
            'image' => [
                'label' => 'Business Photo URLs',
                'placeholder' => 'Paste photo URL then press Enter or comma',
                'helper' => 'Storefront, office, or team photos. Separate multiple URLs with a comma or Enter.',
            ],
            'telephone' => [
                'label' => 'Phone Number',
                'placeholder' => '+62-21-555-0199',
                'helper' => 'Direct phone number visitors can call with country code.',
            ],
            'price_range' => [
                'label' => 'Price Range',
                'placeholder' => '$$',
                'helper' => 'Approximate price tier shown by search engines (e.g., $, $$, $$$).',
            ],
            'street_address' => [
                'label' => 'Street Address',
                'placeholder' => 'Jl. Sudirman No. 10',
                'helper' => 'Full street address including building or unit number.',
            ],
            'address_locality' => [
                'label' => 'City / Locality',
                'placeholder' => 'Jakarta Selatan',
                'helper' => 'City or regency where this location is situated.',
            ],
            'address_region' => [
                'label' => 'Province / Region',
                'placeholder' => 'DKI Jakarta',
                'helper' => 'Province, state, or region name.',
            ],
            'postal_code' => [
                'label' => 'Postal Code',
                'placeholder' => '12190',
                'helper' => 'ZIP or postal code for accurate map matching.',
            ],
            'address_country' => [
                'label' => 'Country Code',
                'placeholder' => 'ID',
                'helper' => '2-letter country code (e.g., ID for Indonesia, US for United States).',
            ],
            'latitude' => [
                'label' => 'Latitude',
                'placeholder' => '-6.2088',
                'helper' => 'Optional GPS latitude copied from Google Maps.',
            ],
            'longitude' => [
                'label' => 'Longitude',
                'placeholder' => '106.8456',
                'helper' => 'Optional GPS longitude copied from Google Maps.',
            ],
            'opening_hours' => [
                'label' => 'Opening Hours',
                'placeholder' => 'Mo-Fr 09:00-17:00',
                'helper' => 'Format: Day 24h-time (e.g., Mo-Fr 09:00-17:00, Sa 09:00-13:00). Separate entries with a comma or Enter.',
            ],
            'has_map' => [
                'label' => 'Google Maps URL',
                'placeholder' => 'https://maps.google.com/?q=...',
                'helper' => 'Direct share link to your business pin on Google Maps.',
            ],
        ],

        'custom_json_ld' => [
            'json' => [
                'label' => 'JSON-LD Payload',
                'placeholder' => '{"@type": "Event", "name": "Laravel Meetup"}',
                'helper' => 'Advanced option: paste any valid JSON-LD object with a @type property. Do not include <script> tags or @context.',
            ],
        ],

        'course' => [
            'name' => ['label' => 'Course Name', 'placeholder' => 'Laravel & Filament Mastery', 'helper' => 'Clear title of the course or workshop.'],
            'description' => ['label' => 'Course Description', 'placeholder' => 'Hands-on training covering modern Laravel, Livewire, and Filament...', 'helper' => 'Summary of what students will learn.'],
            'provider_name' => ['label' => 'Provider Name', 'placeholder' => 'Arkatek Academy', 'helper' => 'School, company, or instructor offering this course.'],
            'provider_url' => ['label' => 'Provider URL', 'placeholder' => 'https://example.com', 'helper' => 'Optional homepage link of the course provider.'],
            'url' => ['label' => 'Course URL', 'placeholder' => 'https://example.com/courses/laravel', 'helper' => 'Direct link to the course enrollment page.'],
            'price' => ['label' => 'Course Price', 'placeholder' => '1500000', 'helper' => 'Numbers only without currency symbols (use 0 if free).'],
            'currency' => ['label' => 'Currency Code', 'placeholder' => 'IDR', 'helper' => '3-letter ISO-4217 currency code (e.g., IDR, USD).'],
        ],

        'event' => [
            'name' => ['label' => 'Event Name', 'placeholder' => 'Laravel Indonesia Meetup', 'helper' => 'Official title of the event or webinar.'],
            'start_date' => ['label' => 'Start Date & Time', 'placeholder' => 'Select start date', 'helper' => 'When the event begins.'],
            'end_date' => ['label' => 'End Date & Time', 'placeholder' => 'Select end date', 'helper' => 'Optional end date and time.'],
            'location_name' => ['label' => 'Venue / Location Name', 'placeholder' => 'Jakarta Convention Center or Online', 'helper' => 'Name of the venue or "Online" for virtual events.'],
            'location_address' => ['label' => 'Venue Address', 'placeholder' => 'Jl. Gatot Subroto, Jakarta', 'helper' => 'Street address for in-person events.'],
            'description' => ['label' => 'Event Description', 'placeholder' => 'Community meetup discussing Laravel 12 & Filament v5...', 'helper' => 'Short summary of the agenda or speakers.'],
            'image' => ['label' => 'Event Poster URL', 'placeholder' => 'https://example.com/event.jpg', 'helper' => 'Optional banner or poster image for the event.'],
            'url' => ['label' => 'Event Registration URL', 'placeholder' => 'https://example.com/events/meetup', 'helper' => 'Link where attendees can RSVP or buy tickets.'],
            'price' => ['label' => 'Ticket Price', 'placeholder' => '0', 'helper' => 'Numbers only (use 0 for free admission).'],
            'currency' => ['label' => 'Currency Code', 'placeholder' => 'IDR', 'helper' => '3-letter ISO-4217 currency code (e.g., IDR, USD).'],
        ],

        'how_to' => [
            'name' => ['label' => 'Guide Title', 'placeholder' => 'How to Install Filament Schema.org', 'helper' => 'Title describing the task this guide accomplishes.'],
            'description' => ['label' => 'Overview', 'placeholder' => 'Step-by-step instructions to add JSON-LD to Filament v5...', 'helper' => 'Brief intro explaining the end result.'],
            'steps' => ['label' => 'Steps', 'helper' => 'List each instruction in the exact order readers should follow.'],
            'step_name' => ['label' => 'Step Title', 'placeholder' => 'Install via Composer', 'helper' => 'Short heading for this step.'],
            'step_text' => ['label' => 'Step Instructions', 'placeholder' => 'Run composer require arkatek/filament-schema-org in your project root.', 'helper' => 'Clear explanation of what to do in this step.'],
            'total_time' => ['label' => 'Estimated Duration', 'placeholder' => 'PT15M', 'helper' => 'ISO-8601 duration format (e.g., PT15M = 15 minutes, PT1H = 1 hour).'],
            'image' => ['label' => 'Cover Image URL', 'placeholder' => 'https://example.com/howto.jpg', 'helper' => 'Optional image showing the final result.'],
        ],

        'software_application' => [
            'name' => ['label' => 'App / Software Name', 'placeholder' => 'Filament Schema.org', 'helper' => 'Official name of your software or plugin.'],
            'application_category' => ['label' => 'Application Category', 'placeholder' => 'DeveloperApplication', 'helper' => 'Category such as BusinessApplication, DeveloperApplication, or EducationalApplication.'],
            'operating_system' => ['label' => 'Operating System / Platform', 'placeholder' => 'Web, Linux, Windows, macOS', 'helper' => 'Supported platforms or environments.'],
            'url' => ['label' => 'Product URL', 'placeholder' => 'https://example.com', 'helper' => 'Official landing page or repository URL.'],
            'description' => ['label' => 'Description', 'placeholder' => 'Visual JSON-LD Studio for Filament v5...', 'helper' => 'Short summary of what the software does.'],
            'price' => ['label' => 'Price', 'placeholder' => '0', 'helper' => 'Numbers only (use 0 for free/open-source apps).'],
            'currency' => ['label' => 'Currency Code', 'placeholder' => 'USD', 'helper' => '3-letter ISO-4217 currency code (e.g., USD, IDR).'],
            'download_url' => ['label' => 'Download / Install URL', 'placeholder' => 'https://packagist.org/packages/arkatek/filament-schema-org', 'helper' => 'Optional direct download or store page URL.'],
        ],

        'review' => [
            'item_name' => ['label' => 'Reviewed Item Name', 'placeholder' => 'Arkatek Web Package', 'helper' => 'Name of the product, service, or business being reviewed.'],
            'author_name' => ['label' => 'Reviewer Name', 'placeholder' => 'Budi Santoso', 'helper' => 'Name of the customer or author who wrote the review.'],
            'rating_value' => ['label' => 'Rating Score', 'placeholder' => '5', 'helper' => 'Numeric rating score (e.g., 4.8 or 5).'],
            'best_rating' => ['label' => 'Maximum Rating Scale', 'placeholder' => '5', 'helper' => 'Highest possible score on your scale (default 5).'],
            'worst_rating' => ['label' => 'Minimum Rating Scale', 'placeholder' => '1', 'helper' => 'Lowest possible score on your scale (default 1).'],
            'review_body' => ['label' => 'Review Text', 'placeholder' => 'Fast delivery and clean Laravel architecture.', 'helper' => 'Actual quote or testimonial text from the reviewer.'],
            'rating_count' => ['label' => 'Total Review Count', 'placeholder' => '24', 'helper' => 'Optional total number of reviews to generate AggregateRating.'],
        ],

        'video_object' => [
            'name' => ['label' => 'Video Title', 'placeholder' => 'Getting Started with Filament v5', 'helper' => 'Title of the video as displayed to viewers.'],
            'description' => ['label' => 'Video Description', 'placeholder' => 'Quick walkthrough of building structured data in Filament v5...', 'helper' => 'Short summary of what the video covers.'],
            'thumbnail_url' => ['label' => 'Thumbnail Image URL', 'placeholder' => 'https://example.com/thumb.jpg', 'helper' => 'High-resolution preview image for the video.'],
            'upload_date' => ['label' => 'Upload Date', 'placeholder' => 'Select upload date', 'helper' => 'Date when the video was first published.'],
            'duration' => ['label' => 'Duration', 'placeholder' => 'PT5M30S', 'helper' => 'ISO-8601 duration (e.g., PT5M30S = 5 min 30 sec).'],
            'content_url' => ['label' => 'Direct Video URL', 'placeholder' => 'https://cdn.example.com/video.mp4', 'helper' => 'Optional direct link to the video file.'],
            'embed_url' => ['label' => 'Embed URL', 'placeholder' => 'https://www.youtube.com/embed/...', 'helper' => 'Optional iframe embed URL (YouTube/Vimeo).'],
        ],
    ],
];

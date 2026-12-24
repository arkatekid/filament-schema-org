<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Support;

use Arkatek\FilamentSchemaOrg\Contracts\HasSchemaOrg;
use Illuminate\Database\Eloquent\Model;

final class ModelSchemaExtractor
{
    /**
     * Extract default Schema.org properties from a HasSchemaOrg model into preset form payload keys.
     *
     * @return array<string, mixed>
     */
    public static function extractFromModel(Model $model, string $schemaType): array
    {
        if (! $model instanceof HasSchemaOrg) {
            return [];
        }

        $defaults = $model->defaultSchemaOrg();

        foreach ($defaults as $entity) {
            $data = $entity->toArray();
            $entityType = $data['@type'] ?? null;

            if ($entityType === $schemaType || self::isArticleVariant($schemaType, $entityType)) {
                return self::mapEntityToPresetPayload($schemaType, $data);
            }
        }

        return [];
    }

    /**
     * Ready-to-edit starter template payload for built-in presets.
     *
     * @return array<string, mixed>
     */
    public static function starterTemplate(string $schemaType): array
    {
        return match ($schemaType) {
            'Organization' => [
                'name' => 'PT Arka Inovasi Teknologi',
                'url' => 'https://arkatek.co.id',
                'logo' => 'https://arkatek.co.id/logo.png',
                'sameAs' => [
                    'https://github.com/arkatekid',
                    'https://www.linkedin.com/company/arkatek',
                ],
                'contact_telephone' => '+62-812-0000-0000',
                'contact_type' => 'customer service',
            ],
            'WebSite' => [
                'name' => 'Arkatek',
                'url' => 'https://arkatek.co.id',
                'search_url_template' => 'https://arkatek.co.id/search?q={search_term_string}',
                'search_query_input' => 'required name=search_term_string',
            ],
            'Article' => [
                'article_type' => 'Article',
                'headline' => 'How to Optimize Structured Data in Laravel',
                'description' => 'A practical guide to connected JSON-LD @graph markup for Google Rich Results.',
                'author_name' => 'Raka Haikal',
                'date_published' => now()->toIso8601String(),
                'date_modified' => now()->toIso8601String(),
            ],
            'FAQPage' => [
                'questions' => [
                    [
                        'question' => 'How long does implementation take?',
                        'answer' => 'Most websites can be configured and validated in under 15 minutes.',
                    ],
                ],
            ],
            'Product' => [
                'name' => 'Corporate Website Package',
                'description' => 'High-speed Laravel & Filament website with complete technical SEO.',
                'sku' => 'ARK-WEB-001',
                'brand' => 'Arkatek',
                'price' => 15000000,
                'currency' => 'IDR',
                'availability' => 'https://schema.org/InStock',
            ],
            'Service' => [
                'name' => 'Custom Software Engineering',
                'service_type' => 'Web & Mobile Development',
                'description' => 'End-to-end Laravel, Filament, and Vue application engineering.',
                'provider_name' => 'PT Arka Inovasi Teknologi',
                'area_served' => ['Indonesia', 'Jakarta'],
                'price' => 5000000,
                'currency' => 'IDR',
            ],
            'LocalBusiness' => [
                'name' => 'Arkatek Software House',
                'telephone' => '+62-21-555-0199',
                'price_range' => '$$',
                'street_address' => 'Jl. Sudirman No. 10',
                'address_locality' => 'Jakarta Selatan',
                'address_region' => 'DKI Jakarta',
                'postal_code' => '12190',
                'address_country' => 'ID',
                'opening_hours' => ['Mo-Fr 09:00-17:00'],
            ],
            'BreadcrumbList' => [
                'items' => [
                    ['name' => 'Home', 'url' => 'https://example.com'],
                    ['name' => 'Blog', 'url' => 'https://example.com/blog'],
                ],
            ],
            'CustomJsonLd' => [
                'json' => json_encode([
                    '@type' => 'Event',
                    'name' => 'Laravel Community Meetup',
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            ],
            default => [],
        };
    }

    /**
     * Map a raw Schema.org entity array to preset form keys.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function mapEntityToPresetPayload(string $schemaType, array $data): array
    {
        return match ($schemaType) {
            'Article' => array_filter([
                'article_type' => is_string($data['@type'] ?? null) ? $data['@type'] : 'Article',
                'headline' => $data['headline'] ?? null,
                'description' => $data['description'] ?? null,
                'image' => isset($data['image']) ? (is_array($data['image']) ? array_values($data['image']) : [$data['image']]) : null,
                'author_name' => is_array($data['author'] ?? null) ? ($data['author']['name'] ?? null) : null,
                'author_url' => is_array($data['author'] ?? null) ? ($data['author']['url'] ?? null) : null,
                'date_published' => $data['datePublished'] ?? $data['date_published'] ?? null,
                'date_modified' => $data['dateModified'] ?? $data['date_modified'] ?? null,
            ], static fn (mixed $v): bool => $v !== null),
            'Organization' => array_filter([
                'name' => $data['name'] ?? null,
                'url' => $data['url'] ?? null,
                'logo' => is_array($data['logo'] ?? null) ? ($data['logo']['url'] ?? null) : ($data['logo'] ?? null),
                'sameAs' => isset($data['sameAs']) ? (is_array($data['sameAs']) ? array_values($data['sameAs']) : [$data['sameAs']]) : null,
                'contact_telephone' => is_array($data['contactPoint'] ?? null) ? ($data['contactPoint']['telephone'] ?? null) : null,
                'contact_type' => is_array($data['contactPoint'] ?? null) ? ($data['contactPoint']['contactType'] ?? null) : null,
                'contact_email' => is_array($data['contactPoint'] ?? null) ? ($data['contactPoint']['email'] ?? null) : null,
            ], static fn (mixed $v): bool => $v !== null),
            'WebSite' => array_filter([
                'name' => $data['name'] ?? null,
                'url' => $data['url'] ?? null,
                'alternate_name' => $data['alternateName'] ?? null,
                'search_url_template' => is_array($data['potentialAction'] ?? null) ? ($data['potentialAction']['target'] ?? null) : null,
                'search_query_input' => is_array($data['potentialAction'] ?? null) ? ($data['potentialAction']['query-input'] ?? null) : null,
            ], static fn (mixed $v): bool => $v !== null),
            'Product' => array_filter([
                'name' => $data['name'] ?? null,
                'description' => $data['description'] ?? null,
                'image' => isset($data['image']) ? (is_array($data['image']) ? array_values($data['image']) : [$data['image']]) : null,
                'sku' => $data['sku'] ?? null,
                'brand' => is_array($data['brand'] ?? null) ? ($data['brand']['name'] ?? null) : ($data['brand'] ?? null),
                'price' => is_array($data['offers'] ?? null) ? ($data['offers']['price'] ?? null) : null,
                'currency' => is_array($data['offers'] ?? null) ? ($data['offers']['priceCurrency'] ?? null) : null,
                'availability' => is_array($data['offers'] ?? null) ? ($data['offers']['availability'] ?? null) : null,
                'offer_url' => is_array($data['offers'] ?? null) ? ($data['offers']['url'] ?? null) : null,
            ], static fn (mixed $v): bool => $v !== null),
            'Service' => array_filter([
                'name' => $data['name'] ?? null,
                'service_type' => $data['serviceType'] ?? null,
                'description' => $data['description'] ?? null,
                'provider_name' => is_array($data['provider'] ?? null) ? ($data['provider']['name'] ?? null) : null,
                'provider_url' => is_array($data['provider'] ?? null) ? ($data['provider']['url'] ?? null) : null,
                'area_served' => isset($data['areaServed']) ? (is_array($data['areaServed']) ? array_values($data['areaServed']) : [$data['areaServed']]) : null,
                'price' => is_array($data['offers'] ?? null) ? ($data['offers']['price'] ?? null) : null,
                'currency' => is_array($data['offers'] ?? null) ? ($data['offers']['priceCurrency'] ?? null) : null,
            ], static fn (mixed $v): bool => $v !== null),
            'LocalBusiness' => array_filter([
                'name' => $data['name'] ?? null,
                'url' => $data['url'] ?? null,
                'image' => isset($data['image']) ? (is_array($data['image']) ? array_values($data['image']) : [$data['image']]) : null,
                'telephone' => $data['telephone'] ?? null,
                'price_range' => $data['priceRange'] ?? null,
                'street_address' => is_array($data['address'] ?? null) ? ($data['address']['streetAddress'] ?? null) : null,
                'address_locality' => is_array($data['address'] ?? null) ? ($data['address']['addressLocality'] ?? null) : null,
                'address_region' => is_array($data['address'] ?? null) ? ($data['address']['addressRegion'] ?? null) : null,
                'postal_code' => is_array($data['address'] ?? null) ? ($data['address']['postalCode'] ?? null) : null,
                'address_country' => is_array($data['address'] ?? null) ? ($data['address']['addressCountry'] ?? null) : null,
                'latitude' => is_array($data['geo'] ?? null) ? ($data['geo']['latitude'] ?? null) : null,
                'longitude' => is_array($data['geo'] ?? null) ? ($data['geo']['longitude'] ?? null) : null,
                'opening_hours' => isset($data['openingHours']) ? (is_array($data['openingHours']) ? array_values($data['openingHours']) : [$data['openingHours']]) : null,
                'has_map' => $data['hasMap'] ?? null,
            ], static fn (mixed $v): bool => $v !== null),
            'FAQPage' => ['questions' => self::extractFaqQuestions($data)],
            'BreadcrumbList' => ['items' => self::extractBreadcrumbItems($data)],
            default => $data,
        };
    }

    /**
     * @param  array<string, mixed>  $data
     * @return list<array{question: string, answer: string}>
     */
    private static function extractFaqQuestions(array $data): array
    {
        $questions = [];
        $mainEntity = $data['mainEntity'] ?? [];

        if (! is_array($mainEntity)) {
            return [];
        }

        foreach ($mainEntity as $item) {
            if (! is_array($item)) {
                continue;
            }

            $q = $item['name'] ?? $item['question'] ?? null;
            $a = is_array($item['acceptedAnswer'] ?? null)
                ? ($item['acceptedAnswer']['text'] ?? null)
                : ($item['answer'] ?? null);

            if (is_string($q) && is_string($a) && trim($q) !== '' && trim($a) !== '') {
                $questions[] = ['question' => trim($q), 'answer' => trim($a)];
            }
        }

        return $questions;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return list<array{name: string, url: string}>
     */
    private static function extractBreadcrumbItems(array $data): array
    {
        $items = [];
        $elements = $data['itemListElement'] ?? [];

        if (! is_array($elements)) {
            return [];
        }

        foreach ($elements as $element) {
            if (! is_array($element)) {
                continue;
            }

            $name = $element['name'] ?? null;
            $url = $element['item'] ?? $element['url'] ?? '';

            if (is_string($name) && trim($name) !== '') {
                $items[] = [
                    'name' => trim($name),
                    'url' => is_string($url) ? trim($url) : '',
                ];
            }
        }

        return $items;
    }

    private static function isArticleVariant(string $requestedType, mixed $entityType): bool
    {
        return $requestedType === 'Article'
            && is_string($entityType)
            && in_array($entityType, ['Article', 'BlogPosting', 'NewsArticle'], true);
    }
}

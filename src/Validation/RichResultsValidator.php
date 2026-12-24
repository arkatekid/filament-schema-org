<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Validation;

use Arkatek\FilamentSchemaOrg\Contracts\HasSchemaOrg;
use Arkatek\FilamentSchemaOrg\Enums\SchemaHealthStatus;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Registry\SchemaRegistry;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\SchemaOrg\BaseType;

class RichResultsValidator
{
    /**
     * @var array<string, list<string>>
     */
    private const FIELD_ALIASES = [
        'author_name' => ['author', 'author.name'],
        'date_published' => ['datePublished'],
        'date_modified' => ['dateModified'],
        'street_address' => ['address.streetAddress', 'address'],
        'address_locality' => ['address.addressLocality', 'address'],
        'price' => ['offers.price', 'offers'],
        'currency' => ['offers.priceCurrency', 'offers'],
        'availability' => ['offers.availability', 'offers'],
        'contact_telephone' => ['contactPoint.telephone', 'contactPoint'],
        'search_url_template' => ['potentialAction.target', 'potentialAction'],
        'opening_hours' => ['openingHours'],
        'area_served' => ['areaServed'],
        'provider_name' => ['provider.name', 'provider'],
        'service_type' => ['serviceType'],
        'price_range' => ['priceRange'],
        'has_map' => ['hasMap'],
        'latitude' => ['geo.latitude', 'geo'],
        'longitude' => ['geo.longitude', 'geo'],
        'questions' => ['mainEntity'],
        'items' => ['itemListElement'],
    ];

    public function __construct(
        protected SchemaRegistry $registry = new SchemaRegistry,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function validatePayload(string $schemaType, array $payload): ValidationResult
    {
        if ($schemaType === 'CustomJsonLd') {
            return $this->validateCustomJsonLd($payload);
        }

        $errors = [];
        $warnings = [];
        $presetClass = $this->registry->get($schemaType);

        if ($presetClass !== null) {
            foreach ($presetClass::requiredFields() as $field) {
                if (! $this->hasFieldValue($payload, $field)) {
                    $label = Str::headline($field);
                    $errors[] = new ValidationIssue(
                        severity: 'error',
                        field: $field,
                        message: "Required field '{$label}' is missing for {$schemaType}.",
                        schemaType: $schemaType,
                    );
                }
            }

            foreach ($presetClass::recommendedFields() as $field) {
                if (! $this->hasFieldValue($payload, $field)) {
                    $label = Str::headline($field);
                    $warnings[] = new ValidationIssue(
                        severity: 'warning',
                        field: $field,
                        message: "Recommended field '{$label}' is missing for {$schemaType}.",
                        schemaType: $schemaType,
                    );
                }
            }
        }

        if ($schemaType === 'FAQPage' && isset($payload['questions']) && is_array($payload['questions'])) {
            $validCount = 0;

            foreach ($payload['questions'] as $item) {
                if (! is_array($item)) {
                    continue;
                }

                $q = $item['question'] ?? $item['name'] ?? null;
                $a = $item['answer'] ?? $item['text'] ?? null;

                if (is_string($q) && trim($q) !== '' && is_string($a) && trim($a) !== '') {
                    $validCount++;
                }
            }

            if ($validCount === 0) {
                $errors[] = new ValidationIssue(
                    severity: 'error',
                    field: 'questions',
                    message: 'FAQPage requires at least one complete question and answer pair.',
                    schemaType: $schemaType,
                );
            }
        }

        if ($schemaType === 'BreadcrumbList' && isset($payload['items']) && is_array($payload['items'])) {
            $validCount = 0;

            foreach ($payload['items'] as $item) {
                if (! is_array($item)) {
                    continue;
                }

                $name = $item['name'] ?? null;

                if (is_string($name) && trim($name) !== '') {
                    $validCount++;
                }
            }

            if ($validCount === 0) {
                $errors[] = new ValidationIssue(
                    severity: 'error',
                    field: 'items',
                    message: 'BreadcrumbList requires at least one item with a label.',
                    schemaType: $schemaType,
                );
            }
        }

        $status = $this->resolveStatus($errors, $warnings);
        $totalChecks = 0;

        if ($presetClass !== null) {
            $totalChecks = count($presetClass::requiredFields()) + count($presetClass::recommendedFields());
        }

        if ($totalChecks > 0) {
            $missingCount = count($errors) + count($warnings);
            $completeness = (int) max(0, min(100, round((($totalChecks - $missingCount) / $totalChecks) * 100)));
        } else {
            $completeness = $errors === [] ? 100 : 0;
        }

        return new ValidationResult(
            status: $status,
            errors: $errors,
            warnings: $warnings,
            schemaType: $schemaType,
            completeness: $completeness,
        );
    }

    public function validateMarkup(SchemaMarkup $markup): ValidationResult
    {
        return $this->validatePayload($markup->schema_type, $markup->payload);
    }

    public function validateModel(Model $model): ValidationResult
    {
        $defaults = $this->resolveModelDefaultSchemas($model);
        $markups = SchemaMarkup::query()
            ->forModel($model)
            ->active()
            ->ordered()
            ->get();

        if ($defaults === [] && $markups->isEmpty()) {
            return new ValidationResult(SchemaHealthStatus::Missing);
        }

        $errors = [];
        $warnings = [];

        foreach ($defaults as $schema) {
            $result = $this->validatePayload($schema->getType(), $schema->toArray());
            array_push($errors, ...$result->errors);
            array_push($warnings, ...$result->warnings);
        }

        foreach ($markups as $markup) {
            $result = $this->validateMarkup($markup);
            array_push($errors, ...$result->errors);
            array_push($warnings, ...$result->warnings);
        }

        return new ValidationResult(
            status: $this->resolveStatus($errors, $warnings),
            errors: $errors,
            warnings: $warnings,
        );
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    protected function validateCustomJsonLd(array $payload): ValidationResult
    {
        $errors = [];
        $warnings = [];

        if (isset($payload['json']) && is_string($payload['json'])) {
            $raw = trim($payload['json']);

            if ($raw === '') {
                $errors[] = new ValidationIssue(
                    severity: 'error',
                    field: 'json',
                    message: 'Custom JSON-LD payload cannot be empty.',
                    schemaType: 'CustomJsonLd',
                );

                return new ValidationResult(SchemaHealthStatus::Error, $errors, $warnings, 'CustomJsonLd');
            }

            $decoded = json_decode($raw, true);

            if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
                $errors[] = new ValidationIssue(
                    severity: 'error',
                    field: 'json',
                    message: 'Custom JSON-LD contains invalid JSON syntax: ' . json_last_error_msg(),
                    schemaType: 'CustomJsonLd',
                );

                return new ValidationResult(SchemaHealthStatus::Error, $errors, $warnings, 'CustomJsonLd');
            }

            $data = $decoded;
        } else {
            if ($payload === []) {
                $errors[] = new ValidationIssue(
                    severity: 'error',
                    field: 'json',
                    message: 'Custom JSON-LD payload cannot be empty.',
                    schemaType: 'CustomJsonLd',
                );

                return new ValidationResult(SchemaHealthStatus::Error, $errors, $warnings, 'CustomJsonLd');
            }

            $data = $payload;
        }

        $type = $data['@type'] ?? null;

        if (! is_string($type) || trim($type) === '') {
            $warnings[] = new ValidationIssue(
                severity: 'warning',
                field: '@type',
                message: 'Recommended field \'@type\' is missing for CustomJsonLd.',
                schemaType: 'CustomJsonLd',
            );
        }

        return new ValidationResult(
            status: $this->resolveStatus($errors, $warnings),
            errors: $errors,
            warnings: $warnings,
            schemaType: 'CustomJsonLd',
        );
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    protected function hasFieldValue(array $payload, string $field): bool
    {
        if ($this->isNonEmptyValue(data_get($payload, $field))) {
            return true;
        }

        foreach (self::FIELD_ALIASES[$field] ?? [] as $alias) {
            if ($this->isNonEmptyValue(data_get($payload, $alias))) {
                return true;
            }
        }

        return false;
    }

    protected function isNonEmptyValue(mixed $value): bool
    {
        if ($value === null) {
            return false;
        }

        if (is_string($value)) {
            return trim($value) !== '';
        }

        if (is_array($value)) {
            return $value !== [];
        }

        return true;
    }

    /**
     * @param  list<ValidationIssue>  $errors
     * @param  list<ValidationIssue>  $warnings
     */
    protected function resolveStatus(array $errors, array $warnings): SchemaHealthStatus
    {
        if ($errors !== []) {
            return SchemaHealthStatus::Error;
        }

        if ($warnings !== []) {
            return SchemaHealthStatus::Warning;
        }

        return SchemaHealthStatus::Valid;
    }

    /**
     * @return array<int, BaseType>
     */
    protected function resolveModelDefaultSchemas(Model $model): array
    {
        if (method_exists($model, 'resolveDefaultSchemaOrg')) {
            /** @var array<int, BaseType> $schemas */
            $schemas = $model->resolveDefaultSchemaOrg();

            return $schemas;
        }

        if ($model instanceof HasSchemaOrg) {
            return $model->defaultSchemaOrg();
        }

        return [];
    }
}

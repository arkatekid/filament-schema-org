<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Validation;

readonly class ValidationIssue
{
    public function __construct(
        public string $severity,
        public string $field,
        public string $message,
        public ?string $schemaType = null,
    ) {}

    /**
     * @return array{severity: string, field: string, message: string, schema_type: string|null}
     */
    public function toArray(): array
    {
        return [
            'severity' => $this->severity,
            'field' => $this->field,
            'message' => $this->message,
            'schema_type' => $this->schemaType,
        ];
    }
}

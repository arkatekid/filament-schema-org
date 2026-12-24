<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Validation;

use Arkatek\FilamentSchemaOrg\Enums\SchemaHealthStatus;

readonly class ValidationResult
{
    /**
     * @param  list<ValidationIssue>  $errors
     * @param  list<ValidationIssue>  $warnings
     */
    public function __construct(
        public SchemaHealthStatus $status,
        public array $errors = [],
        public array $warnings = [],
        public ?string $schemaType = null,
        public int $completeness = 100,
    ) {}

    public function isValid(): bool
    {
        return $this->status === SchemaHealthStatus::Valid;
    }

    public function hasErrors(): bool
    {
        return $this->errors !== [];
    }

    public function hasWarnings(): bool
    {
        return $this->warnings !== [];
    }

    public function errorCount(): int
    {
        return count($this->errors);
    }

    public function warningCount(): int
    {
        return count($this->warnings);
    }

    /**
     * @return list<ValidationIssue>
     */
    public function allIssues(): array
    {
        return [...$this->errors, ...$this->warnings];
    }

    public function summaryLabel(): string
    {
        if ($this->status === SchemaHealthStatus::Missing) {
            return 'Missing';
        }

        if ($this->hasErrors()) {
            $count = $this->errorCount();

            return $count === 1 ? '1 Error' : $count . ' Errors';
        }

        if ($this->hasWarnings()) {
            $count = $this->warningCount();

            return $count === 1 ? '1 Warning' : $count . ' Warnings';
        }

        return 'Valid';
    }

    /**
     * @return array{
     *     status: string,
     *     summary: string,
     *     schema_type: string|null,
     *     completeness: int,
     *     errors: list<array{severity: string, field: string, message: string, schema_type: string|null}>,
     *     warnings: list<array{severity: string, field: string, message: string, schema_type: string|null}>
     * }
     */
    public function toArray(): array
    {
        return [
            'status' => $this->status->value,
            'summary' => $this->summaryLabel(),
            'schema_type' => $this->schemaType,
            'completeness' => $this->completeness,
            'errors' => array_map(fn (ValidationIssue $issue): array => $issue->toArray(), $this->errors),
            'warnings' => array_map(fn (ValidationIssue $issue): array => $issue->toArray(), $this->warnings),
        ];
    }
}

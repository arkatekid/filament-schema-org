<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Tables\Columns;

use Arkatek\FilamentSchemaOrg\Enums\SchemaHealthStatus;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Validation\RichResultsValidator;
use Arkatek\FilamentSchemaOrg\Validation\ValidationIssue;
use Arkatek\FilamentSchemaOrg\Validation\ValidationResult;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Database\Eloquent\Model;

class SchemaHealthColumn extends TextColumn
{
    public static function make(?string $name = 'schema_health'): static
    {
        return parent::make($name ?? 'schema_health');
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Schema Health');
        $this->badge();
        $this->state(fn (Model $record): string => static::resolveValidation($record)->summaryLabel());
        $this->color(fn (Model $record): string => static::resolveValidation($record)->status->getColor());
        $this->tooltip(fn (Model $record): ?string => static::resolveTooltip($record));
        $this->action(
            Action::make('inspect_schema_health')
                ->modalHeading(__('filament-schema-org::schema-org.health.modal_heading'))
                ->modalSubmitAction(false)
                ->modalContent(fn (Model $record): ViewContract => view(
                    'filament-schema-org::components.validator-panel',
                    ['result' => static::resolveValidation($record)],
                )),
        );
    }

    public static function resolveValidation(Model $record): ValidationResult
    {
        $validator = app(RichResultsValidator::class);

        if ($record instanceof SchemaMarkup) {
            return $validator->validateMarkup($record);
        }

        return $validator->validateModel($record);
    }

    public static function resolveTooltip(Model $record): ?string
    {
        $result = static::resolveValidation($record);

        if ($result->status === SchemaHealthStatus::Missing) {
            return __('filament-schema-org::schema-org.health.tooltip_missing');
        }

        if ($result->isValid()) {
            return __('filament-schema-org::schema-org.health.tooltip_valid');
        }

        $messages = array_map(
            fn (ValidationIssue $issue): string => $issue->message,
            $result->allIssues(),
        );

        return implode("\n", $messages);
    }
}

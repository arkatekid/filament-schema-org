<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Widgets;

use Arkatek\FilamentSchemaOrg\Enums\SchemaHealthStatus;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Validation\RichResultsValidator;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Gate;

class SchemaAuditWidget extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        if (Gate::getPolicyFor(SchemaMarkup::class) !== null) {
            return Gate::allows('viewAny', SchemaMarkup::class);
        }

        return true;
    }

    /**
     * @return array{total: int, valid: int, warnings: int, errors: int, inactive: int}
     */
    public static function computeMetrics(): array
    {
        $validator = app(RichResultsValidator::class);
        $markups = SchemaMarkup::query()->get();

        $total = 0;
        $valid = 0;
        $warnings = 0;
        $errors = 0;
        $inactive = 0;

        foreach ($markups as $markup) {
            if (! $markup->is_active) {
                $inactive++;

                continue;
            }

            $total++;
            $result = $validator->validateMarkup($markup);

            match ($result->status) {
                SchemaHealthStatus::Valid => $valid++,
                SchemaHealthStatus::Warning => $warnings++,
                SchemaHealthStatus::Error => $errors++,
                SchemaHealthStatus::Missing => null,
            };
        }

        return [
            'total' => $total,
            'valid' => $valid,
            'warnings' => $warnings,
            'errors' => $errors,
            'inactive' => $inactive,
        ];
    }

    /**
     * @return array<int, Stat>
     */
    protected function getStats(): array
    {
        $metrics = static::computeMetrics();

        return [
            Stat::make('Active Schemas', (string) $metrics['total'])
                ->description($metrics['inactive'] . ' inactive')
                ->color('primary'),
            Stat::make('Valid', (string) $metrics['valid'])
                ->description('Ready for Rich Results')
                ->color('success'),
            Stat::make('Warnings', (string) $metrics['warnings'])
                ->description('Missing recommended fields')
                ->color('warning'),
            Stat::make('Errors', (string) $metrics['errors'])
                ->description('Missing required fields')
                ->color('danger'),
        ];
    }
}

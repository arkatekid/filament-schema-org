<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Widgets;

use Arkatek\FilamentSchemaOrg\Enums\SchemaHealthStatus;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Resources\SchemaMarkupResource;
use Arkatek\FilamentSchemaOrg\Validation\RichResultsValidator;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Gate;
use Throwable;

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

    protected static function resolveResourceUrl(string $tab = 'all'): ?string
    {
        try {
            $panel = filament()->getCurrentPanel();

            if ($panel === null) {
                return null;
            }

            return SchemaMarkupResource::getUrl('index', ['tab' => $tab]);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @return array<int, Stat>
     */
    protected function getStats(): array
    {
        $metrics = static::computeMetrics();
        $healthyRate = $metrics['total'] > 0
            ? (int) round(($metrics['valid'] / $metrics['total']) * 100)
            : 0;
        $indexUrl = static::resolveResourceUrl('all');

        return [
            Stat::make(__('filament-schema-org::schema-org.widget.active_schemas'), (string) $metrics['total'])
                ->description(__('filament-schema-org::schema-org.widget.inactive_count', ['count' => $metrics['inactive']]))
                ->descriptionIcon(Heroicon::OutlinedCodeBracketSquare)
                ->color('primary')
                ->url($indexUrl),
            Stat::make(__('filament-schema-org::schema-org.widget.valid'), (string) $metrics['valid'])
                ->description(__('filament-schema-org::schema-org.widget.valid_desc') . ' (' . __('filament-schema-org::schema-org.widget.health_rate', ['rate' => $healthyRate]) . ')')
                ->descriptionIcon(Heroicon::OutlinedCheckCircle)
                ->color('success')
                ->url($indexUrl),
            Stat::make(__('filament-schema-org::schema-org.widget.warnings'), (string) $metrics['warnings'])
                ->description(__('filament-schema-org::schema-org.widget.warnings_desc'))
                ->descriptionIcon(Heroicon::OutlinedExclamationTriangle)
                ->color('warning')
                ->url($indexUrl),
            Stat::make(__('filament-schema-org::schema-org.widget.errors'), (string) $metrics['errors'])
                ->description(__('filament-schema-org::schema-org.widget.errors_desc'))
                ->descriptionIcon(Heroicon::OutlinedXCircle)
                ->color('danger')
                ->url($indexUrl),
        ];
    }
}

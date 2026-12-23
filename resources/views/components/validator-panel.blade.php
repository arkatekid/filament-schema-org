@php
    /** @var \Arkatek\FilamentSchemaOrg\Validation\ValidationResult|null $result */
    $result = $result ?? null;
@endphp

@if ($result !== null)
    @php
        $statusKey = in_array($result->status->value, ['valid', 'warning', 'error'], true)
            ? $result->status->value
            : 'missing';
    @endphp

    <style>
        .fso-validator {
            border-radius: 0.75rem;
            border: 1px solid #e5e7eb;
            background-color: #f9fafb;
            padding: 1rem;
            font-size: 0.75rem;
            line-height: 1.5;
            color: #374151;
        }
        .dark .fso-validator {
            border-color: rgba(255, 255, 255, 0.1);
            background-color: rgba(255, 255, 255, 0.04);
            color: #e5e7eb;
        }
        .fso-validator__header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        .fso-validator__title {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #4b5563;
        }
        .dark .fso-validator__title {
            color: #d1d5db;
        }
        .fso-validator__badge {
            display: inline-flex;
            align-items: center;
            border-radius: 0.375rem;
            padding: 0.1875rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            line-height: 1.25;
            border: 1px solid transparent;
        }
        .fso-validator__badge--valid {
            background-color: #ecfdf5;
            color: #047857;
            border-color: #a7f3d0;
        }
        .dark .fso-validator__badge--valid {
            background-color: rgba(16, 185, 129, 0.12);
            color: #34d399;
            border-color: rgba(16, 185, 129, 0.25);
        }
        .fso-validator__badge--warning {
            background-color: #fffbeb;
            color: #b45309;
            border-color: #fde68a;
        }
        .dark .fso-validator__badge--warning {
            background-color: rgba(245, 158, 11, 0.12);
            color: #fbbf24;
            border-color: rgba(245, 158, 11, 0.25);
        }
        .fso-validator__badge--error {
            background-color: #fff1f2;
            color: #be123c;
            border-color: #fecdd3;
        }
        .dark .fso-validator__badge--error {
            background-color: rgba(244, 63, 94, 0.12);
            color: #fb7185;
            border-color: rgba(244, 63, 94, 0.25);
        }
        .fso-validator__badge--missing {
            background-color: #f3f4f6;
            color: #4b5563;
            border-color: #d1d5db;
        }
        .dark .fso-validator__badge--missing {
            background-color: rgba(156, 163, 175, 0.12);
            color: #9ca3af;
            border-color: rgba(156, 163, 175, 0.25);
        }
        .fso-validator__ready {
            margin-top: 0.5rem;
            color: #047857;
            font-weight: 500;
        }
        .dark .fso-validator__ready {
            color: #34d399;
        }
        .fso-validator__list {
            margin: 0.5rem 0 0;
            padding: 0;
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }
        .fso-validator__item {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
        }
        .fso-validator__item--error {
            color: #be123c;
        }
        .dark .fso-validator__item--error {
            color: #fb7185;
        }
        .fso-validator__item--warning {
            color: #b45309;
        }
        .dark .fso-validator__item--warning {
            color: #fbbf24;
        }
        .fso-validator__tag {
            font-weight: 700;
            white-space: nowrap;
        }
    </style>

    <div class="fso-validator rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-white/5">
        <div class="fso-validator__header flex items-center justify-between gap-2">
            <span class="fso-validator__title text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">
                {{ __('filament-schema-org::schema-org.validator.title') }}
            </span>
            <span class="fso-validator__badge fso-validator__badge--{{ $statusKey }} inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset">
                {{ $result->summaryLabel() }}
            </span>
        </div>

        @if ($result->isValid())
            <p class="fso-validator__ready mt-2 text-xs text-emerald-700 dark:text-emerald-400">
                {{ __('filament-schema-org::schema-org.validator.ready') }}
            </p>
        @else
            <ul class="fso-validator__list mt-2 space-y-1 text-xs">
                @foreach ($result->errors as $issue)
                    <li class="fso-validator__item fso-validator__item--error flex items-start gap-2 text-rose-700 dark:text-rose-400">
                        <span class="fso-validator__tag font-semibold">{{ __('filament-schema-org::schema-org.validator.error_tag') }}</span>
                        <span>{{ $issue->message }}</span>
                    </li>
                @endforeach

                @foreach ($result->warnings as $issue)
                    <li class="fso-validator__item fso-validator__item--warning flex items-start gap-2 text-amber-700 dark:text-amber-400">
                        <span class="fso-validator__tag font-semibold">{{ __('filament-schema-org::schema-org.validator.warning_tag') }}</span>
                        <span>{{ $issue->message }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endif

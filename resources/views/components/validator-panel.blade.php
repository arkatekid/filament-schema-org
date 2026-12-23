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

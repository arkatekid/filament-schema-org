@php
    /** @var \Arkatek\FilamentSchemaOrg\Validation\ValidationResult|null $result */
    $result = $result ?? null;
@endphp

@if ($result !== null)
    @php
        $badgeClasses = match ($result->status->value) {
            'valid' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-400 dark:ring-emerald-500/20',
            'warning' => 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-400 dark:ring-amber-500/20',
            'error' => 'bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-400 dark:ring-rose-500/20',
            default => 'bg-gray-50 text-gray-700 ring-gray-600/20 dark:bg-gray-500/10 dark:text-gray-400 dark:ring-gray-500/20',
        };
    @endphp

    <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-white/5">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">
                {{ __('filament-schema-org::schema-org.validator.title') }}
            </span>
            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $badgeClasses }}">
                {{ $result->summaryLabel() }}
            </span>
        </div>

        @if ($result->isValid())
            <p class="mt-2 text-xs text-emerald-700 dark:text-emerald-400">
                {{ __('filament-schema-org::schema-org.validator.ready') }}
            </p>
        @else
            <ul class="mt-2 space-y-1 text-xs">
                @foreach ($result->errors as $issue)
                    <li class="flex items-start gap-2 text-rose-700 dark:text-rose-400">
                        <span class="font-semibold">{{ __('filament-schema-org::schema-org.validator.error_tag') }}</span>
                        <span>{{ $issue->message }}</span>
                    </li>
                @endforeach

                @foreach ($result->warnings as $issue)
                    <li class="flex items-start gap-2 text-amber-700 dark:text-amber-400">
                        <span class="font-semibold">{{ __('filament-schema-org::schema-org.validator.warning_tag') }}</span>
                        <span>{{ $issue->message }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endif

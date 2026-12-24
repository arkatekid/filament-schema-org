@php
    /** @var \Arkatek\FilamentSchemaOrg\Validation\ValidationResult|null $result */
    $result = $result ?? null;
@endphp

@if ($result !== null)
    @php
        $statusKey = in_array($result->status->value, ['valid', 'warning', 'error'], true)
            ? $result->status->value
            : 'missing';
        $completeness = max(0, min(100, (int) ($result->completeness ?? 100)));
    @endphp

    <div
        x-data="{
            focusField(field) {
                if (!field) return;
                const scope = $el.closest('[data-repeater-item]') || $el.closest('form') || document;
                const target = scope.querySelector(`[name$='[${field}]'], [name$='.${field}'], [id$='.${field}'], [id$='_${field}']`);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    setTimeout(() => target.focus({ preventScroll: true }), 180);
                }
            }
        }"
        class="fso-validator rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-white/5"
    >
        <div class="fso-validator__header flex items-center justify-between gap-2">
            <span class="fso-validator__title text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">
                {{ __('filament-schema-org::schema-org.validator.title') }}
            </span>
            <span class="fso-validator__badge fso-validator__badge--{{ $statusKey }} inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset">
                {{ $result->summaryLabel() }}
            </span>
        </div>

        <div class="fso-validator__progress-wrap">
            <div class="fso-validator__progress-meta">
                <span>{{ __('filament-schema-org::schema-org.validator.completeness', ['percent' => $completeness]) }}</span>
                <span>{{ $completeness }}%</span>
            </div>
            <div class="fso-validator__progress-track">
                <div class="fso-validator__progress-bar fso-validator__progress-bar--{{ $statusKey }}" style="width: {{ $completeness }}%"></div>
            </div>
        </div>

        @if ($result->isValid())
            <p class="fso-validator__ready mt-2 text-xs text-emerald-700 dark:text-emerald-400">
                {{ __('filament-schema-org::schema-org.validator.ready') }}
            </p>
        @else
            <ul class="fso-validator__list mt-2 space-y-1 text-xs">
                @foreach ($result->errors as $issue)
                    <li
                        role="button"
                        tabindex="0"
                        data-focus-field="{{ $issue->field }}"
                        x-on:click="focusField('{{ $issue->field }}')"
                        x-on:keydown.enter="focusField('{{ $issue->field }}')"
                        class="fso-validator__item fso-validator__item--error fso-validator__item--clickable flex items-start gap-2 text-rose-700 dark:text-rose-400"
                        title="{{ __('filament-schema-org::schema-org.validator.click_to_focus') }}"
                    >
                        <span class="fso-validator__tag font-semibold">{{ __('filament-schema-org::schema-org.validator.error_tag') }}</span>
                        <span>{{ $issue->message }}</span>
                    </li>
                @endforeach

                @foreach ($result->warnings as $issue)
                    <li
                        role="button"
                        tabindex="0"
                        data-focus-field="{{ $issue->field }}"
                        x-on:click="focusField('{{ $issue->field }}')"
                        x-on:keydown.enter="focusField('{{ $issue->field }}')"
                        class="fso-validator__item fso-validator__item--warning fso-validator__item--clickable flex items-start gap-2 text-amber-700 dark:text-amber-400"
                        title="{{ __('filament-schema-org::schema-org.validator.click_to_focus') }}"
                    >
                        <span class="fso-validator__tag font-semibold">{{ __('filament-schema-org::schema-org.validator.warning_tag') }}</span>
                        <span>{{ $issue->message }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endif

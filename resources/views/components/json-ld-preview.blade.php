@php
    $json = $json ?? '{}';
    $richResultsUrl = $richResultsUrl ?? 'https://search.google.com/test/rich-results';
@endphp

<div
    x-data="{
        copied: false,
        copy() {
            navigator.clipboard.writeText($refs.jsonCode.innerText);
            this.copied = true;
            setTimeout(() => this.copied = false, 2000);
        }
    }"
    class="fso-preview rounded-lg border border-gray-200 bg-gray-950 text-gray-100 dark:border-white/10"
>
    <div class="fso-preview__bar flex flex-wrap items-center justify-between gap-2 border-b border-white/10 px-4 py-2">
        <span class="fso-preview__title text-xs font-semibold uppercase tracking-wide text-gray-300">
            {{ __('filament-schema-org::schema-org.preview.title') }}
        </span>

        <div class="fso-preview__actions flex items-center gap-2">
            <button
                type="button"
                x-on:click="copy()"
                class="fso-preview__btn inline-flex items-center rounded-md bg-white/10 px-2.5 py-1 text-xs font-medium text-white transition hover:bg-white/20"
            >
                <span x-show="!copied">{{ __('filament-schema-org::schema-org.preview.copy') }}</span>
                <span x-show="copied" x-cloak>{{ __('filament-schema-org::schema-org.preview.copied') }}</span>
            </button>

            <a
                href="{{ $richResultsUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="fso-preview__btn fso-preview__btn--primary inline-flex items-center rounded-md bg-primary-600 px-2.5 py-1 text-xs font-medium text-white transition hover:bg-primary-500"
            >
                {{ __('filament-schema-org::schema-org.preview.google_test') }}
            </a>
        </div>
    </div>

    <pre class="fso-preview__pre max-h-80 overflow-x-auto p-4 font-mono text-xs leading-relaxed"><code x-ref="jsonCode">{{ $json }}</code></pre>
</div>

@php
    $json = $json ?? '{}';
    $richResultsUrl = $richResultsUrl ?? 'https://search.google.com/test/rich-results';
@endphp

<style>
    .fso-preview {
        overflow: hidden;
        border-radius: 0.75rem;
        border: 1px solid #1f2937;
        background-color: #0b0f19;
        color: #e5e7eb;
    }
    .dark .fso-preview {
        border-color: rgba(255, 255, 255, 0.12);
        background-color: #09090b;
    }
    .fso-preview__bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        background-color: rgba(255, 255, 255, 0.03);
        padding: 0.625rem 1rem;
    }
    .fso-preview__title {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #d1d5db;
    }
    .fso-preview__actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .fso-preview__btn {
        display: inline-flex;
        align-items: center;
        border-radius: 0.375rem;
        border: 1px solid rgba(255, 255, 255, 0.14);
        background-color: rgba(255, 255, 255, 0.08);
        padding: 0.3125rem 0.625rem;
        font-size: 0.75rem;
        font-weight: 600;
        line-height: 1.25;
        color: #f9fafb;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 150ms ease;
    }
    .fso-preview__btn:hover {
        background-color: rgba(255, 255, 255, 0.16);
    }
    .fso-preview__btn--primary {
        border-color: transparent;
        background-color: #d97706;
        color: #ffffff;
    }
    .fso-preview__btn--primary:hover {
        background-color: #f59e0b;
    }
    .fso-preview__pre {
        margin: 0;
        max-height: 20rem;
        overflow-x: auto;
        padding: 1rem;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        font-size: 0.75rem;
        line-height: 1.6;
        color: #a7f3d0;
    }
</style>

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

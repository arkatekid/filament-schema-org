@php
    $json = $json ?? '{}';
    $fullPageJson = $fullPageJson ?? null;
    $graphInspection = $graphInspection ?? null;
    $serpPreview = $serpPreview ?? null;
    $richResultsUrl = $richResultsUrl ?? 'https://search.google.com/test/rich-results';
    $hasFullPage = is_string($fullPageJson) && trim($fullPageJson) !== '';
    $hasGraph = is_array($graphInspection) && ! empty($graphInspection['nodes']);
    $hasSerp = is_array($serpPreview) && ! empty($serpPreview['title']);
@endphp

<div
    x-data="{
        tab: 'entity',
        copied: false,
        copy() {
            const target = this.tab === 'full' && $refs.fullJsonCode ? $refs.fullJsonCode : $refs.jsonCode;
            if (!target) return;
            navigator.clipboard.writeText(target.innerText);
            this.copied = true;
            setTimeout(() => this.copied = false, 2000);
        }
    }"
    class="fso-preview rounded-lg border border-gray-200 bg-gray-950 text-gray-100 dark:border-white/10"
>
    <div class="fso-preview__bar flex flex-wrap items-center justify-between gap-2 border-b border-white/10 px-4 py-2">
        <div class="fso-studio-tabs" role="tablist">
            <button
                type="button"
                role="tab"
                x-on:click="tab = 'entity'"
                x-bind:class="tab === 'entity' ? 'fso-studio-tab fso-studio-tab--active' : 'fso-studio-tab'"
                class="fso-studio-tab fso-studio-tab--active"
            >
                {{ __('filament-schema-org::schema-org.studio.tab_entity') }}
            </button>

            @if ($hasFullPage)
                <button
                    type="button"
                    role="tab"
                    x-on:click="tab = 'full'"
                    x-bind:class="tab === 'full' ? 'fso-studio-tab fso-studio-tab--active' : 'fso-studio-tab'"
                    class="fso-studio-tab"
                >
                    {{ __('filament-schema-org::schema-org.studio.tab_full_graph') }}
                </button>
            @endif

            @if ($hasSerp)
                <button
                    type="button"
                    role="tab"
                    x-on:click="tab = 'serp'"
                    x-bind:class="tab === 'serp' ? 'fso-studio-tab fso-studio-tab--active' : 'fso-studio-tab'"
                    class="fso-studio-tab"
                >
                    {{ __('filament-schema-org::schema-org.studio.tab_serp') }}
                </button>
            @endif

            @if ($hasGraph)
                <button
                    type="button"
                    role="tab"
                    x-on:click="tab = 'graph'"
                    x-bind:class="tab === 'graph' ? 'fso-studio-tab fso-studio-tab--active' : 'fso-studio-tab'"
                    class="fso-studio-tab"
                >
                    {{ __('filament-schema-org::schema-org.studio.tab_inspector') }}
                    @if (! empty($graphInspection['broken_references']))
                        <span class="fso-graph__badge-error">{{ count($graphInspection['broken_references']) }}</span>
                    @endif
                </button>
            @endif
        </div>

        <div class="fso-preview__actions flex items-center gap-2">
            <button
                type="button"
                x-show="tab === 'entity' || tab === 'full'"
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

    <div x-show="tab === 'entity'">
        <pre class="fso-preview__pre max-h-80 overflow-x-auto p-4 font-mono text-xs leading-relaxed"><code x-ref="jsonCode">{{ $json }}</code></pre>
    </div>

    @if ($hasFullPage)
        <div x-show="tab === 'full'" x-cloak>
            <pre class="fso-preview__pre max-h-80 overflow-x-auto p-4 font-mono text-xs leading-relaxed"><code x-ref="fullJsonCode">{{ $fullPageJson }}</code></pre>
        </div>
    @endif

    @if ($hasSerp)
        <div x-show="tab === 'serp'" x-cloak class="fso-serp">
            <div class="fso-serp__card">
                <div class="fso-serp__url">{{ $serpPreview['url'] ?? 'https://example.com' }}</div>
                <div class="fso-serp__title">{{ $serpPreview['title'] }}</div>
                @if (! empty($serpPreview['description']))
                    <div class="fso-serp__desc">{{ $serpPreview['description'] }}</div>
                @endif
                @if (! empty($serpPreview['meta']))
                    <div class="fso-serp__meta">{{ $serpPreview['meta'] }}</div>
                @endif
                @if (! empty($serpPreview['faqs']))
                    <div class="fso-serp__faqs">
                        @foreach (array_slice($serpPreview['faqs'], 0, 3) as $faq)
                            <div class="fso-serp__faq-item">
                                <div class="fso-serp__faq-q">{{ $faq['question'] }}</div>
                                <div class="fso-serp__faq-a">{{ $faq['answer'] }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif

    @if ($hasGraph)
        <div x-show="tab === 'graph'" x-cloak class="fso-graph">
            @if (! empty($graphInspection['broken_references']))
                <div class="fso-graph__alert">
                    <strong>{{ __('filament-schema-org::schema-org.studio.broken_refs_title') }}:</strong>
                    @foreach ($graphInspection['broken_references'] as $broken)
                        <div>{{ $broken['source_type'] }} → <code>{{ $broken['property'] }}</code> → <code>{{ $broken['target_id'] }}</code></div>
                    @endforeach
                </div>
            @endif

            <div class="fso-graph__grid">
                @foreach ($graphInspection['nodes'] as $node)
                    <div class="fso-graph__node">
                        <div class="fso-graph__node-head">
                            <span class="fso-graph__type">{{ $node['type'] }}</span>
                            <span class="fso-graph__incoming">{{ $node['incoming_count'] }} in</span>
                        </div>
                        <div class="fso-graph__label">{{ $node['label'] }}</div>
                        @if ($node['id'] !== null)
                            <div class="fso-graph__id">{{ $node['id'] }}</div>
                        @endif
                        @if (! empty($node['outgoing']))
                            <div class="fso-graph__links">
                                @foreach ($node['outgoing'] as $edge)
                                    <div class="fso-graph__edge {{ $edge['resolved'] ? '' : 'fso-graph__edge--broken' }}">
                                        <span>{{ $edge['property'] }}</span> → <code>{{ $edge['target_id'] }}</code>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

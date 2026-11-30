@php($capabilities = $cmsSections->get('capabilities'))
            @if (!$capabilities || $capabilities->is_visible)
            <section class="capabilities-section" id="capabilities" aria-label="Our capabilities" style="order: {{ $capabilities?->sort_order ?? 20 }}">
                <div class="site-container capabilities-heading">
                    @php($capabilitiesLevel = in_array($capabilities?->heading_level, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? $capabilities->heading_level : 'p')
                    <{{ $capabilitiesLevel }} class="eyebrow">{{ $capabilities?->heading ?? 'INDEPENDENT THINKING. CONNECTED EXECUTION.' }}</{{ $capabilitiesLevel }}>
                </div>
                <div class="ticker-window">
                    <div class="ticker-track" data-ticker>
                        @php($capabilityItems = $cmsItems->get('capability', collect())->isNotEmpty() ? $cmsItems->get('capability') : collect($capabilities?->blocks ?? ['Digital marketing', 'Performance marketing', 'Website design', 'Website development']))
                        @foreach ([false, true] as $hiddenCopy)
                            <ul class="ticker-group" @if ($hiddenCopy) aria-hidden="true" @endif>
                                @foreach ($capabilityItems as $item)<li>{{ is_string($item) ? $item : ($item->title ?? ($item['label'] ?? '')) }}</li>@endforeach
                            </ul>
                        @endforeach
                    </div>
                </div>
            </section>
            @endif

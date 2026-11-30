@if (!($cmsSections->has('services') && !$cmsSections->get('services')->is_visible))
            <section class="section services-section" id="services" aria-labelledby="services-title" style="order: {{ $cmsSections->get('services')?->sort_order ?? 40 }}">
                <div class="site-container">
                    <div class="section-heading" data-reveal>
                        <p class="eyebrow">{{ $cmsSections->get('services')?->eyebrow ?? 'OUR SERVICES' }}</p>
                        @php($servicesLevel = in_array($cmsSections->get('services')?->heading_level, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? $cmsSections->get('services')->heading_level : 'h2')
                        <{{ $servicesLevel }} id="services-title">{{ $cmsSections->get('services')?->heading ?? 'Everything your business needs to be found, trusted and chosen online.' }}</{{ $servicesLevel }}>
                        <div class="section-lead">{!! $cmsSections->get('services')?->body ?? 'Pick one service or bring several together. Our team plans them around your goals so each piece supports the next.' !!}</div>
                    </div>

                    <div class="services-grid">
                        @foreach (($cmsItems->get('service') ?? collect()) as $block)
                            <article class="service-card {{ $loop->odd ? 'service-card-blue' : 'service-card-gold' }}" data-reveal>
                                <span class="service-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="service-icon" aria-hidden="true">{{ ['✦', '◇', '⌘', '✳'][$loop->index % 4] }}</span>
                                @php($serviceLevel = in_array($block->heading_level, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? $block->heading_level : 'h3')
                                <{{ $serviceLevel }}>{{ $block->title }}</{{ $serviceLevel }}>
                                <div>{!! $block->body !!}</div>
                                @if (!empty($block->details['items']))<ul>@foreach ($block->details['items'] as $item)<li>{{ $item }}</li>@endforeach</ul>@endif
                            </article>
                        @endforeach
                    </div>

                    <div class="section-prompt" data-reveal>
                        <p>Not sure which service fits? Tell us about your business and we will suggest a starting point.</p>
                        <a class="text-link" href="{{ $cmsSections->get('services')?->button_url ?? '#contact' }}">{{ $cmsSections->get('services')?->button_label ?? 'Talk to our team' }} <span aria-hidden="true">↗</span></a>
                    </div>
                </div>
            </section>
            @endif

@if (!($cmsSections->has('why-us') && !$cmsSections->get('why-us')->is_visible))
            <section class="section why-section" id="why-us" aria-labelledby="why-title" style="order: {{ $cmsSections->get('why-us')?->sort_order ?? 50 }}">
                <div class="site-container why-layout">
                    <div class="why-intro" data-reveal>
                        <p class="eyebrow eyebrow-light">{{ $cmsSections->get('why-us')?->eyebrow ?? 'WHY WORK WITH US' }}</p>
                        @php($whyLevel = in_array($cmsSections->get('why-us')?->heading_level, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? $cmsSections->get('why-us')->heading_level : 'h2')
                        <{{ $whyLevel }} id="why-title">{{ $cmsSections->get('why-us')?->heading ?? 'Work directly with the people building your growth.' }}</{{ $whyLevel }}>
                        <div>{!! $cmsSections->get('why-us')?->body ?? 'Handing your online presence to a large, impersonal organisation can feel like talking to a ticket queue. With our team, you know who is working on your project and you can reach them. Your business is not one account among hundreds. It is the project our team is working on.' !!}</div>
                        <a class="button button-accent" href="{{ $cmsSections->get('why-us')?->button_url ?? '#contact' }}">{{ $cmsSections->get('why-us')?->button_label ?? 'Work with our team' }} <span aria-hidden="true">↗</span></a>
                    </div>
                    <div class="why-grid">
                        @foreach (($cmsItems->get('why_us') ?? collect()) as $block)
                            <article class="why-card" data-reveal><span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>@php($itemLevel = in_array($block->heading_level, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? $block->heading_level : 'h3')<{{ $itemLevel }}>{{ $block->title }}</{{ $itemLevel }}><div>{!! $block->body !!}</div></article>
                        @endforeach
                    </div>
                </div>
            </section>
            @endif

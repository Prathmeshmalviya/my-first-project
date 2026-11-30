@if (!($cmsSections->has('faqs') && !$cmsSections->get('faqs')->is_visible))
            <section class="section faq-section" id="faqs" aria-labelledby="faq-title" style="order: {{ $cmsSections->get('faqs')?->sort_order ?? 70 }}">
                <div class="site-container faq-layout">
                    <div class="faq-intro" data-reveal>
                        <p class="eyebrow">{{ $cmsSections->get('faqs')?->eyebrow ?? 'GOOD TO KNOW' }}</p>
                        @php($faqsLevel = in_array($cmsSections->get('faqs')?->heading_level, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? $cmsSections->get('faqs')->heading_level : 'h2')
                        <{{ $faqsLevel }} id="faq-title">{{ $cmsSections->get('faqs')?->heading ?? 'Questions we hear often.' }}</{{ $faqsLevel }}>
                        <div>{!! $cmsSections->get('faqs')?->body ?? 'A few helpful answers before we get started.' !!}</div>
                        <a class="text-link" href="#contact">Still have a question? Talk to us <span aria-hidden="true">↗</span></a>
                    </div>
                    <div class="faq-list" data-reveal>
                        @foreach (($cmsItems->get('faq') ?? collect()) as $block)
                            <details><summary>{{ $block->title }}</summary><div>{!! $block->body !!}</div></details>
                        @endforeach
                    </div>
                </div>
            </section>
            @endif

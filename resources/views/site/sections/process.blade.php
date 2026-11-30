@if (!($cmsSections->has('process') && !$cmsSections->get('process')->is_visible))
            <section class="section process-section" id="process" aria-labelledby="process-title" style="order: {{ $cmsSections->get('process')?->sort_order ?? 60 }}">
                <div class="site-container">
                    <div class="section-heading" data-reveal>
                        <p class="eyebrow">{{ $cmsSections->get('process')?->eyebrow ?? 'OUR PROCESS' }}</p>
                        @php($processLevel = in_array($cmsSections->get('process')?->heading_level, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? $cmsSections->get('process')->heading_level : 'h2')
                        <{{ $processLevel }} id="process-title">{{ $cmsSections->get('process')?->heading ?? 'A clear path from first conversation to ongoing growth.' }}</{{ $processLevel }}>
                        <div class="section-lead">{!! $cmsSections->get('process')?->body ?? 'We keep every project simple to follow. You always know what is happening, what comes next and what we need from you.' !!}</div>
                    </div>

                    <ol class="process-list">
                        @foreach (($cmsItems->get('process_step') ?? collect()) as $block)
                            <li class="process-step" data-process-step data-reveal><span class="process-count">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><div>@php($itemLevel = in_array($block->heading_level, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? $block->heading_level : 'h3')<{{ $itemLevel }}>{{ $block->title }}</{{ $itemLevel }}><div>{!! $block->body !!}</div></div></li>
                        @endforeach
                    </ol>
                    <div class="section-prompt process-prompt" data-reveal><p>Ready to begin with step one?</p><a class="text-link" href="{{ $cmsSections->get('process')?->button_url ?? '#contact' }}">{{ $cmsSections->get('process')?->button_label ?? 'Book a discovery conversation' }} <span aria-hidden="true">↗</span></a></div>
                </div>
            </section>
            @endif

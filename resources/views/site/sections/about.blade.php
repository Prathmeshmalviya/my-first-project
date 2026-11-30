@if (!($cmsSections->has('about') && !$cmsSections->get('about')->is_visible))
            <section class="section about-section" id="about" aria-labelledby="about-title" style="order: {{ $cmsSections->get('about')?->sort_order ?? 30 }}">
                <div class="site-container">
                    <div class="section-heading section-heading-wide" data-reveal>
                        <p class="eyebrow">{{ $cmsSections->get('about')?->eyebrow ?? 'ABOUT G2G DIGITAL SERVICES' }}</p>
                        @php($aboutLevel = in_array($cmsSections->get('about')?->heading_level, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? $cmsSections->get('about')->heading_level : 'h2')
                        <{{ $aboutLevel }} id="about-title">{{ $cmsSections->get('about')?->heading ?? 'A team, not a faceless organisation.' }}</{{ $aboutLevel }}>
                        <div class="section-lead">{!! $cmsSections->get('about')?->body ?? 'G2G Tech Hub is a team of digital professionals offering digital marketing, website design and website development. We bring together creative thinking, technical skill and marketing strategy to help your business strengthen its online presence and reach its growth goals.' !!}</div>
                    </div>

                    <div class="story-grid">
                        @foreach (($cmsItems->get('about_story') ?? collect()) as $block)
                            <article class="story-card {{ $loop->first ? 'story-card-dark' : 'story-card-light' }}" data-reveal>
                                <span class="card-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ $loop->first ? 'OUR STORY' : 'HOW WE WORK' }}</span>
                                @php($storyLevel = in_array($block->heading_level, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? $block->heading_level : 'h3')
                                <{{ $storyLevel }}>{{ $block->title }}</{{ $storyLevel }}><div>{!! $block->body !!}</div>
                            </article>
                        @endforeach
                    </div>

                    <div class="pillar-grid">
                        @foreach (($cmsItems->get('about_pillar') ?? collect()) as $pillar)
                            <article class="pillar-card" data-reveal>
                                <span class="pillar-symbol" aria-hidden="true">{{ ['↗', '◉', '✳'][$loop->index % 3] }}</span>
                                @php($pillarLevel = in_array($pillar->heading_level, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? $pillar->heading_level : 'h3')
                                <{{ $pillarLevel }}>{{ $pillar->title }}</{{ $pillarLevel }}><div>{!! $pillar->body !!}</div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
            @endif

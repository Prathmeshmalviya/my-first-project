@php($hero = $cmsSections->get('hero'))
            @if (!$hero || $hero->is_visible)
            <section class="hero-section" id="home" aria-labelledby="hero-title" style="order: {{ $hero?->sort_order ?? 10 }}">
                <div class="hero-glow hero-glow-one" aria-hidden="true"></div>
                <div class="hero-glow hero-glow-two" aria-hidden="true"></div>
                <div class="site-container hero-grid">
                    <div class="hero-copy" data-reveal>
                        <p class="eyebrow eyebrow-light">{{ $hero?->eyebrow ?? 'GOREGAON TO GLOBAL - MUMBAI BASED' }}</p>
                        @php($heroLevel = in_array($hero?->heading_level, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? $hero->heading_level : 'h1')
                        <{{ $heroLevel }} id="hero-title">{{ $hero?->heading ?? 'Your business, grown online by a team that works with you.' }}</{{ $heroLevel }}>
                        <div class="hero-description">{!! $hero?->body ?? 'From Goregaon to Global, we are a team of digital professionals who help businesses grow through smart digital marketing and effective website solutions. You work directly with the people doing the work.' !!}</div>
                        <div class="button-row">
                            <a class="button button-accent" href="{{ $hero?->button_url ?? '#contact' }}">{{ $hero?->button_label ?? 'Start a conversation' }} <span aria-hidden="true">↗</span></a>
                            <a class="button button-outline" href="{{ $hero?->secondary_button_url ?? '#services' }}">{{ $hero?->secondary_button_label ?? 'See what we do' }} <span aria-hidden="true">↓</span></a>
                        </div>
                        <p class="hero-location"><span class="location-dot" aria-hidden="true"></span> Goregaon, Mumbai</p>
                    </div>

                    <div class="hero-art" aria-hidden="true" data-reveal>
                        <div class="hero-orbit orbit-one"></div>
                        <div class="hero-orbit orbit-two"></div>
                        <div class="hero-orbit orbit-three"></div>
                        <div class="hero-art-center">
                            <span class="hero-art-mark">G2G</span>
                            <span class="hero-art-caption">GOREGAON <span>↗</span> GLOBAL</span>
                        </div>
                        <span class="hero-art-label hero-label-top">DIGITAL MARKETING</span>
                        <span class="hero-art-label hero-label-side">WEBSITE DESIGN</span>
                        <span class="hero-art-label hero-label-bottom">DEVELOPMENT</span>
                        <span class="hero-art-spark spark-one"></span>
                        <span class="hero-art-spark spark-two"></span>
                    </div>
                </div>
                <a class="hero-scroll" href="#capabilities" aria-label="Capabilities"><span aria-hidden="true"></span></a>
            </section>
            @endif

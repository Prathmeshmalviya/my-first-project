<header class="site-header" data-site-header>
            <div class="site-container site-header-inner">
                <a class="site-brand" href="#home" aria-label="G2G Tech Hub home">
                    <img src="{{ asset('storage/uploads/branding/g2g-wh-logo.png') }}" alt="G2G Tech Hub" width="220" height="66">
                </a>

                <nav class="desktop-nav" aria-label="Main navigation">
                    @forelse (($menus->get('primary')?->is_visible ? $menus->get('primary')->items : collect()) as $menuItem)
                        <a href="{{ $menuItem->url }}" @if ($menuItem->opens_new_tab) target="_blank" rel="noopener noreferrer" @endif>{{ $menuItem->label }}</a>
                    @empty
                        @if (!$menus->has('primary'))
                        <a href="#home">Home</a><a href="#about">About</a><a href="#services">Services</a><a href="#why-us">Why us</a><a href="#process">Process</a><a href="#faqs">FAQs</a><a href="#contact">Contact</a>
                        @endif
                    @endforelse
                </nav>

                <a class="button button-small header-cta" href="{{ $hero?->button_url ?? '#contact' }}">{{ $hero?->button_label ?? 'Start a conversation' }} <span aria-hidden="true">↗</span></a>

                <details class="mobile-nav">
                    <summary aria-label="Open navigation menu"><span></span><span></span><span></span></summary>
                    <nav aria-label="Mobile navigation">
                        @forelse (($menus->get('primary')?->is_visible ? $menus->get('primary')->items : collect()) as $menuItem)
                            <a href="{{ $menuItem->url }}" @if ($menuItem->opens_new_tab) target="_blank" rel="noopener noreferrer" @endif>{{ $menuItem->label }}</a>
                        @empty
                            @if (!$menus->has('primary'))
                            <a href="#home">Home</a><a href="#about">About</a><a href="#services">Services</a><a href="#why-us">Why us</a><a href="#process">Process</a><a href="#faqs">FAQs</a><a href="#contact">Contact</a>
                            @endif
                        @endforelse
                    </nav>
                </details>
            </div>
        </header>

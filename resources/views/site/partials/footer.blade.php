@if (!($cmsSections->has('footer') && !$cmsSections->get('footer')->is_visible))
        <footer class="site-footer">
            <div class="site-container footer-main">
                <div class="footer-brand">
                    <a class="footer-wordmark" href="#home">G2G Tech Hub</a>
                    <div>{!! $cmsSections->get('footer')?->body ?? 'G2G Tech Hub. Goregaon to Global. A team of digital professionals helping businesses grow online.' !!}</div>
                </div>
                <div class="footer-links"><h2>Explore</h2>
                    @forelse (($menus->get('footer')?->is_visible ? $menus->get('footer')->items : collect()) as $menuItem)
                        <a href="{{ $menuItem->url }}" @if ($menuItem->opens_new_tab) target="_blank" rel="noopener noreferrer" @endif>{{ $menuItem->label }}</a>
                    @empty
                        @if (!$menus->has('footer'))
                        <a href="#about">About</a><a href="#services">Services</a><a href="#why-us">Why us</a><a href="#process">Process</a><a href="#faqs">FAQs</a><a href="#contact">Contact</a>
                        @endif
                    @endforelse
                </div>
                <div class="footer-links"><h2>Get in touch</h2><p>Goregaon, Mumbai</p><a href="{{ $hero?->button_url ?? '#contact' }}">{{ $hero?->button_label ?? 'Start a conversation' }} <span aria-hidden="true">↗</span></a></div>
            </div>
            <div class="site-container footer-bottom"><p>© 2026 G2G Tech Hub. All rights reserved.</p><a href="#home">Back to top ↑</a><p>GOREGAON <span aria-hidden="true">•</span> GLOBAL</p></div>
        </footer>
        @endif

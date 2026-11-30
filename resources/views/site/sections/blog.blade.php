@if (!($cmsSections->has('blog') && !$cmsSections->get('blog')->is_visible))
            <section class="section blog-section" id="blog" aria-labelledby="blog-title" style="order: {{ $cmsSections->get('blog')?->sort_order ?? 80 }}">
                <div class="site-container">
                    <div class="blog-heading" data-reveal>
                        <div><p class="eyebrow">{{ $cmsSections->get('blog')?->eyebrow ?? 'BLOG' }}</p>@php($blogLevel = in_array($cmsSections->get('blog')?->heading_level, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? $cmsSections->get('blog')->heading_level : 'h2')<{{ $blogLevel }} id="blog-title">{{ $cmsSections->get('blog')?->heading ?? 'Latest blog posts.' }}</{{ $blogLevel }}></div>
                    </div>
                    <div class="blog-placeholder" data-reveal>
                        <span class="blog-placeholder-mark" aria-hidden="true">G2G</span>
                        <div>{!! $cmsSections->get('blog')?->body ?? 'New articles will appear here when available.' !!}</div>
                    </div>
                </div>
            </section>
            @endif

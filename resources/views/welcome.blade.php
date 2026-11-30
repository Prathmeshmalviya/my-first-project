<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#041E42">
        <meta name="description" content="From Goregaon to Global, we are a team of digital professionals who help businesses grow through smart digital marketing and effective website solutions. You work directly with the people doing the work.">

        <title>G2G Tech Hub | Goregaon to Global</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="site-body">
        <a class="skip-link" href="#main-content">Skip to content</a>

        <header class="site-header" data-site-header>
            <div class="site-container site-header-inner">
                <a class="site-brand" href="#home" aria-label="G2G Tech Hub home">
                    <img src="{{ asset('storage/uploads/branding/g2g-wh-logo.png') }}" alt="G2G Tech Hub" width="220" height="66">
                </a>

                <nav class="desktop-nav" aria-label="Main navigation">
                    <a href="#home">Home</a>
                    <a href="#about">About</a>
                    <a href="#services">Services</a>
                    <a href="#why-us">Why us</a>
                    <a href="#process">Process</a>
                    <a href="#faqs">FAQs</a>
                    <a href="#contact">Contact</a>
                </nav>

                <a class="button button-small header-cta" href="#contact">Start a conversation <span aria-hidden="true">↗</span></a>

                <details class="mobile-nav">
                    <summary aria-label="Open navigation menu"><span></span><span></span><span></span></summary>
                    <nav aria-label="Mobile navigation">
                        <a href="#home">Home</a>
                        <a href="#about">About</a>
                        <a href="#services">Services</a>
                        <a href="#why-us">Why us</a>
                        <a href="#process">Process</a>
                        <a href="#faqs">FAQs</a>
                        <a href="#contact">Contact</a>
                    </nav>
                </details>
            </div>
        </header>

        <main id="main-content">
            <section class="hero-section" id="home" aria-labelledby="hero-title">
                <div class="hero-glow hero-glow-one" aria-hidden="true"></div>
                <div class="hero-glow hero-glow-two" aria-hidden="true"></div>
                <div class="site-container hero-grid">
                    <div class="hero-copy" data-reveal>
                        <p class="eyebrow eyebrow-light">GOREGAON TO GLOBAL - MUMBAI BASED</p>
                        <h1 id="hero-title">Your business, grown online by a team that works with you.</h1>
                        <p class="hero-description">From Goregaon to Global, we are a team of digital professionals who help businesses grow through smart digital marketing and effective website solutions. You work directly with the people doing the work.</p>
                        <div class="button-row">
                            <a class="button button-accent" href="#contact">Start a conversation <span aria-hidden="true">↗</span></a>
                            <a class="button button-outline" href="#services">See what we do <span aria-hidden="true">↓</span></a>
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

            <section class="capabilities-section" id="capabilities" aria-label="Our capabilities">
                <div class="site-container capabilities-heading">
                    <p class="eyebrow">INDEPENDENT THINKING. CONNECTED EXECUTION.</p>
                </div>
                <div class="ticker-window">
                    <div class="ticker-track" data-ticker>
                        <ul class="ticker-group">
                            <li>Digital marketing</li><li>Performance marketing</li><li>Website design</li><li>Website development</li>
                        </ul>
                        <ul class="ticker-group" aria-hidden="true">
                            <li>Digital marketing</li><li>Performance marketing</li><li>Website design</li><li>Website development</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section class="section about-section" id="about" aria-labelledby="about-title">
                <div class="site-container">
                    <div class="section-heading section-heading-wide" data-reveal>
                        <p class="eyebrow">ABOUT G2G DIGITAL SERVICES</p>
                        <h2 id="about-title">A team, not a faceless organisation.</h2>
                        <p class="section-lead">G2G Tech Hub is a team of digital professionals offering digital marketing, website design and website development. We bring together creative thinking, technical skill and marketing strategy to help your business strengthen its online presence and reach its growth goals.</p>
                    </div>

                    <div class="story-grid">
                        <article class="story-card story-card-dark" data-reveal>
                            <span class="card-index">01 / OUR STORY</span>
                            <h3>Goregaon to Global.</h3>
                            <p>Our name carries our direction. G2G stands for Goregaon to Global: our roots are in Goregaon, and we believe a business of any size can reach further when its digital presence is built with care. Every project we take on is shaped by that idea.</p>
                        </article>
                        <article class="story-card story-card-light" data-reveal>
                            <span class="card-index">02 / HOW WE WORK</span>
                            <h3>Personal and practical.</h3>
                            <p>We keep things personal and practical. You talk to the people planning, designing and building your project, we explain our choices in plain language, and we focus on what will actually help your business.</p>
                        </article>
                    </div>

                    <div class="pillar-grid">
                        <article class="pillar-card" data-reveal>
                            <span class="pillar-symbol" aria-hidden="true">↗</span>
                            <h3>COLLABORATION</h3>
                            <p>Marketing, design and development sit together in our team, so your project moves as one piece instead of passing between desks.</p>
                        </article>
                        <article class="pillar-card" data-reveal>
                            <span class="pillar-symbol" aria-hidden="true">◎</span>
                            <h3>PERSONAL ATTENTION</h3>
                            <p>Your business gets our focus, and your questions get answered by the people working on your project.</p>
                        </article>
                        <article class="pillar-card" data-reveal>
                            <span class="pillar-symbol" aria-hidden="true">✳</span>
                            <h3>PRACTICAL SOLUTIONS</h3>
                            <p>We recommend what fits your goals and your budget, and we keep the work clear and hands-on.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="section services-section" id="services" aria-labelledby="services-title">
                <div class="site-container">
                    <div class="section-heading" data-reveal>
                        <p class="eyebrow">OUR SERVICES</p>
                        <h2 id="services-title">Everything your business needs to be found, trusted and chosen online.</h2>
                        <p class="section-lead">Pick one service or bring several together. Our team plans them around your goals so each piece supports the next.</p>
                    </div>

                    <div class="services-grid">
                        <article class="service-card service-card-blue" data-reveal>
                            <span class="service-number">01</span><span class="service-icon" aria-hidden="true">⌕</span>
                            <h3>Digital Marketing</h3>
                            <p>We help your business reach the right people and turn attention into enquiries.</p>
                            <ul><li>Search Engine Optimisation (SEO)</li><li>Social Media</li><li>Paid advertising campaigns</li><li>Content and email marketing</li><li>Graphic Design</li><li>Performance tracking and reporting</li></ul>
                        </article>
                        <article class="service-card service-card-gold" data-reveal>
                            <span class="service-number">02</span><span class="service-icon" aria-hidden="true">▧</span>
                            <h3>Website Design</h3>
                            <p>We design websites that look right, read clearly and guide visitors toward getting in touch or buying.</p>
                            <ul><li>Layouts planned around your customers</li><li>Mobile-friendly design</li><li>Clear structure and messaging</li><li>Visuals that match your brand</li><li>Wordpress Website Design</li></ul>
                        </article>
                        <article class="service-card service-card-gold" data-reveal>
                            <span class="service-number">03</span><span class="service-icon" aria-hidden="true">⌘</span>
                            <h3>Website Development</h3>
                            <p>We build fast, reliable websites that are easy to manage and ready to grow with your business.</p>
                            <ul><li>Business and portfolio websites</li><li>Online stores</li><li>Landing pages</li><li>Custom features and integrations</li><li>Speed, security and maintenance</li></ul>
                        </article>
                        <article class="service-card service-card-blue" data-reveal>
                            <span class="service-number">04</span><span class="service-icon" aria-hidden="true">✳</span>
                            <h3>Creative Solutions</h3>
                            <p>We support your brand with the creative work that keeps your marketing and website consistent.</p>
                            <ul><li>Social media creatives</li><li>Banners and ad visuals</li><li>Brand-focused graphics</li></ul>
                        </article>
                    </div>

                    <div class="section-prompt" data-reveal>
                        <p>Not sure which service fits? Tell us about your business and we will suggest a starting point.</p>
                        <a class="text-link" href="#contact">Talk to our team <span aria-hidden="true">↗</span></a>
                    </div>
                </div>
            </section>

            <section class="section why-section" id="why-us" aria-labelledby="why-title">
                <div class="site-container why-layout">
                    <div class="why-intro" data-reveal>
                        <p class="eyebrow eyebrow-light">WHY WORK WITH US</p>
                        <h2 id="why-title">Work directly with the people building your growth.</h2>
                        <p>Handing your online presence to a large, impersonal organisation can feel like talking to a ticket queue. With our team, you know who is working on your project and you can reach them.</p>
                        <p>Your business is not one account among hundreds. It is the project our team is working on.</p>
                        <a class="button button-accent" href="#contact">Work with our team <span aria-hidden="true">↗</span></a>
                    </div>
                    <div class="why-grid">
                        <article class="why-card" data-reveal><span>01</span><h3>A Dedicated Team</h3><p>Your project gets the focus of a small group that knows your business, not a rotating cast.</p></article>
                        <article class="why-card" data-reveal><span>02</span><h3>Direct Communication</h3><p>Ask a question and the person who is doing the work answers it.</p></article>
                        <article class="why-card" data-reveal><span>03</span><h3>Strategy and Craft Together</h3><p>Marketing thinking and technical skill are in the same team, so your website and your campaigns work toward the same goal.</p></article>
                        <article class="why-card" data-reveal><span>04</span><h3>Practical, Honest Advice</h3><p>We suggest what fits your goals and budget, and we say so when something is not needed.</p></article>
                        <article class="why-card" data-reveal><span>05</span><h3>Plain Language</h3><p>We explain what we are doing and why, without jargon.</p></article>
                        <article class="why-card" data-reveal><span>06</span><h3>Built to Grow</h3><p>We plan your website and marketing so you can add to them as your business develops.</p></article>
                    </div>
                </div>
            </section>

            <section class="section process-section" id="process" aria-labelledby="process-title">
                <div class="site-container">
                    <div class="section-heading" data-reveal>
                        <p class="eyebrow">OUR PROCESS</p>
                        <h2 id="process-title">A clear path from first conversation to ongoing growth.</h2>
                        <p class="section-lead">We keep every project simple to follow. You always know what is happening, what comes next and what we need from you.</p>
                    </div>

                    <ol class="process-list">
                        <li class="process-step" data-process-step data-reveal><span class="process-count">01</span><div><h3>Discover</h3><p>We start by listening. We learn about your business, your customers, your goals and what you already have online.</p></div></li>
                        <li class="process-step" data-process-step data-reveal><span class="process-count">02</span><div><h3>Plan</h3><p>We turn what we learned into a clear plan: what we will do, in what order, and how we will know it is working.</p></div></li>
                        <li class="process-step" data-process-step data-reveal><span class="process-count">03</span><div><h3>Design and build</h3><p>Our team creates your website, campaigns and creatives, and shares progress with you along the way so you can give feedback early.</p></div></li>
                        <li class="process-step" data-process-step data-reveal><span class="process-count">04</span><div><h3>Launch</h3><p>We check the details, go live, and make sure everything works as it should.</p></div></li>
                        <li class="process-step" data-process-step data-reveal><span class="process-count">05</span><div><h3>Optimise</h3><p>We review how things are performing, learn from the data, and keep improving your website and marketing.</p></div></li>
                    </ol>
                    <div class="section-prompt process-prompt" data-reveal><p>Ready to begin with step one?</p><a class="text-link" href="#contact">Book a discovery conversation <span aria-hidden="true">↗</span></a></div>
                </div>
            </section>

            <section class="section faq-section" id="faqs" aria-labelledby="faq-title">
                <div class="site-container faq-layout">
                    <div class="faq-intro" data-reveal>
                        <p class="eyebrow">GOOD TO KNOW</p>
                        <h2 id="faq-title">Questions we hear often.</h2>
                        <p>A few helpful answers before we get started.</p>
                        <a class="text-link" href="#contact">Still have a question? Talk to us <span aria-hidden="true">↗</span></a>
                    </div>
                    <div class="faq-list" data-reveal>
                        <details><summary>What does G2G Tech Hub do?</summary><p>We are a team of digital professionals offering digital marketing, website design and website development. We also support your brand with creative work such as social media creatives and ad visuals.</p></details>
                        <details><summary>Who will I be working with?</summary><p>You work directly with our team. The people who plan, design and build your project are the people you speak to.</p></details>
                        <details><summary>Do I need to know about digital marketing or websites before we start?</summary><p>No. We explain things in plain language and guide you through each decision.</p></details>
                        <details><summary>Can I choose just one service?</summary><p>Yes. You can start with a website, a marketing campaign or a creative project, and add more when you are ready.</p></details>
                        <details><summary>How much will it cost, and how long will it take?</summary><p>It depends on what your business needs. After we understand your goals, we share a clear plan with the scope, timeline and cost before work begins.</p></details>
                        <details><summary>Will my website work on phones?</summary><p>Yes. We design and build websites to work well on phones, tablets and computers.</p></details>
                        <details><summary>Will you keep helping after launch?</summary><p>Yes. Optimisation is part of how we work, and we can keep supporting your website and marketing as your business grows.</p></details>
                        <details><summary>How do I get started?</summary><p>Send us a short message about your business and what you would like to achieve. We will get back to you to talk through the next steps.</p></details>
                    </div>
                </div>
            </section>

            <section class="section blog-section" id="blog" aria-labelledby="blog-title">
                <div class="site-container">
                    <div class="blog-heading" data-reveal>
                        <div><p class="eyebrow">BLOG</p><h2 id="blog-title">Latest blog posts.</h2></div>
                    </div>
                    <div class="blog-placeholder" data-reveal>
                        <span class="blog-placeholder-mark" aria-hidden="true">G2G</span>
                        <p>New articles will appear here when available.</p>
                    </div>
                </div>
            </section>

            <section class="section contact-section" id="contact" aria-labelledby="contact-title">
                <div class="site-container contact-layout">
                    <div class="contact-copy" data-reveal>
                        <p class="eyebrow eyebrow-light">CONTACT G2G TECH HUB</p>
                        <h2 id="contact-title">Let us talk about your business.</h2>
                        <p>Tell us what you are working on and where you want to take it. Our team will get back to you personally.</p>
                        <div class="contact-location"><span aria-hidden="true">⌖</span><div><span>Get in touch</span><strong>Goregaon, Mumbai</strong></div></div>
                    </div>
                    <form class="contact-form" data-reveal>
                        <div class="form-grid">
                            <div class="form-field"><label for="contact-name">Your name <span aria-hidden="true">*</span></label><input id="contact-name" name="name" type="text" autocomplete="name" required></div>
                            <div class="form-field"><label for="contact-email">Email address <span aria-hidden="true">*</span></label><input id="contact-email" name="email" type="email" autocomplete="email" required></div>
                            <div class="form-field form-field-wide"><label for="contact-phone">Phone number <span aria-hidden="true">*</span></label><div class="phone-field"><label class="visually-hidden" for="contact-country-code">Country dial code</label><select id="contact-country-code" name="country_code" autocomplete="tel-country-code"><option value="+91" data-region="IN">India (+91)</option><option value="+971" data-region="AE">United Arab Emirates (+971)</option><option value="+1" data-region="US">United States / Canada (+1)</option><option value="+44" data-region="GB">United Kingdom (+44)</option><option value="+61" data-region="AU">Australia (+61)</option><option value="+65" data-region="SG">Singapore (+65)</option><option value="+966" data-region="SA">Saudi Arabia (+966)</option><option value="+974" data-region="QA">Qatar (+974)</option><option value="+968" data-region="OM">Oman (+968)</option><option value="+49" data-region="DE">Germany (+49)</option><option value="+33" data-region="FR">France (+33)</option><option value="+27" data-region="ZA">South Africa (+27)</option></select><input id="contact-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel-national" required></div></div>
                            <div class="form-field form-field-wide"><label for="contact-service">Service you are interested in</label><select id="contact-service" name="service"><option value="">Not sure yet</option><option>Digital marketing</option><option>Performance marketing</option><option>Website design</option><option>Website development</option><option>Creative solutions</option></select></div>
                            <div class="form-field form-field-wide"><label for="contact-message">Tell us about your business <span aria-hidden="true">*</span></label><textarea id="contact-message" name="message" rows="4" required></textarea></div>
                        </div>
                        <button class="button button-accent form-submit" type="button" disabled>Send my enquiry <span aria-hidden="true">↗</span></button>
                        <p class="form-note">Your details are only used to respond to your enquiry.</p>
                        <p class="prototype-note">This is a visual prototype; enquiry submission is not connected yet.</p>
                    </form>
                </div>
            </section>
        </main>

        <footer class="site-footer">
            <div class="site-container footer-main">
                <div class="footer-brand">
                    <a class="footer-wordmark" href="#home">G2G Tech Hub</a>
                    <p>G2G Tech Hub. Goregaon to Global. A team of digital professionals helping businesses grow online.</p>
                </div>
                <div class="footer-links"><h2>Explore</h2><a href="#about">About</a><a href="#services">Services</a><a href="#why-us">Why us</a><a href="#process">Process</a><a href="#faqs">FAQs</a><a href="#contact">Contact</a></div>
                <div class="footer-links"><h2>Get in touch</h2><p>Goregaon, Mumbai</p><a href="#contact">Start a conversation <span aria-hidden="true">↗</span></a></div>
            </div>
            <div class="site-container footer-bottom"><p>© 2026 G2G Tech Hub. All rights reserved.</p><a href="#home">Back to top ↑</a><p>GOREGAON <span aria-hidden="true">•</span> GLOBAL</p></div>
        </footer>
    </body>
</html>

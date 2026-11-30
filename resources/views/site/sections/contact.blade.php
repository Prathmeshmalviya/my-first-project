@if (!($cmsSections->has('contact') && !$cmsSections->get('contact')->is_visible))
            <section class="section contact-section" id="contact" aria-labelledby="contact-title" style="order: {{ $cmsSections->get('contact')?->sort_order ?? 90 }}">
                <div class="site-container contact-layout">
                    <div class="contact-copy" data-reveal>
                        <p class="eyebrow eyebrow-light">{{ $cmsSections->get('contact')?->eyebrow ?? 'CONTACT G2G TECH HUB' }}</p>
                        @php($contactLevel = in_array($cmsSections->get('contact')?->heading_level, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? $cmsSections->get('contact')->heading_level : 'h2')
                        <{{ $contactLevel }} id="contact-title">{{ $cmsSections->get('contact')?->heading ?? 'Let us talk about your business.' }}</{{ $contactLevel }}>
                        <div>{!! $cmsSections->get('contact')?->body ?? 'Tell us what you are working on and where you want to take it. Our team will get back to you personally.' !!}</div>
                        <div class="contact-location"><span aria-hidden="true">⌖</span><div><span>Get in touch</span><strong>Goregaon, Mumbai</strong></div></div>
                    </div>
                    <form class="contact-form" data-reveal>
                        <div class="form-grid">
                            <div class="form-field"><label for="contact-name">Your name <span aria-hidden="true">*</span></label><input id="contact-name" name="name" type="text" autocomplete="name" required></div>
                            <div class="form-field"><label for="contact-email">Email address <span aria-hidden="true">*</span></label><input id="contact-email" name="email" type="email" autocomplete="email" required></div>
                            <div class="form-field form-field-wide"><label for="contact-phone">Phone number <span aria-hidden="true">*</span></label><div class="phone-field"><label class="visually-hidden" for="contact-country-code">Country dial code</label><select id="contact-country-code" name="country_code" autocomplete="tel-country-code"><option value="+91" data-region="IN">India (+91)</option><option value="+971" data-region="AE">United Arab Emirates (+971)</option><option value="+1" data-region="US">United States / Canada (+1)</option><option value="+44" data-region="GB">United Kingdom (+44)</option><option value="+61" data-region="AU">Australia (+61)</option><option value="+65" data-region="SG">Singapore (+65)</option><option value="+966" data-region="SA">Saudi Arabia (+966)</option><option value="+974" data-region="QA">Qatar (+974)</option><option value="+968" data-region="OM">Oman (+968)</option><option value="+49" data-region="DE">Germany (+49)</option><option value="+33" data-region="FR">France (+33)</option><option value="+27" data-region="ZA">South Africa (+27)</option></select><input id="contact-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel-national" required></div></div>
                            <div class="form-field form-field-wide"><label for="contact-service">Service you are interested in</label><select id="contact-service" name="service"><option value="">Not sure yet</option>@forelse (($cmsItems->get('service') ?? collect()) as $serviceItem)<option value="{{ $serviceItem->title }}">{{ $serviceItem->title }}</option>@empty<option>Digital marketing</option><option>Performance marketing</option><option>Website design</option><option>Website development</option><option>Creative solutions</option>@endforelse</select></div>
                            <div class="form-field form-field-wide"><label for="contact-message">Tell us about your business <span aria-hidden="true">*</span></label><textarea id="contact-message" name="message" rows="4" required></textarea></div>
                        </div>
                        <button class="button button-accent form-submit" type="button" disabled>Send my enquiry <span aria-hidden="true">↗</span></button>
                        <p class="form-note">Your details are only used to respond to your enquiry.</p>
                        <p class="prototype-note">This is a visual prototype; enquiry submission is not connected yet.</p>
                    </form>
                </div>
            </section>
            @endif

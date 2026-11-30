import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

if (document.querySelector('[data-rich-text-editor]')) {
    import('./rich-text-editor.js');
}

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const header = document.querySelector('[data-site-header]');
const mobileNav = document.querySelector('.mobile-nav');
const phoneCode = document.querySelector('#contact-country-code');

const preferredCountryCode = () => {
    const timeZone = Intl.DateTimeFormat().resolvedOptions().timeZone || '';
    const timeZoneRegions = new Map([
        ['Asia/Kolkata', 'IN'],
        ['Asia/Calcutta', 'IN'],
        ['Asia/Dubai', 'AE'],
        ['Europe/London', 'GB'],
        ['Australia/Sydney', 'AU'],
        ['Australia/Melbourne', 'AU'],
        ['Australia/Perth', 'AU'],
        ['Asia/Singapore', 'SG'],
        ['Asia/Riyadh', 'SA'],
        ['Asia/Qatar', 'QA'],
        ['Asia/Muscat', 'OM'],
        ['Europe/Berlin', 'DE'],
        ['Europe/Paris', 'FR'],
        ['Africa/Johannesburg', 'ZA'],
        ['America/New_York', 'US'],
        ['America/Detroit', 'US'],
        ['America/Chicago', 'US'],
        ['America/Denver', 'US'],
        ['America/Los_Angeles', 'US'],
        ['America/Phoenix', 'US'],
        ['America/Anchorage', 'US'],
        ['America/Adak', 'US'],
        ['America/Honolulu', 'US'],
        ['America/Toronto', 'CA'],
        ['America/Vancouver', 'CA'],
        ['America/Edmonton', 'CA'],
        ['America/Winnipeg', 'CA'],
        ['America/Halifax', 'CA'],
        ['America/St_Johns', 'CA'],
        ['America/Regina', 'CA'],
        ['America/Whitehorse', 'CA'],
        ['America/Yellowknife', 'CA'],
        ['America/Iqaluit', 'CA'],
    ]);
    const timeZoneRegion = timeZoneRegions.get(timeZone)
        || (timeZone.startsWith('Australia/') ? 'AU' : '');

    let localeRegion = '';

    try {
        localeRegion = new Intl.Locale(navigator.language).region ?? '';
    } catch {
        localeRegion = '';
    }

    const region = timeZoneRegion || localeRegion.toUpperCase();
    const regionToDialCode = {
        IN: '+91',
        AE: '+971',
        US: '+1',
        CA: '+1',
        GB: '+44',
        AU: '+61',
        SG: '+65',
        SA: '+966',
        QA: '+974',
        OM: '+968',
        DE: '+49',
        FR: '+33',
        ZA: '+27',
    };

    return regionToDialCode[region] || '+91';
};

if (phoneCode) {
    const detectedCode = preferredCountryCode();
    const hasDetectedOption = [...phoneCode.options].some((option) => option.value === detectedCode);

    if (hasDetectedOption) {
        phoneCode.value = detectedCode;
    }
}

mobileNav?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
        mobileNav.open = false;
    });
});

document.querySelectorAll('.faq-list details').forEach((item) => {
    item.addEventListener('toggle', () => {
        if (!item.open) {
            return;
        }

        document.querySelectorAll('.faq-list details[open]').forEach((openItem) => {
            if (openItem !== item) {
                openItem.open = false;
            }
        });
    });
});

if (!prefersReducedMotion) {
    document.body.classList.add('js-motion-ready');

    const heroTimeline = gsap.timeline({
        defaults: { duration: 0.75, ease: 'power3.out' },
    });

    heroTimeline
        .from('.hero-copy > *', { autoAlpha: 0, y: 22, stagger: 0.1 })
        .from('.hero-art', { autoAlpha: 0, scale: 0.92, duration: 1 }, '-=0.55');

    const staggeredCards = new Set();

    ['.story-grid', '.pillar-grid', '.services-grid', '.why-grid', '.process-list'].forEach((selector) => {
        const group = document.querySelector(selector);

        if (!group) {
            return;
        }

        const cards = [...group.querySelectorAll('[data-reveal]')];

        cards.forEach((card) => staggeredCards.add(card));

        if (cards.length > 0) {
            gsap.from(cards, {
                autoAlpha: 0,
                y: 24,
                duration: 0.72,
                stagger: 0.1,
                ease: 'power2.out',
                scrollTrigger: {
                    trigger: group,
                    start: 'top 84%',
                    once: true,
                },
            });
        }
    });

    gsap.utils.toArray('[data-reveal]:not(.hero-copy):not(.hero-art)').filter((element) => {
        return !staggeredCards.has(element);
    }).forEach((element) => {
        gsap.from(element, {
            autoAlpha: 0,
            y: 24,
            duration: 0.72,
            ease: 'power2.out',
            scrollTrigger: {
                trigger: element,
                start: 'top 88%',
                once: true,
            },
        });
    });

    if (header) {
        ScrollTrigger.create({
            start: 'top -40',
            onToggle: ({ isActive }) => header.classList.toggle('is-scrolled', isActive),
        });
    }

    const ticker = document.querySelector('[data-ticker]');

    if (ticker) {
        const tickerTween = gsap.to(ticker, {
            xPercent: -50,
            duration: 34,
            ease: 'none',
            repeat: -1,
        });
        const tickerWindow = ticker.parentElement;

        tickerWindow?.addEventListener('mouseenter', () => tickerTween.pause());
        tickerWindow?.addEventListener('mouseleave', () => tickerTween.resume());
        tickerWindow?.addEventListener('focusin', () => tickerTween.pause());
        tickerWindow?.addEventListener('focusout', () => tickerTween.resume());
    }

    gsap.utils.toArray('[data-process-step]').forEach((step) => {
        ScrollTrigger.create({
            trigger: step,
            start: 'top 58%',
            end: 'bottom 42%',
            onToggle: ({ isActive }) => step.classList.toggle('is-active', isActive),
        });
    });
}

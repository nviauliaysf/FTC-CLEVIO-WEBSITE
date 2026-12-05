import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const nav = document.querySelector('[data-smart-nav]');
const menuToggle = document.querySelector('[data-menu-toggle]');
const navLinks = document.querySelector('[data-nav-links]');

menuToggle?.addEventListener('click', () => {
    const open = navLinks?.classList.toggle('is-open') ?? false;
    menuToggle.setAttribute('aria-expanded', String(open));
});

document.querySelectorAll('[data-nav-links] a, [data-scroll-target], a[href^="#"]').forEach((link) => {
    link.addEventListener('click', (event) => {
        const target = link.getAttribute('href');
        if (!target || target === '#') return;
        const section = document.querySelector(target);
        if (!section) return;
        event.preventDefault();
        navLinks?.classList.remove('is-open');
        menuToggle?.setAttribute('aria-expanded', 'false');
        section.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'start' });
    });
});

let previousScroll = window.scrollY;
window.addEventListener('scroll', () => {
    const current = window.scrollY;
    const distance = current - previousScroll;
    if (current <= 8) nav?.classList.remove('nav-hidden');
    else if (Math.abs(distance) >= 8) nav?.classList.toggle('nav-hidden', distance > 0);
    previousScroll = current;
}, { passive: true });

const reveal = (selector, className = 'ftc-visible') => {
    const items = document.querySelectorAll(selector);
    if (reducedMotion || !('IntersectionObserver' in window)) {
        items.forEach((item) => item.classList.add(className));
        return;
    }
    const observer = new IntersectionObserver((entries, instance) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add(className);
            instance.unobserve(entry.target);
        });
    }, { threshold: 0.15 });
    items.forEach((item) => observer.observe(item));
};

reveal('.about-content, .gallery-top, .projects-heading, .poster-footer-surface');
reveal('.gallery-item, .ftc-stat-panel');

const track = document.querySelector('[data-partner-track]');
if (track && !reducedMotion) {
    track.innerHTML += track.innerHTML;
    gsap.to(track, { xPercent: -50, duration: 26, repeat: -1, ease: 'none' });
}

if (!reducedMotion) {
    gsap.from('.hero-poster-original', { autoAlpha: 0, duration: 0.9, ease: 'power3.out' });
    gsap.from('.hero-actions', { y: 18, autoAlpha: 0, duration: 0.65, delay: 0.35 });
    gsap.utils.toArray('.about-content, .gallery-top, .projects-heading, .poster-footer-surface').forEach((element) => {
        gsap.from(element, { y: 34, autoAlpha: 0, duration: 0.75, ease: 'power2.out', scrollTrigger: { trigger: element, start: 'top 88%', once: true } });
    });
    gsap.utils.toArray('.gallery-item, .ftc-stat-panel').forEach((element) => {
        gsap.from(element, { y: 24, autoAlpha: 0, duration: 0.6, ease: 'power2.out', scrollTrigger: { trigger: element, start: 'top 92%', once: true } });
    });
    gsap.utils.toArray('.ftc-timeline-foreground').forEach((foreground) => {
        const section = foreground.closest('.ftc-timeline-source');
        const ribbon = foreground.querySelector('[data-timeline-ribbon]');
        const cards = gsap.utils.toArray(foreground.querySelectorAll('[data-timeline-card]'));
        if (ribbon) gsap.set(ribbon, { clipPath: 'inset(0 100% 0 0)' });
        if (cards.length) gsap.set(cards, { opacity: 0, y: 16 });
        const sequence = gsap.timeline({
            defaults: { overwrite: 'auto' },
            smoothChildTiming: true,
            scrollTrigger: {
                trigger: section || foreground,
                start: 'top 90%',
                end: 'top top',
                scrub: 1,
                fastScrollEnd: false,
                invalidateOnRefresh: true,
            },
        });
        if (ribbon) {
            sequence.fromTo(
                ribbon,
                { clipPath: 'inset(0 100% 0 0)' },
                { clipPath: 'inset(0 0% 0 0)', duration: 2.4, ease: 'power1.inOut', immediateRender: false },
                0,
            );
        }
        cards.forEach((card, index) => {
            sequence.fromTo(
                card,
                { opacity: 0, y: 16 },
                { opacity: 1, y: 0, duration: 0.42, ease: 'power2.out', immediateRender: false },
                2.4 + (index * 0.38),
            );
        });
        gsap.fromTo(
            foreground,
            { autoAlpha: 1 },
            { autoAlpha: 0, ease: 'none', immediateRender: false, scrollTrigger: {
                trigger: section || foreground,
                start: 'bottom 50%',
                end: 'bottom top',
                scrub: 1,
                fastScrollEnd: false,
                invalidateOnRefresh: true,
            } },
        );
    });
    const backgroundMedia = gsap.matchMedia();
    backgroundMedia.add('(prefers-reduced-motion: no-preference)', () => {
        gsap.utils.toArray('.ftc-flow-background').forEach((background) => {
            const section = background.parentElement;
            const distance = () => window.innerWidth < 800 ? 10 : 18;
            gsap.fromTo(background,
                { backgroundPositionY: () => `calc(50% - ${distance()}px)` },
                { backgroundPositionY: () => `calc(50% + ${distance()}px)`, ease: 'none', scrollTrigger: { trigger: section, start: 'top bottom', end: 'bottom top', scrub: 0.8, invalidateOnRefresh: true } },
            );
        });
        gsap.utils.toArray('[data-timeline-depth]').forEach((layer) => {
            const section = layer.closest('#informasi');
            const distance = () => Math.min(window.innerWidth * 0.018, 22) * Number(layer.dataset.timelineDepth || 1);
            gsap.fromTo(layer,
                { y: () => distance() },
                { y: () => -distance(), ease: 'none', scrollTrigger: { trigger: section, start: 'top bottom', end: 'bottom top', scrub: 0.8, invalidateOnRefresh: true } },
            );
        });
    });
    gsap.utils.toArray('.ftc-karya-card').forEach((element, index) => {
        gsap.fromTo(element, { y: index % 2 ? 12 : -12 }, { y: index % 2 ? -12 : 12, ease: 'none', scrollTrigger: { trigger: '.ftc-karya-board', start: 'top bottom', end: 'bottom top', scrub: 1.2 } });
    });
}

const stats = document.querySelector('[data-stats]');
if (stats && !reducedMotion && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(([entry], instance) => {
        if (!entry.isIntersecting) return;
        stats.querySelectorAll('[data-count]').forEach((element) => {
            const target = Number(element.dataset.count);
            const start = performance.now();
            const animate = (now) => {
                const progress = Math.min((now - start) / 1600, 1);
            element.textContent = `${Math.round(target * (1 - Math.pow(1 - progress, 3)))}${element.dataset.suffix ?? ''}`;
                if (progress < 1) requestAnimationFrame(animate);
            };
            requestAnimationFrame(animate);
        });
        instance.disconnect();
    }, { threshold: 0.9 });
    observer.observe(stats);
}

const lightbox = document.querySelector('[data-lightbox]');
const lightboxImage = document.querySelector('[data-lightbox-image]');
const closeLightbox = () => {
    if (!lightbox) return;
    lightbox.hidden = true;
    document.body.style.overflow = '';
};
document.querySelectorAll('[data-lightbox-src]').forEach((button) => {
    button.addEventListener('click', () => {
        if (!lightbox || !lightboxImage) return;
        lightboxImage.src = button.dataset.lightboxSrc;
        lightbox.hidden = false;
        document.body.style.overflow = 'hidden';
        document.querySelector('[data-lightbox-close]')?.focus();
    });
});
document.querySelector('[data-lightbox-close]')?.addEventListener('click', closeLightbox);
lightbox?.addEventListener('click', (event) => { if (event.target === lightbox) closeLightbox(); });
document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeLightbox(); });

document.querySelectorAll('[data-social]').forEach((link) => {
    link.addEventListener('click', (event) => {
        event.preventDefault();
        const notice = document.querySelector('[data-social-notice]');
        if (notice) notice.textContent = `Alamat resmi ${link.dataset.social} belum tersedia.`;
    });
});

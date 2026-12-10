import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const page = document.querySelector('.ftc-gallery-page');
if (page) {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const lightbox = page.querySelector('[data-gallery-lightbox]');
    const lightboxImage = page.querySelector('[data-gallery-lightbox-image]');
    const closeButton = page.querySelector('[data-gallery-lightbox-close]');
    let previousFocus = null;
    let closeTimer = null;

    const preloadVisibleGalleryImages = () => {
        const viewportBottom = window.innerHeight * 1.25;
        const viewportTop = -window.innerHeight * .25;

        page.querySelectorAll('.ftc-gallery-item').forEach((item) => {
            const bounds = item.getBoundingClientRect();
            if (bounds.top >= viewportBottom || bounds.bottom <= viewportTop) return;

            const image = item.querySelector('img');
            if (!image) return;
            image.loading = 'eager';
            image.fetchPriority = 'high';
        });
    };

    preloadVisibleGalleryImages();

    const closeLightbox = () => {
        if (!lightbox || closeTimer) return;
        lightbox.classList.remove('is-visible');
        closeTimer = window.setTimeout(() => {
            lightbox.hidden = true;
            closeTimer = null;
        }, 150);
        document.body.style.overflow = '';
        previousFocus?.focus({ preventScroll: true });
    };

    page.querySelectorAll('[data-gallery-photo]').forEach((button) => {
        button.addEventListener('click', () => {
            if (!lightbox || !lightboxImage) return;
            previousFocus = button;
            lightboxImage.src = button.dataset.galleryPhoto;
            lightboxImage.alt = 'Pratinjau ' + button.dataset.galleryLabel;
            lightbox.hidden = false;
            closeTimer = null;
            document.body.style.overflow = 'hidden';
            requestAnimationFrame(() => lightbox.classList.add('is-visible'));
            closeButton?.focus();
        });
    });

    closeButton?.addEventListener('click', closeLightbox);
    lightbox?.addEventListener('click', (event) => {
        if (event.target === lightbox) closeLightbox();
    });
    document.addEventListener('keydown', (event) => {
        if (!lightbox || lightbox.hidden) return;
        if (event.key === 'Escape') {
            event.preventDefault();
            closeLightbox();
        } else if (event.key === 'Tab') {
            event.preventDefault();
            closeButton?.focus();
        }
    });

    const topButton = page.querySelector('[data-gallery-top]');
    const updateTopButton = () => {
        if (!topButton) return;
        topButton.hidden = !(window.scrollY > 8 && Math.ceil(window.scrollY + window.innerHeight) >= document.documentElement.scrollHeight - 4);
    };
    window.addEventListener('scroll', updateTopButton, { passive: true });
    window.addEventListener('resize', updateTopButton);
    updateTopButton();
    topButton?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'auto' });
    });

    if (reducedMotion) {
        gsap.set(page, { autoAlpha: 1 });
    } else {
        gsap.fromTo(page, { autoAlpha: 0 }, { autoAlpha: 1, duration: .45, ease: 'power2.out' });
        gsap.utils.toArray('.ftc-gallery-item', page).forEach((item) => {
            const itemBounds = item.getBoundingClientRect();
            const isInitiallyVisible = itemBounds.top < window.innerHeight * 0.92 && itemBounds.bottom > 0;

            if (isInitiallyVisible) {
                gsap.set(item, { clearProps: 'all' });
                return;
            }

            gsap.from(item, {
                y: 30,
                scale: .97,
                autoAlpha: 0,
                duration: .65,
                ease: 'power2.out',
                scrollTrigger: { trigger: item, start: 'top 92%', once: true },
            });
        });
    }
}

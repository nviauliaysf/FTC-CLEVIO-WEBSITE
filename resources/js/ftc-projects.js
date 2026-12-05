import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { ScrollToPlugin } from 'gsap/ScrollToPlugin';

gsap.registerPlugin(ScrollTrigger, ScrollToPlugin);

const page = document.querySelector('.ftc-projects-page');

if (page) {
    const nav = page.querySelector('[data-school-nav]');
    const navOrigin = page.querySelector('.ftc-school-nav-origin');
    const grid = page.querySelector('[data-project-grid]');
    const cards = () => Array.from(page.querySelectorAll('[data-project-card]'));
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let selected = 'all';
    let filterTween = null;

    const setNavState = (school) => {
        nav?.querySelectorAll('[data-school-filter]').forEach((button) => {
            const active = button.dataset.schoolFilter === school;
            button.setAttribute('aria-selected', String(active));
            button.tabIndex = active ? 0 : -1;
        });
        grid?.setAttribute('aria-labelledby', school === 'all' ? 'filter-school-all' : `filter-school-${school}`);
    };

    const measureSchoolNav = () => {
        nav?.style.setProperty('--school-nav-height', `${nav.offsetHeight}px`);
    };
    const schoolNavObserver = nav ? new ResizeObserver(measureSchoolNav) : null;
    schoolNavObserver?.observe(nav);
    measureSchoolNav();

    let previousScroll = window.scrollY;
    let scrollDistance = 0;
    let interacting = false;
    const setNavHidden = (hidden) => nav?.classList.toggle('direction-hidden', hidden);
    const onNavScroll = () => {
        const current = Math.max(0, window.scrollY);
        const delta = current - previousScroll;
        previousScroll = current;

        if (current <= 8) {
            scrollDistance = 0;
            setNavHidden(false);
            return;
        }

        const markerTop = navOrigin?.getBoundingClientRect().top ?? Number.POSITIVE_INFINITY;
        const stickyTop = nav ? parseFloat(getComputedStyle(nav).top) || 0 : 0;
        if (markerTop > stickyTop) {
            scrollDistance = 0;
            setNavHidden(false);
            return;
        }

        if (interacting) {
            setNavHidden(false);
            scrollDistance = 0;
            return;
        }

        if (Math.sign(delta) !== Math.sign(scrollDistance)) scrollDistance = 0;
        scrollDistance += delta;
        if (scrollDistance >= 8) setNavHidden(true);
        else if (scrollDistance <= -3) setNavHidden(false);
    };
    const onNavFocus = () => setNavHidden(false);
    const onNavPress = () => { interacting = true; };
    const onNavRelease = () => {
        interacting = false;
        scrollDistance = 0;
        previousScroll = window.scrollY;
    };
    nav?.addEventListener('focusin', onNavFocus);
    nav?.addEventListener('pointerdown', onNavPress);
    window.addEventListener('pointerup', onNavRelease);
    window.addEventListener('pointercancel', onNavRelease);
    window.addEventListener('scroll', onNavScroll, { passive: true });

    const applyFilter = (school, animate = true) => {
        selected = school;
        const visible = cards().filter((card) => school === 'all' || card.dataset.school === school);
        cards().forEach((card) => {
            card.hidden = !visible.includes(card);
        });
        setNavState(school);
        grid?.setAttribute('aria-busy', 'false');
        if (!animate || reducedMotion) {
            gsap.set(visible, { clearProps: 'opacity,visibility,transform' });
            return;
        }
        filterTween?.kill();
        filterTween = gsap.fromTo(visible, { opacity: 0, y: 16 }, {
            opacity: 1,
            y: 0,
            duration: 0.36,
            stagger: { amount: 0.22 },
            ease: 'power2.out',
            clearProps: 'opacity,visibility,transform',
        });
        ScrollTrigger.refresh();
    };

    const requestedSchool = new URLSearchParams(window.location.search).get('school');
    const validSchool = requestedSchool && Array.from(nav?.querySelectorAll('[data-school-filter]') ?? [])
        .some((button) => button.dataset.schoolFilter === requestedSchool)
        ? requestedSchool
        : 'all';
    applyFilter(validSchool, false);

    grid?.addEventListener('click', (event) => {
        const link = event.target.closest('.ftc-project-card-link');
        if (!link || selected === 'all') return;
        const detailUrl = new URL(link.href, window.location.origin);
        detailUrl.searchParams.set('school', selected);
        link.href = detailUrl.toString();
    });

    nav?.addEventListener('click', (event) => {
        const button = event.target.closest('[data-school-filter]');
        if (!button) return;
        const next = button.dataset.schoolFilter;
        if (next === selected) return;
        grid?.setAttribute('aria-busy', 'true');
        if (reducedMotion) applyFilter(next, false);
        else {
            // Figma updates the selected school immediately while the cards fade out.
            setNavState(next);
            filterTween?.kill();
            filterTween = gsap.to(cards().filter((card) => !card.hidden), {
                opacity: 0,
                y: 8,
                duration: 0.16,
                ease: 'power1.in',
                onComplete: () => applyFilter(next),
            });
        }
    });

    nav?.addEventListener('keydown', (event) => {
        if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
        const tabs = Array.from(nav.querySelectorAll('[role="tab"]'));
        const current = tabs.indexOf(document.activeElement);
        const nextIndex = event.key === 'Home' ? 0 : event.key === 'End' ? tabs.length - 1 : (current + (event.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length;
        event.preventDefault();
        tabs[nextIndex]?.focus();
        tabs[nextIndex]?.click();
    });

    if (!reducedMotion) {
        gsap.fromTo(page, { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.3, ease: 'power2.out' });
        gsap.fromTo(cards().filter((card) => !card.hidden), { autoAlpha: 0, y: 18, scale: 0.985 }, { autoAlpha: 1, y: 0, scale: 1, duration: 0.38, stagger: 0.045, ease: 'power2.out' });
    }

    const topButton = page.querySelector('[data-projects-top]');
    const updateTopButton = () => {
        if (!topButton) return;
        const atBottom = window.scrollY > 8 && Math.ceil(window.scrollY + window.innerHeight) >= document.documentElement.scrollHeight - 4;
        topButton.hidden = !atBottom;
    };
    window.addEventListener('scroll', updateTopButton, { passive: true });
    window.addEventListener('resize', updateTopButton);
    updateTopButton();
    topButton?.addEventListener('click', () => { window.scrollTo({ top: 0, behavior: 'auto' }); });

    window.addEventListener('pagehide', () => {
        schoolNavObserver?.disconnect();
        filterTween?.kill();
        nav?.removeEventListener('focusin', onNavFocus);
        nav?.removeEventListener('pointerdown', onNavPress);
        window.removeEventListener('pointerup', onNavRelease);
        window.removeEventListener('pointercancel', onNavRelease);
        window.removeEventListener('scroll', onNavScroll);
    });
}

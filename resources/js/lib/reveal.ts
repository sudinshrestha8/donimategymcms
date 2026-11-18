import type { Directive } from 'vue';

/**
 * Fades an element up when it scrolls into view. Skipped entirely when the
 * visitor prefers reduced motion. The optional value is a delay in milliseconds.
 */
export const vReveal: Directive<HTMLElement, number | undefined> = {
    mounted(el, binding) {
        if (
            typeof window === 'undefined' ||
            !('IntersectionObserver' in window) ||
            window.matchMedia('(prefers-reduced-motion: reduce)').matches
        ) {
            return;
        }

        el.classList.add('reveal');
        el.style.transitionDelay = `${binding.value ?? 0}ms`;

        const observer = new IntersectionObserver(
            (entries) => {
                for (const entry of entries) {
                    if (entry.isIntersecting) {
                        el.classList.add('reveal-visible');
                        observer.disconnect();
                    }
                }
            },
            { threshold: 0.12, rootMargin: '0px 0px -40px 0px' },
        );

        observer.observe(el);
    },
};

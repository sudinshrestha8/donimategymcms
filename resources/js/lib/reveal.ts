import type { Directive } from 'vue';

/**
 * Fades an element up as it scrolls into view. The motion itself lives in CSS
 * (`.reveal`), driven by a native view timeline and skipped for visitors who
 * prefer reduced motion. Older browsers just show the content.
 */
export const vReveal: Directive<HTMLElement, number | undefined> = {
    mounted(el) {
        el.classList.add('reveal');
    },
};

import { onBeforeUnmount, onMounted, ref } from 'vue';
import type { Ref } from 'vue';

/**
 * Animates from 0 to the target once the element becomes visible.
 * Shows the final value immediately when reduced motion is preferred.
 */
export function useCountUp(
    target: () => number,
    element: Ref<HTMLElement | null>,
) {
    const display = ref(0);
    let observer: IntersectionObserver | null = null;
    let frame = 0;

    function animate(): void {
        const end = target();
        const duration = 1400;
        const start = performance.now();

        const step = (now: number) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            display.value = Math.round(end * eased);

            if (progress < 1) {
                frame = requestAnimationFrame(step);
            }
        };

        frame = requestAnimationFrame(step);
    }

    onMounted(() => {
        if (
            !element.value ||
            !('IntersectionObserver' in window) ||
            window.matchMedia('(prefers-reduced-motion: reduce)').matches
        ) {
            display.value = target();

            return;
        }

        observer = new IntersectionObserver(
            ([entry]) => {
                if (entry?.isIntersecting) {
                    animate();
                    observer?.disconnect();
                }
            },
            { threshold: 0.4 },
        );
        observer.observe(element.value);
    });

    onBeforeUnmount(() => {
        observer?.disconnect();
        cancelAnimationFrame(frame);
    });

    return display;
}

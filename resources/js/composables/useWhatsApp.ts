import { computed } from 'vue';
import { useSite } from '@/composables/useSite';
import { useTranslate } from '@/composables/useTranslate';

/**
 * Builds the click-to-chat link from the WhatsApp number in the company settings.
 */
export function useWhatsApp() {
    const { site } = useSite();
    const { t } = useTranslate();

    const digits = computed(() =>
        (site.value.whatsapp_number ?? '').replace(/\D/g, ''),
    );

    const whatsappUrl = computed<string | null>(() => {
        if (!digits.value) {
            return null;
        }

        const message = t(site.value.whatsapp_message);

        return `https://wa.me/${digits.value}${
            message ? `?text=${encodeURIComponent(message)}` : ''
        }`;
    });

    return { whatsappUrl };
}

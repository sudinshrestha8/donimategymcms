import { useTranslate } from '@/composables/useTranslate';

export function useDateFormat() {
    const { locale } = useTranslate();

    function formatDate(value: string | null | undefined): string {
        if (!value) {
            return '';
        }

        return new Intl.DateTimeFormat(
            locale.value === 'np' ? 'ne-NP' : 'en-GB',
            {
                day: 'numeric',
                month: 'short',
                year: 'numeric',
            },
        ).format(new Date(value));
    }

    return { formatDate };
}

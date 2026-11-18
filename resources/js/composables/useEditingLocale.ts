import { inject, provide, ref } from 'vue';
import type { InjectionKey, Ref } from 'vue';

export type EditingLocale = 'en' | 'np';

export const editingLocales: { value: EditingLocale; label: string }[] = [
    { value: 'en', label: 'English' },
    { value: 'np', label: 'नेपाली' },
];

const editingLocaleKey: InjectionKey<Ref<EditingLocale>> =
    Symbol('editing-locale');

/**
 * The language editors are currently writing in. Provided once per admin
 * form so every translatable input switches together.
 */
export function provideEditingLocale(): Ref<EditingLocale> {
    const locale = ref<EditingLocale>('en');
    provide(editingLocaleKey, locale);

    return locale;
}

export function useEditingLocale(): Ref<EditingLocale> {
    return inject(editingLocaleKey, ref<EditingLocale>('en'));
}

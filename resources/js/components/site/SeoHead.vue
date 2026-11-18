<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useSite } from '@/composables/useSite';
import { useTranslate } from '@/composables/useTranslate';
import type { TranslatableValue } from '@/types/cms';

const props = defineProps<{
    title?: TranslatableValue;
    description?: TranslatableValue;
    image?: string | null;
}>();

const { site } = useSite();
const { t, mediaUrl } = useTranslate();

const companyName = computed(() => t(site.value.company_name));
const fullTitle = computed(() => {
    const title = t(props.title);

    return title
        ? `${title} | ${site.value.short_name || companyName.value}`
        : t(site.value.seo_title) || companyName.value;
});
const description = computed(
    () =>
        t(props.description) ||
        t(site.value.seo_description) ||
        t(site.value.description),
);
const image = computed(() => mediaUrl(props.image ?? site.value.logo));
</script>

<template>
    <Head>
        <title>{{ fullTitle }}</title>
        <meta
            v-if="description"
            head-key="description"
            name="description"
            :content="description"
        />
        <meta head-key="og:title" property="og:title" :content="fullTitle" />
        <meta
            v-if="description"
            head-key="og:description"
            property="og:description"
            :content="description"
        />
        <meta
            v-if="image"
            head-key="og:image"
            property="og:image"
            :content="image"
        />
        <meta
            head-key="og:site_name"
            property="og:site_name"
            :content="companyName"
        />
    </Head>
</template>

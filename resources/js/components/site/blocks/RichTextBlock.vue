<script setup lang="ts">
import RichText from '@/components/site/RichText.vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import SiteSection from '@/components/site/SiteSection.vue';
import { useTranslate } from '@/composables/useTranslate';
import type { TranslatableRichText } from '@/lib/richText';
import { cn } from '@/lib/utils';
import type { RenderedBlock, TranslatableValue } from '@/types/cms';

type RichTextData = {
    eyebrow: TranslatableValue;
    title: TranslatableValue;
    width: 'narrow' | 'wide';
    align: 'left' | 'center';
};

defineProps<{
    block: RenderedBlock<RichTextData, { body: TranslatableRichText }>;
}>();

const { t, richText } = useTranslate();
</script>

<template>
    <SiteSection :settings="block.settings" v-slot="{ inverted }">
        <div
            :class="
                cn(
                    'site-container',
                    block.data.width === 'narrow' ? 'max-w-3xl' : 'max-w-5xl',
                )
            "
        >
            <SectionHeading
                :eyebrow="block.data.eyebrow"
                :title="block.data.title"
                :align="block.data.align"
                :inverted="inverted"
            />
            <RichText
                v-reveal="100"
                :text="richText(block.resolved.body)"
                :inverted="inverted"
                formatted
                :class="
                    cn(
                        'text-base md:text-lg',
                        t(block.data.title) && 'mt-8',
                        block.data.align === 'center' && 'text-center',
                        inverted ? 'text-white/80' : 'text-site-muted',
                    )
                "
            />
        </div>
    </SiteSection>
</template>

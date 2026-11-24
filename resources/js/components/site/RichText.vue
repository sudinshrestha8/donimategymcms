<script setup lang="ts">
import { CircleCheck } from '@lucide/vue';
import { computed } from 'vue';
import RichTextNodes from '@/components/site/RichTextNodes.vue';
import { legacyChunks, parseRichText, plainText } from '@/lib/richText';
import type { HtmlRichText, RichTextNode } from '@/lib/richText';
import { cn } from '@/lib/utils';

const props = defineProps<{
    text: string | HtmlRichText;
    inverted?: boolean;
    /**
     * Render formatted rich text documents saved by the CMS editor.
     * Without it the text is always treated as plain text.
     */
    formatted?: boolean;
}>();

const plain = computed(() =>
    typeof props.text === 'string' ? props.text : '',
);
const document = computed(() =>
    props.formatted ? parseRichText(plain.value) : null,
);
const html = computed(() =>
    props.formatted && typeof props.text === 'object' ? props.text.html : '',
);

/**
 * Leading and trailing empty paragraphs are left behind by the editor's Enter key,
 * so they are dropped rather than rendered as stray gaps.
 */
const nodes = computed(() => {
    const content = [...(document.value?.content ?? [])];
    const isBlank = (node: RichTextNode) =>
        node.type === 'paragraph' && plainText(node).trim() === '';

    while (content.length > 0 && isBlank(content[0])) {
        content.shift();
    }

    while (content.length > 0 && isBlank(content[content.length - 1])) {
        content.pop();
    }

    return content;
});

/**
 * Plain-text content from the CMS: blank lines separate paragraphs and
 * lines starting with "- " become bullet points. Rendered as text, never HTML.
 */
const chunks = computed(() =>
    document.value ? [] : legacyChunks(plain.value),
);
</script>

<template>
    <div class="space-y-4">
        <!-- Only HTML rebuilt by the server-side allowlist is sent as a markup object. -->
        <div v-if="html" class="cms-html" v-html="html" />
        <RichTextNodes
            v-else-if="document"
            :nodes="nodes"
            :inverted="inverted"
        />
        <template v-for="(chunk, index) in chunks" :key="index">
            <ul v-if="chunk.kind === 'list'" class="space-y-2.5">
                <li
                    v-for="item in chunk.items"
                    :key="item"
                    class="flex items-start gap-3"
                >
                    <CircleCheck
                        class="mt-0.5 size-5 shrink-0 text-site-accent"
                    />
                    <span>{{ item }}</span>
                </li>
            </ul>
            <p
                v-else
                :class="cn('leading-relaxed', inverted ? 'text-white/80' : '')"
            >
                <template
                    v-for="(line, lineIndex) in chunk.lines"
                    :key="lineIndex"
                >
                    <br v-if="lineIndex > 0" />{{ line }}
                </template>
            </p>
        </template>
    </div>
</template>

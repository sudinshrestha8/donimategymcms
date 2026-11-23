<script setup lang="ts">
import { CircleCheck } from '@lucide/vue';
import { h } from 'vue';
import type { FunctionalComponent, VNodeChild } from 'vue';
import SmartLink from '@/components/site/SmartLink.vue';
import { isSafeHref, textAlignment } from '@/lib/richText';
import type { RichTextNode, TextAlignment } from '@/lib/richText';
import { cn } from '@/lib/utils';

const props = defineProps<{
    nodes: RichTextNode[];
    inverted?: boolean;
}>();

const alignmentClasses: Record<TextAlignment, string> = {
    left: 'text-left',
    center: 'text-center',
    right: 'text-right',
    justify: 'text-justify',
};

function alignmentClass(node: RichTextNode): string | undefined {
    const alignment = textAlignment(node);

    return alignment ? alignmentClasses[alignment] : undefined;
}

function orderedListStart(node: RichTextNode): number | undefined {
    const start = node.attrs?.start;

    return typeof start === 'number' && start > 1 ? start : undefined;
}

function renderText(node: RichTextNode): VNodeChild {
    const marks = new Set((node.marks ?? []).map((mark) => mark.type));
    const href = node.marks?.find((mark) => mark.type === 'link')?.attrs?.href;
    let content: VNodeChild = node.text ?? '';

    if (marks.has('italic')) {
        content = h('em', content);
    }

    if (marks.has('bold')) {
        content = h('strong', { class: 'font-semibold' }, content);
    }

    if (typeof href === 'string' && isSafeHref(href)) {
        const label = content;

        content = h(
            SmartLink,
            {
                href,
                class: cn(
                    'font-medium underline decoration-1 underline-offset-4 transition-colors',
                    props.inverted
                        ? 'text-white hover:text-white/80'
                        : 'text-site-primary hover:text-site-primary-dark',
                ),
            },
            () => label,
        );
    }

    return content;
}

/**
 * Text is rendered as Vue text nodes, so stored content is always escaped.
 */
const InlineContent: FunctionalComponent<{ nodes: RichTextNode[] }> = (
    inline,
) =>
    inline.nodes.map((node) =>
        node.type === 'hardBreak'
            ? h('br')
            : node.type === 'text'
              ? renderText(node)
              : null,
    );
</script>

<template>
    <template v-for="(node, index) in nodes" :key="index">
        <p
            v-if="node.type === 'paragraph'"
            :class="
                cn(
                    'leading-relaxed',
                    alignmentClass(node),
                    inverted ? 'text-white/80' : '',
                )
            "
        >
            <InlineContent :nodes="node.content ?? []" />
        </p>
        <ul v-else-if="node.type === 'bulletList'" class="space-y-2.5">
            <li
                v-for="(item, itemIndex) in node.content ?? []"
                :key="itemIndex"
                class="flex items-start gap-3"
            >
                <CircleCheck class="mt-0.5 size-5 shrink-0 text-site-accent" />
                <div class="min-w-0 flex-1 space-y-2.5 text-left">
                    <RichTextNodes
                        :nodes="item.content ?? []"
                        :inverted="inverted"
                    />
                </div>
            </li>
        </ul>
        <ol
            v-else-if="node.type === 'orderedList'"
            :start="orderedListStart(node)"
            class="list-decimal space-y-2.5 pl-6 marker:font-semibold marker:text-site-accent"
        >
            <li
                v-for="(item, itemIndex) in node.content ?? []"
                :key="itemIndex"
                class="pl-1"
            >
                <div class="space-y-2.5 text-left">
                    <RichTextNodes
                        :nodes="item.content ?? []"
                        :inverted="inverted"
                    />
                </div>
            </li>
        </ol>
    </template>
</template>

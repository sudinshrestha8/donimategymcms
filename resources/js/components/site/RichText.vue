<script setup lang="ts">
import { CircleCheck } from '@lucide/vue';
import { computed } from 'vue';
import { cn } from '@/lib/utils';

const props = defineProps<{
    text: string;
    inverted?: boolean;
}>();

type Chunk =
    | { kind: 'paragraph'; lines: string[] }
    | { kind: 'list'; items: string[] };

/**
 * Plain-text content from the CMS: blank lines separate paragraphs and
 * lines starting with "- " become bullet points. Rendered as text, never HTML.
 */
const chunks = computed<Chunk[]>(() =>
    props.text
        .replace(/\r\n/g, '\n')
        .split(/\n\s*\n/)
        .map((chunk) => chunk.split('\n').filter((line) => line.trim() !== ''))
        .filter((lines) => lines.length > 0)
        .map((lines) =>
            lines.every((line) => /^\s*[-•]\s+/.test(line))
                ? {
                      kind: 'list' as const,
                      items: lines.map((line) =>
                          line.replace(/^\s*[-•]\s+/, ''),
                      ),
                  }
                : { kind: 'paragraph' as const, lines },
        ),
);
</script>

<template>
    <div class="space-y-4">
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

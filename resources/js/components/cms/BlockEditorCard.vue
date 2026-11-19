<script setup lang="ts">
import {
    ChevronDown,
    ChevronUp,
    Copy,
    Eye,
    EyeOff,
    GripVertical,
    Image as ImageIcon,
    Trash2,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import FieldList from '@/components/cms/FieldList.vue';
import DynamicIcon from '@/components/site/DynamicIcon.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { useEditingLocale } from '@/composables/useEditingLocale';
import { cn } from '@/lib/utils';
import type {
    BlockDefinition,
    FieldDefinition,
    StoredBlock,
    Translatable,
} from '@/types/cms';

const props = defineProps<{
    definition: BlockDefinition | undefined;
    settingsFields: FieldDefinition[];
    index: number;
    total: number;
    errors: Record<string, string>;
    disabled?: boolean;
}>();

const block = defineModel<StoredBlock>({ required: true });

const emit = defineEmits<{
    dragStart: [event: DragEvent];
    move: [direction: -1 | 1];
    duplicate: [];
    remove: [];
}>();

const locale = useEditingLocale();
const expanded = ref(false);
const tab = ref<'content' | 'images' | 'style'>('content');
const contentFields = computed(
    () =>
        props.definition?.fields.filter((field) => field.type !== 'image') ??
        [],
);
const imageFields = computed(
    () =>
        props.definition?.fields.filter((field) => field.type === 'image') ??
        [],
);

function showImages(): void {
    tab.value = 'images';
    expanded.value = true;
}

const errorCount = computed(
    () =>
        Object.keys(props.errors).filter((key) =>
            key.startsWith(`blocks.${props.index}.`),
        ).length,
);

const summary = computed(() => {
    for (const key of ['headline', 'title', 'eyebrow']) {
        const value = block.value.data[key] as Translatable | undefined;
        const text = value?.[locale.value] || value?.en;

        if (text) {
            return text;
        }
    }

    return '';
});
</script>

<template>
    <div
        :class="
            cn(
                'rounded-xl border bg-card shadow-xs transition',
                !block.enabled && 'opacity-60',
                errorCount > 0 && 'border-destructive',
            )
        "
    >
        <div class="flex flex-wrap items-center gap-2 p-2.5">
            <span
                v-if="!disabled"
                class="cursor-grab text-muted-foreground active:cursor-grabbing"
                title="Drag to reorder"
                draggable="true"
                @dragstart="emit('dragStart', $event)"
            >
                <GripVertical class="size-4" />
            </span>
            <button
                type="button"
                class="flex min-w-32 flex-1 items-center gap-3 rounded-md px-1 py-1 text-left hover:bg-muted/60"
                :aria-expanded="expanded"
                @click="expanded = !expanded"
            >
                <span
                    class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary"
                >
                    <DynamicIcon :name="definition?.icon" class="size-4" />
                </span>
                <span class="min-w-0">
                    <span class="flex items-center gap-2 text-sm font-semibold">
                        {{ definition?.label ?? block.type }}
                        <Badge v-if="!block.enabled" variant="secondary"
                            >Hidden</Badge
                        >
                        <Badge v-if="errorCount" variant="destructive"
                            >{{ errorCount }} error{{
                                errorCount > 1 ? 's' : ''
                            }}</Badge
                        >
                    </span>
                    <span
                        v-if="summary"
                        class="block truncate text-xs text-muted-foreground"
                        >{{ summary }}</span
                    >
                </span>
            </button>
            <Button
                v-if="imageFields.length"
                type="button"
                variant="outline"
                size="sm"
                :aria-expanded="expanded && tab === 'images'"
                @click="showImages"
            >
                <ImageIcon />
                Images
            </Button>
            <div v-if="!disabled" class="ml-auto flex items-center">
                <Button
                    type="button"
                    variant="ghost"
                    size="icon-sm"
                    :title="block.enabled ? 'Hide section' : 'Show section'"
                    @click="block = { ...block, enabled: !block.enabled }"
                >
                    <Eye v-if="block.enabled" />
                    <EyeOff v-else />
                </Button>
                <Button
                    type="button"
                    variant="ghost"
                    size="icon-sm"
                    title="Move up"
                    :disabled="index === 0"
                    @click="emit('move', -1)"
                >
                    <ChevronUp />
                </Button>
                <Button
                    type="button"
                    variant="ghost"
                    size="icon-sm"
                    title="Move down"
                    :disabled="index === total - 1"
                    @click="emit('move', 1)"
                >
                    <ChevronDown />
                </Button>
                <Button
                    type="button"
                    variant="ghost"
                    size="icon-sm"
                    title="Duplicate"
                    @click="emit('duplicate')"
                >
                    <Copy />
                </Button>
                <Button
                    type="button"
                    variant="ghost"
                    size="icon-sm"
                    title="Delete"
                    class="text-destructive"
                    @click="emit('remove')"
                >
                    <Trash2 />
                </Button>
            </div>
        </div>

        <div v-if="expanded && definition" class="border-t">
            <div class="flex gap-1 border-b px-4 pt-2">
                <button
                    v-for="option in [
                        { value: 'content', label: 'Content' },
                        { value: 'images', label: 'Images' },
                        { value: 'style', label: 'Section style' },
                    ] as const"
                    :key="option.value"
                    v-show="option.value !== 'images' || imageFields.length"
                    type="button"
                    :class="
                        cn(
                            '-mb-px border-b-2 px-3 py-2 text-sm font-medium transition',
                            tab === option.value
                                ? 'border-primary text-foreground'
                                : 'border-transparent text-muted-foreground hover:text-foreground',
                        )
                    "
                    @click="tab = option.value"
                >
                    {{ option.label }}
                </button>
            </div>
            <div class="p-5">
                <p
                    v-if="tab === 'content'"
                    class="mb-5 text-xs text-muted-foreground"
                >
                    {{ definition.description }}
                </p>
                <FieldList
                    v-if="tab !== 'style'"
                    :fields="tab === 'content' ? contentFields : imageFields"
                    :model-value="block.data"
                    :errors="errors"
                    :error-path="`blocks.${index}.data`"
                    :disabled="disabled"
                    @update:model-value="block = { ...block, data: $event }"
                />
                <FieldList
                    v-else
                    :fields="settingsFields"
                    :model-value="block.settings"
                    :errors="errors"
                    :error-path="`blocks.${index}.settings`"
                    :disabled="disabled"
                    @update:model-value="block = { ...block, settings: $event }"
                />
            </div>
        </div>
    </div>
</template>

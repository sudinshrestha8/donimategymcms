<script setup lang="ts">
import {
    ChevronDown,
    ChevronUp,
    Copy,
    GripVertical,
    Plus,
    Trash2,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import FieldList from '@/components/cms/FieldList.vue';
import { Button } from '@/components/ui/button';
import { cn } from '@/lib/utils';
import { cloneData } from '@/lib/clone';
import type { FieldDefinition, FieldValues, Translatable } from '@/types/cms';

const props = defineProps<{
    field: FieldDefinition;
    modelValue: FieldValues[];
    errors: Record<string, string>;
    errorPath: string;
    disabled?: boolean;
}>();

const emit = defineEmits<{
    'update:modelValue': [value: FieldValues[]];
}>();

const expanded = ref<Set<number>>(new Set());
const draggedIndex = ref<number | null>(null);
const dropTargetIndex = ref<number | null>(null);

const canDrag = computed(
    () =>
        props.field.reorderable &&
        !props.disabled &&
        props.modelValue.length > 1,
);

const canAdd = computed(
    () =>
        !props.field.maxItems || props.modelValue.length < props.field.maxItems,
);

function itemDefaults(): FieldValues {
    return Object.fromEntries(
        (props.field.fields ?? []).map((child) => [
            child.name,
            cloneData(child.default ?? null),
        ]),
    );
}

function summary(item: FieldValues, index: number): string {
    for (const child of props.field.fields ?? []) {
        const value = item[child.name];

        if (
            typeof value === 'string' &&
            value.trim() &&
            !['icon', 'select', 'color', 'image'].includes(child.type)
        ) {
            return value;
        }

        if (value && typeof value === 'object' && !Array.isArray(value)) {
            const text = (value as Translatable).en;

            if (text) {
                return text;
            }
        }
    }

    return `Item ${index + 1}`;
}

function hasErrors(index: number): boolean {
    const prefix = `${props.errorPath}.${index}.`;

    return Object.keys(props.errors).some((key) => key.startsWith(prefix));
}

function toggle(index: number): void {
    const next = new Set(expanded.value);

    if (next.has(index)) {
        next.delete(index);
    } else {
        next.add(index);
    }

    expanded.value = next;
}

function add(): void {
    emit('update:modelValue', [...props.modelValue, itemDefaults()]);
    expanded.value = new Set([...expanded.value, props.modelValue.length]);
}

function update(index: number, value: FieldValues): void {
    emit(
        'update:modelValue',
        props.modelValue.map((item, i) => (i === index ? value : item)),
    );
}

function remove(index: number): void {
    emit(
        'update:modelValue',
        props.modelValue.filter((_, i) => i !== index),
    );
    expanded.value = new Set();
}

function duplicate(index: number): void {
    const items = [...props.modelValue];
    items.splice(index + 1, 0, cloneData(items[index]));
    emit('update:modelValue', items);
}

function move(from: number, to: number): void {
    const length = props.modelValue.length;

    if (from === to || from < 0 || from >= length || to < 0 || to >= length) {
        return;
    }

    const items = [...props.modelValue];
    const [item] = items.splice(from, 1);
    items.splice(to, 0, item);
    emit('update:modelValue', items);
    expanded.value = new Set();
}

function startDrag(event: DragEvent, index: number): void {
    if (!canDrag.value || !event.dataTransfer) {
        event.preventDefault();
        return;
    }

    event.dataTransfer.effectAllowed = 'move';
    event.dataTransfer.setData('application/x-cms-reorder', String(index));
    draggedIndex.value = index;
}

function dragOver(event: DragEvent, index: number): void {
    if (draggedIndex.value === null || !canDrag.value) {
        return;
    }

    event.preventDefault();
    if (event.dataTransfer) {
        event.dataTransfer.dropEffect = 'move';
    }
    dropTargetIndex.value = draggedIndex.value === index ? null : index;
}

function dragLeave(event: DragEvent, index: number): void {
    if (dropTargetIndex.value !== index) {
        return;
    }

    const row = event.currentTarget;
    const next = event.relatedTarget;
    if (
        row instanceof HTMLElement &&
        next instanceof Node &&
        row.contains(next)
    ) {
        return;
    }

    dropTargetIndex.value = null;
}

function endDrag(): void {
    draggedIndex.value = null;
    dropTargetIndex.value = null;
}

function drop(event: DragEvent, index: number): void {
    if (draggedIndex.value === null || !canDrag.value) {
        return;
    }

    event.preventDefault();
    event.stopPropagation();
    move(draggedIndex.value, index);
    endDrag();
}
</script>

<template>
    <div class="space-y-2">
        <div
            v-for="(item, index) in modelValue"
            :key="index"
            :class="
                cn(
                    'rounded-lg border bg-card',
                    hasErrors(index) && 'border-destructive',
                    draggedIndex === index && 'opacity-50',
                    dropTargetIndex === index &&
                        'border-primary ring-2 ring-primary/30',
                )
            "
            @dragover="dragOver($event, index)"
            @dragleave="dragLeave($event, index)"
            @drop="drop($event, index)"
        >
            <div class="flex items-center gap-1 px-2 py-1.5">
                <span
                    v-if="canDrag"
                    class="flex size-6 shrink-0 cursor-grab items-center justify-center rounded text-muted-foreground hover:bg-muted active:cursor-grabbing"
                    title="Drag to reorder"
                    aria-hidden="true"
                    draggable="true"
                    @dragstart.stop="startDrag($event, index)"
                    @dragend.stop="endDrag"
                >
                    <GripVertical class="size-4" />
                </span>
                <button
                    type="button"
                    class="flex min-w-0 flex-1 items-center gap-2 rounded px-1.5 py-1 text-left text-sm font-medium hover:bg-muted"
                    :aria-expanded="expanded.has(index)"
                    @click="toggle(index)"
                >
                    <ChevronDown
                        :class="
                            cn(
                                'size-4 shrink-0 transition-transform',
                                !expanded.has(index) && '-rotate-90',
                            )
                        "
                    />
                    <span class="truncate">{{ summary(item, index) }}</span>
                </button>
                <template v-if="!disabled">
                    <Button
                        type="button"
                        variant="ghost"
                        size="icon-sm"
                        title="Move up"
                        :disabled="index === 0"
                        @click="move(index, index - 1)"
                    >
                        <ChevronUp />
                    </Button>
                    <Button
                        type="button"
                        variant="ghost"
                        size="icon-sm"
                        title="Move down"
                        :disabled="index === modelValue.length - 1"
                        @click="move(index, index + 1)"
                    >
                        <ChevronDown />
                    </Button>
                    <Button
                        type="button"
                        variant="ghost"
                        size="icon-sm"
                        title="Duplicate"
                        :disabled="!canAdd"
                        @click="duplicate(index)"
                    >
                        <Copy />
                    </Button>
                    <Button
                        type="button"
                        variant="ghost"
                        size="icon-sm"
                        title="Remove"
                        class="text-destructive"
                        @click="remove(index)"
                    >
                        <Trash2 />
                    </Button>
                </template>
            </div>
            <div v-if="expanded.has(index)" class="border-t p-4">
                <FieldList
                    :fields="field.fields ?? []"
                    :model-value="item"
                    :errors="errors"
                    :error-path="`${errorPath}.${index}`"
                    :disabled="disabled"
                    @update:model-value="update(index, $event)"
                />
            </div>
        </div>

        <Button
            v-if="!disabled"
            type="button"
            variant="outline"
            size="sm"
            :disabled="!canAdd"
            @click="add"
        >
            <Plus />
            Add {{ field.label.toLowerCase().replace(/s$/, '') }}
        </Button>
    </div>
</template>

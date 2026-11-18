<script setup lang="ts">
import DynamicIcon from '@/components/site/DynamicIcon.vue';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import type { BlockDefinition } from '@/types/cms';

defineProps<{
    blockTypes: BlockDefinition[];
}>();

const open = defineModel<boolean>('open', { required: true });

const emit = defineEmits<{
    select: [definition: BlockDefinition];
}>();

function select(definition: BlockDefinition): void {
    emit('select', definition);
    open.value = false;
}
</script>

<template>
    <Dialog v-model:open="open">
        <DialogContent class="sm:max-w-3xl">
            <DialogHeader>
                <DialogTitle>Add a section</DialogTitle>
                <DialogDescription
                    >Sections can be reordered, hidden and styled after
                    adding.</DialogDescription
                >
            </DialogHeader>
            <div class="grid max-h-[60vh] gap-3 overflow-y-auto sm:grid-cols-2">
                <button
                    v-for="definition in blockTypes"
                    :key="definition.type"
                    type="button"
                    class="flex items-start gap-3 rounded-lg border p-4 text-left transition hover:border-primary hover:bg-primary/5"
                    @click="select(definition)"
                >
                    <span
                        class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary"
                    >
                        <DynamicIcon :name="definition.icon" class="size-5" />
                    </span>
                    <span>
                        <span class="block text-sm font-semibold">{{
                            definition.label
                        }}</span>
                        <span
                            class="mt-0.5 block text-xs text-muted-foreground"
                            >{{ definition.description }}</span
                        >
                    </span>
                </button>
            </div>
        </DialogContent>
    </Dialog>
</template>

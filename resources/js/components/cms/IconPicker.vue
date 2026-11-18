<script setup lang="ts">
import { computed, ref } from 'vue';
import DynamicIcon from '@/components/site/DynamicIcon.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { iconNames } from '@/lib/icons';
import { cn } from '@/lib/utils';

defineProps<{
    disabled?: boolean;
}>();

const icon = defineModel<string | null>({ required: true });

const open = ref(false);
const search = ref('');

const filtered = computed(() =>
    iconNames.filter((name) =>
        name.includes(search.value.trim().toLowerCase()),
    ),
);

function choose(name: string): void {
    icon.value = name;
    open.value = false;
}
</script>

<template>
    <div class="flex items-center gap-2">
        <span
            class="flex size-9 shrink-0 items-center justify-center rounded-md border bg-muted/40"
        >
            <DynamicIcon v-if="icon" :name="icon" class="size-4" />
        </span>
        <Button
            type="button"
            variant="outline"
            class="flex-1 justify-start font-normal"
            :disabled="disabled"
            @click="open = true"
        >
            {{ icon || 'Choose icon' }}
        </Button>

        <Dialog v-model:open="open">
            <DialogContent class="sm:max-w-2xl">
                <DialogHeader>
                    <DialogTitle>Choose an icon</DialogTitle>
                    <DialogDescription
                        >Icons follow the site theme colours
                        automatically.</DialogDescription
                    >
                </DialogHeader>
                <Input v-model="search" placeholder="Search icons…" />
                <div
                    class="grid max-h-96 grid-cols-4 gap-2 overflow-y-auto sm:grid-cols-6"
                >
                    <button
                        v-for="name in filtered"
                        :key="name"
                        type="button"
                        :class="
                            cn(
                                'flex flex-col items-center gap-1.5 rounded-lg border p-3 text-[11px] text-muted-foreground transition hover:border-primary hover:text-foreground',
                                icon === name &&
                                    'border-primary bg-primary/5 text-foreground',
                            )
                        "
                        @click="choose(name)"
                    >
                        <DynamicIcon :name="name" class="size-5" />
                        <span class="w-full truncate text-center">{{
                            name
                        }}</span>
                    </button>
                </div>
            </DialogContent>
        </Dialog>
    </div>
</template>

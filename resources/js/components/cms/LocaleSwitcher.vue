<script setup lang="ts">
import { Languages } from '@lucide/vue';
import { editingLocales } from '@/composables/useEditingLocale';
import type { EditingLocale } from '@/composables/useEditingLocale';
import { cn } from '@/lib/utils';

const locale = defineModel<EditingLocale>({ required: true });
</script>

<template>
    <div
        class="inline-flex items-center gap-1 rounded-lg border bg-muted/50 p-1 text-sm"
    >
        <Languages class="mx-1.5 size-4 text-muted-foreground" />
        <button
            v-for="option in editingLocales"
            :key="option.value"
            type="button"
            :class="
                cn(
                    'rounded-md px-3 py-1 font-medium transition',
                    locale === option.value
                        ? 'bg-background text-foreground shadow-sm'
                        : 'text-muted-foreground hover:text-foreground',
                )
            "
            @click="locale = option.value"
        >
            {{ option.label }}
        </button>
    </div>
</template>

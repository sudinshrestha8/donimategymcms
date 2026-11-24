<script setup lang="ts">
import type { FormDataConvertible } from '@inertiajs/core';
import FieldInput from '@/components/cms/FieldInput.vue';
import { cn } from '@/lib/utils';
import type { FieldDefinition, FieldValues } from '@/types/cms';

const props = withDefaults(
    defineProps<{
        fields: FieldDefinition[];
        errors?: Record<string, string>;
        errorPath?: string;
        disabled?: boolean;
    }>(),
    { errors: () => ({}), errorPath: '', disabled: false },
);

const values = defineModel<FieldValues>({ required: true });

function path(name: string): string {
    return props.errorPath ? `${props.errorPath}.${name}` : name;
}

function update(name: string, value: FormDataConvertible): void {
    values.value = { ...values.value, [name]: value };
}
</script>

<template>
    <div class="grid gap-x-4 gap-y-5 sm:grid-cols-2">
        <div
            v-for="field in fields"
            :key="field.name"
            :class="
                cn(field.width === 'half' ? 'sm:col-span-1' : 'sm:col-span-2')
            "
        >
            <FieldInput
                :field="field"
                :model-value="values[field.name]"
                :values="values"
                :errors="errors"
                :error-path="path(field.name)"
                :disabled="disabled"
                @update:model-value="update(field.name, $event)"
            />
            <slot name="after-field" :field="field" />
        </div>
    </div>
</template>

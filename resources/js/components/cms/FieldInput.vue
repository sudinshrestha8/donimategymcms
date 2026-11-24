<script setup lang="ts">
import type { FormDataConvertible } from '@inertiajs/core';
import { Wand2 } from '@lucide/vue';
import { computed } from 'vue';
import type { PropType } from 'vue';
import IconPicker from '@/components/cms/IconPicker.vue';
import MediaPicker from '@/components/cms/MediaPicker.vue';
import RepeaterField from '@/components/cms/RepeaterField.vue';
import RichTextEditor from '@/components/cms/RichTextEditor.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { TEXT_ALIGNMENTS } from '@/lib/richText';
import type { TextAlignment } from '@/lib/richText';
import { cn } from '@/lib/utils';
import type { FieldDefinition, FieldValues, Translatable } from '@/types/cms';

const props = defineProps({
    field: { type: Object as PropType<FieldDefinition>, required: true },
    // Keep empty strings intact when the field can also hold a boolean.
    modelValue: {
        type: null as unknown as PropType<FormDataConvertible>,
        required: true,
    },
    values: { type: Object as PropType<FieldValues>, required: true },
    errors: {
        type: Object as PropType<Record<string, string>>,
        required: true,
    },
    errorPath: { type: String, required: true },
    disabled: Boolean,
});

const emit = defineEmits<{
    'update:modelValue': [value: FormDataConvertible];
}>();

const inputId = computed(() => `field-${props.errorPath.replace(/\./g, '-')}`);

const error = computed(
    () =>
        props.errors[props.errorPath] ??
        props.errors[`${props.errorPath}.en`] ??
        props.errors[`${props.errorPath}.np`],
);

const translation = computed<Translatable>(() =>
    props.modelValue && typeof props.modelValue === 'object'
        ? (props.modelValue as Translatable)
        : {
              en: typeof props.modelValue === 'string' ? props.modelValue : '',
              np: '',
          },
);

const textValue = computed<string>({
    get: () =>
        props.field.translatable
            ? (translation.value.en ?? '')
            : ((props.modelValue as string | null) ?? ''),
    set: (value) => {
        if (props.field.translatable) {
            emit('update:modelValue', {
                ...translation.value,
                en: value,
            });
        } else {
            emit('update:modelValue', value);
        }
    },
});

const selectValue = computed<string>({
    get: () => String(props.modelValue ?? ''),
    set: (value) => emit('update:modelValue', value || null),
});

const inheritedAlignment = computed<TextAlignment>(() => {
    const value = props.field.alignmentSource
        ? props.values[props.field.alignmentSource]
        : null;

    return TEXT_ALIGNMENTS.includes(value as TextAlignment)
        ? (value as TextAlignment)
        : 'left';
});

const inputClass =
    'w-full min-w-0 rounded-md border border-input bg-transparent px-3 py-2 text-base shadow-xs outline-none transition-[color,box-shadow] placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm dark:bg-input/30';

function slugify(value: string): string {
    return value
        .toLowerCase()
        .normalize('NFKD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
}

function generateSlug(): void {
    const source = props.values[props.field.source ?? 'title'];
    const text =
        source && typeof source === 'object'
            ? ((source as Translatable).en ?? '')
            : String(source ?? '');

    emit('update:modelValue', slugify(text));
}
</script>

<template>
    <div class="grid gap-2">
        <Label
            v-if="field.type !== 'toggle'"
            :id="`${inputId}-label`"
            :for="inputId"
        >
            {{ field.label }}
            <span v-if="field.required" class="text-destructive">*</span>
        </Label>

        <template v-if="['text', 'url'].includes(field.type)">
            <Input
                :id="inputId"
                v-model="textValue"
                :type="field.type === 'url' ? 'text' : 'text'"
                :placeholder="
                    field.placeholder ||
                    (field.type === 'url' ? '/about or https://…' : '')
                "
                :disabled="disabled"
                :aria-invalid="!!error"
            />
        </template>

        <div v-else-if="field.type === 'slug'" class="flex gap-2">
            <Input
                :id="inputId"
                v-model="textValue"
                placeholder="auto-generated-from-title"
                :disabled="disabled"
                :aria-invalid="!!error"
            />
            <Button
                type="button"
                variant="outline"
                size="icon"
                title="Generate from title"
                :disabled="disabled"
                @click="generateSlug"
            >
                <Wand2 />
            </Button>
        </div>

        <textarea
            v-else-if="field.type === 'textarea'"
            :id="inputId"
            v-model="textValue"
            :rows="field.rows ?? 3"
            :placeholder="field.placeholder ?? ''"
            :disabled="disabled"
            :aria-invalid="!!error"
            :class="inputClass"
        />

        <RichTextEditor
            v-else-if="field.type === 'rich_text'"
            :id="inputId"
            v-model="textValue"
            :labelled-by="`${inputId}-label`"
            :rows="field.rows"
            :disabled="disabled"
            :invalid="!!error"
            :inherited-alignment="inheritedAlignment"
        />

        <Input
            v-else-if="field.type === 'number'"
            :id="inputId"
            type="number"
            :model-value="(modelValue as number | null) ?? ''"
            :disabled="disabled"
            :aria-invalid="!!error"
            @update:model-value="
                emit('update:modelValue', $event === '' ? null : Number($event))
            "
        />

        <Input
            v-else-if="field.type === 'datetime'"
            :id="inputId"
            type="datetime-local"
            :model-value="(modelValue as string | null) ?? ''"
            :disabled="disabled"
            :aria-invalid="!!error"
            @update:model-value="emit('update:modelValue', $event || null)"
        />

        <label
            v-else-if="field.type === 'toggle'"
            :for="inputId"
            class="flex cursor-pointer items-center gap-3 rounded-md border border-input px-3 py-2.5"
        >
            <Checkbox
                :id="inputId"
                :model-value="!!modelValue"
                :disabled="disabled"
                @update:model-value="emit('update:modelValue', !!$event)"
            />
            <span class="text-sm font-medium">{{ field.label }}</span>
        </label>

        <select
            v-else-if="field.type === 'select'"
            :id="inputId"
            v-model="selectValue"
            :disabled="disabled"
            :aria-invalid="!!error"
            :class="cn(inputClass, 'h-9 py-1')"
        >
            <option
                v-if="!field.required || field.placeholder"
                value=""
                :disabled="field.required"
            >
                {{ field.placeholder ?? '—' }}
            </option>
            <option
                v-for="option in field.options"
                :key="option.value"
                :value="String(option.value)"
            >
                {{ option.label }}
            </option>
        </select>

        <div v-else-if="field.type === 'color'" class="flex items-center gap-2">
            <input
                type="color"
                :value="(modelValue as string) || '#000000'"
                :disabled="disabled"
                class="h-9 w-12 cursor-pointer rounded-md border border-input bg-transparent p-1"
                :aria-label="field.label"
                @input="
                    emit(
                        'update:modelValue',
                        ($event.target as HTMLInputElement).value.toUpperCase(),
                    )
                "
            />
            <Input
                :id="inputId"
                :model-value="(modelValue as string) ?? ''"
                placeholder="#1F4E9E"
                class="font-mono"
                :disabled="disabled"
                :aria-invalid="!!error"
                @update:model-value="emit('update:modelValue', $event)"
            />
        </div>

        <MediaPicker
            v-else-if="field.type === 'image'"
            :model-value="typeof modelValue === 'string' ? modelValue : null"
            :disabled="disabled"
            @update:model-value="emit('update:modelValue', $event)"
        />

        <IconPicker
            v-else-if="field.type === 'icon'"
            :model-value="(modelValue as string | null) ?? null"
            :disabled="disabled"
            @update:model-value="emit('update:modelValue', $event)"
        />

        <RepeaterField
            v-else-if="field.type === 'repeater'"
            :field="field"
            :model-value="(modelValue as FieldValues[] | null) ?? []"
            :errors="errors"
            :error-path="errorPath"
            :disabled="disabled"
            @update:model-value="emit('update:modelValue', $event)"
        />

        <p v-if="field.help" class="text-xs text-muted-foreground">
            {{ field.help }}
        </p>
        <InputError :message="error" />
    </div>
</template>

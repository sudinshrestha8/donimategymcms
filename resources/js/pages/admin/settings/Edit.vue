<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import FieldList from '@/components/cms/FieldList.vue';
import LocaleSwitcher from '@/components/cms/LocaleSwitcher.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { provideEditingLocale } from '@/composables/useEditingLocale';
import { cn } from '@/lib/utils';
import { edit, update } from '@/routes/admin/settings';
import { cloneData } from '@/lib/clone';
import type { FieldDefinition, FieldValues } from '@/types/cms';

const props = defineProps<{
    group: {
        key: string;
        label: string;
        description: string;
        fields: FieldDefinition[];
    };
    values: FieldValues;
    groups: { key: string; label: string }[];
}>();

defineOptions({
    layout: (props: { group: { key: string; label: string } }) => ({
        breadcrumbs: [
            { title: props.group.label, href: edit(props.group.key) },
        ],
    }),
});

const locale = provideEditingLocale();
const values = ref<FieldValues>(cloneData(props.values));
const form = useForm({});

function submit(): void {
    form.transform(() => values.value).put(update.url(props.group.key), {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head :title="group.label" />

    <form
        class="flex flex-1 flex-col gap-6 p-4 md:p-6"
        @submit.prevent="submit"
    >
        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading :title="group.label" :description="group.description" />
            <div class="flex items-center gap-2">
                <LocaleSwitcher v-model="locale" />
                <Button type="submit" :disabled="form.processing">
                    <Spinner v-if="form.processing" />
                    Save changes
                </Button>
            </div>
        </div>

        <nav class="flex flex-wrap gap-1 border-b">
            <Link
                v-for="item in groups"
                :key="item.key"
                :href="edit(item.key)"
                :class="
                    cn(
                        '-mb-px border-b-2 px-3 py-2 text-sm font-medium transition',
                        item.key === group.key
                            ? 'border-primary text-foreground'
                            : 'border-transparent text-muted-foreground hover:text-foreground',
                    )
                "
            >
                {{ item.label }}
            </Link>
        </nav>

        <div class="max-w-4xl rounded-xl border bg-card p-6">
            <FieldList
                v-model="values"
                :fields="group.fields"
                :errors="form.errors as Record<string, string>"
            />
        </div>
    </form>
</template>

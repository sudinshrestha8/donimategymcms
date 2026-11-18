<script setup lang="ts">
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { ExternalLink, Trash2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import FieldList from '@/components/cms/FieldList.vue';
import LocaleSwitcher from '@/components/cms/LocaleSwitcher.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { provideEditingLocale } from '@/composables/useEditingLocale';
import { destroy, index, store, update } from '@/routes/admin/collections';
import { cloneData } from '@/lib/clone';
import type {
    FieldDefinition,
    FieldValues,
    ResourceSummary,
} from '@/types/cms';

const props = defineProps<{
    resource: ResourceSummary;
    fields: FieldDefinition[];
    record: { id: number; public_url: string | null } | null;
    values: FieldValues;
}>();

defineOptions({
    layout: (props: { resource: ResourceSummary }) => ({
        breadcrumbs: [
            { title: props.resource.label, href: index(props.resource.key) },
        ],
    }),
});

const canEdit = computed(() => usePage().props.auth.can.manageContent);
const locale = provideEditingLocale();
const values = ref<FieldValues>(cloneData(props.values));
const form = useForm({});

const title = computed(() =>
    props.record
        ? `Edit ${props.resource.singularLabel.toLowerCase()}`
        : `New ${props.resource.singularLabel.toLowerCase()}`,
);

function submit(): void {
    const options = { preserveScroll: true };
    const submission = form.transform(() => values.value);

    if (props.record) {
        submission.put(
            update.url({
                collection: props.resource.key,
                record: props.record.id,
            }),
            options,
        );
    } else {
        submission.post(store.url(props.resource.key), options);
    }
}

function remove(): void {
    if (
        props.record &&
        confirm(
            `Delete this ${props.resource.singularLabel.toLowerCase()}? This cannot be undone.`,
        )
    ) {
        router.delete(
            destroy.url({
                collection: props.resource.key,
                record: props.record.id,
            }),
        );
    }
}
</script>

<template>
    <Head :title="title" />

    <form
        class="flex flex-1 flex-col gap-6 p-4 md:p-6"
        @submit.prevent="submit"
    >
        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading :title="title" :description="resource.label" />
            <div class="flex flex-wrap items-center gap-2">
                <LocaleSwitcher v-model="locale" />
                <Button v-if="record?.public_url" variant="outline" as-child>
                    <a :href="record.public_url" target="_blank" rel="noopener">
                        <ExternalLink />
                        View
                    </a>
                </Button>
                <Button
                    v-if="record && canEdit"
                    type="button"
                    variant="outline"
                    class="text-destructive"
                    @click="remove"
                >
                    <Trash2 />
                    Delete
                </Button>
                <Button
                    v-if="canEdit"
                    type="submit"
                    :disabled="form.processing"
                >
                    <Spinner v-if="form.processing" />
                    Save
                </Button>
            </div>
        </div>

        <div class="max-w-4xl rounded-xl border bg-card p-6">
            <FieldList
                v-model="values"
                :fields="fields"
                :errors="form.errors as Record<string, string>"
                :disabled="!canEdit"
            />
        </div>

        <Link
            :href="index(resource.key)"
            class="text-sm text-muted-foreground hover:text-foreground"
        >
            ← Back to {{ resource.label.toLowerCase() }}
        </Link>
    </form>
</template>

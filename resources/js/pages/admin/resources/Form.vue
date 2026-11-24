<script setup lang="ts">
import { Head, Link, router, useForm, useHttp, usePage } from '@inertiajs/vue3';
import { ExternalLink, Plus, Trash2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import FieldList from '@/components/cms/FieldList.vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { cloneData } from '@/lib/clone';
import { destroy, index, store, update } from '@/routes/admin/collections';
import { store as storeCategory } from '@/routes/admin/post-categories';
import type {
    FieldDefinition,
    FieldOption,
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
const values = ref<FieldValues>(cloneData(props.values));
const form = useForm({});
const categoryDialogOpen = ref(false);
const categoryForm = useHttp<{ name: string }, FieldOption>({ name: '' });
const addedCategories = ref<FieldOption[]>([]);

const fields = computed(() =>
    props.fields.map((field) => {
        if (props.resource.key !== 'posts' || field.name !== 'category') {
            return field;
        }

        const options = field.options ?? [];
        const existingValues = new Set(
            options.map((option) => String(option.value)),
        );
        return {
            ...field,
            options: [
                ...options,
                ...addedCategories.value.filter(
                    (added) => !existingValues.has(String(added.value)),
                ),
            ],
        };
    }),
);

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

async function addCategory(): Promise<void> {
    if (categoryForm.processing) {
        return;
    }

    categoryForm.clearErrors();

    try {
        const category = await categoryForm.post(storeCategory.url());

        if (category) {
            addedCategories.value.push(category);
            values.value = { ...values.value, category: category.value };
            categoryForm.name = '';
            categoryDialogOpen.value = false;
        }
    } catch {
        categoryForm.setError(
            'name',
            'Could not add the category. Please try again.',
        );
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
    <form
        class="flex flex-1 flex-col gap-6 p-4 md:p-6"
        @submit.prevent="submit"
    >
        <Head :title="title" />

        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading :title="title" :description="resource.label" />
            <div class="flex flex-wrap items-center gap-2">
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
            >
                <template #after-field="{ field }">
                    <Dialog
                        v-if="
                            canEdit &&
                            resource.key === 'posts' &&
                            field.name === 'category'
                        "
                        v-model:open="categoryDialogOpen"
                    >
                        <DialogTrigger as-child>
                            <Button
                                type="button"
                                variant="outline"
                                size="sm"
                                class="mt-2"
                                :disabled="form.processing"
                            >
                                <Plus />
                                Add category
                            </Button>
                        </DialogTrigger>
                        <DialogContent>
                            <DialogHeader>
                                <DialogTitle>Add category</DialogTitle>
                                <DialogDescription>
                                    The new category will be selected for this
                                    post and available for future posts.
                                </DialogDescription>
                            </DialogHeader>

                            <form
                                class="grid gap-4"
                                @submit.stop.prevent="addCategory"
                            >
                                <div class="grid gap-2">
                                    <Label for="category-name"
                                        >Category name</Label
                                    >
                                    <Input
                                        id="category-name"
                                        v-model="categoryForm.name"
                                        required
                                        maxlength="80"
                                        :disabled="categoryForm.processing"
                                        :aria-invalid="
                                            !!categoryForm.errors.name
                                        "
                                        aria-describedby="category-name-error"
                                    />
                                    <InputError
                                        id="category-name-error"
                                        :message="categoryForm.errors.name"
                                    />
                                </div>
                                <DialogFooter>
                                    <Button
                                        type="submit"
                                        :disabled="categoryForm.processing"
                                    >
                                        <Spinner
                                            v-if="categoryForm.processing"
                                        />
                                        Add category
                                    </Button>
                                </DialogFooter>
                            </form>
                        </DialogContent>
                    </Dialog>
                </template>
            </FieldList>
        </div>

        <Link
            :href="index(resource.key)"
            class="text-sm text-muted-foreground hover:text-foreground"
        >
            ← Back to {{ resource.label.toLowerCase() }}
        </Link>
    </form>
</template>

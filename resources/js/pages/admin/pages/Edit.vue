<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ExternalLink, LayoutTemplate, Plus } from '@lucide/vue';
import { computed, ref } from 'vue';
import BlockEditorCard from '@/components/cms/BlockEditorCard.vue';
import BlockLibrary from '@/components/cms/BlockLibrary.vue';
import LocaleSwitcher from '@/components/cms/LocaleSwitcher.vue';
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { provideEditingLocale } from '@/composables/useEditingLocale';
import { cloneData } from '@/lib/clone';
import { index as pagesIndex, store, update } from '@/routes/admin/pages';
import type {
    BlockDefinition,
    FieldDefinition,
    StoredBlock,
    Translatable,
} from '@/types/cms';

const props = defineProps<{
    page: {
        id: number;
        title: Translatable;
        slug: string;
        status: string;
        seo: { title?: Translatable; description?: Translatable };
        blocks: StoredBlock[];
        is_home: boolean;
        url: string;
    } | null;
    blockTypes: BlockDefinition[];
    settingsFields: FieldDefinition[];
    statuses: { value: string; label: string }[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Pages', href: pagesIndex() }],
    },
});

const canEdit = computed(() => usePage().props.auth.can.manageContent);
const locale = provideEditingLocale();
const libraryOpen = ref(false);
const draggingIndex = ref<number | null>(null);

type LocalizedText = Record<string, string>;

type PageForm = {
    title: LocalizedText;
    slug: string;
    status: string;
    seo: { title: LocalizedText; description: LocalizedText };
};

function localized(value?: Translatable): LocalizedText {
    return {
        en: value?.en ?? '',
        np: value?.np ?? '',
    };
}

const form = useForm<PageForm>({
    title: localized(props.page?.title),
    slug: props.page?.slug ?? '',
    status: props.page?.status ?? 'draft',
    seo: {
        title: localized(props.page?.seo.title),
        description: localized(props.page?.seo.description),
    },
});

/**
 * Blocks live outside useForm because their deeply nested data exceeds Inertia's form type recursion.
 */
const blocks = ref<StoredBlock[]>(cloneData(props.page?.blocks ?? []));
const savedBlocks = ref(JSON.stringify(blocks.value));
const isDirty = computed(
    () => form.isDirty || JSON.stringify(blocks.value) !== savedBlocks.value,
);

const definitions = computed(
    () =>
        new Map(
            props.blockTypes.map((definition) => [definition.type, definition]),
        ),
);

const errors = computed(() => form.errors as Record<string, string>);

function addBlock(definition: BlockDefinition): void {
    blocks.value.push({
        id: crypto.randomUUID(),
        type: definition.type,
        enabled: true,
        settings: cloneData(definition.settingsDefaults),
        data: cloneData(definition.defaults),
    });
}

function moveBlock(from: number, to: number): void {
    if (to < 0 || to >= blocks.value.length || from === to) {
        return;
    }

    const [block] = blocks.value.splice(from, 1);
    blocks.value.splice(to, 0, block);
}

function duplicateBlock(index: number): void {
    blocks.value.splice(index + 1, 0, {
        ...cloneData(blocks.value[index]),
        id: crypto.randomUUID(),
    });
}

function removeBlock(index: number): void {
    if (confirm('Delete this section? This cannot be undone after saving.')) {
        blocks.value.splice(index, 1);
    }
}

function onDragStart(event: DragEvent, index: number): void {
    if (!(event.target as HTMLElement).closest('[data-drag-handle]')) {
        event.preventDefault();

        return;
    }

    draggingIndex.value = index;
    event.dataTransfer?.setData('text/plain', String(index));
}

function onDrop(index: number): void {
    if (draggingIndex.value !== null) {
        moveBlock(draggingIndex.value, index);
    }

    draggingIndex.value = null;
}

function slugify(value: string): string {
    return value
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
}

function onTitleInput(value: string | number): void {
    const text = String(value);
    const previousSlug = slugify(form.title[locale.value] ?? '');

    form.title = { ...form.title, [locale.value]: text };

    if (
        !props.page &&
        locale.value === 'en' &&
        (form.slug === '' || form.slug === previousSlug)
    ) {
        form.slug = slugify(text);
    }
}

function submit(): void {
    const submission = form.transform((data) => ({
        ...data,
        blocks: blocks.value,
    }));

    if (props.page) {
        submission.put(update.url(props.page.id), {
            preserveScroll: true,
            onSuccess: () => {
                form.defaults();
                savedBlocks.value = JSON.stringify(blocks.value);
            },
        });
    } else {
        submission.post(store.url());
    }
}
</script>

<template>
    <Head :title="page ? `Edit: ${page.title.en}` : 'New page'" />

    <form
        class="flex flex-1 flex-col gap-6 p-4 md:p-6"
        @submit.prevent="submit"
    >
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="flex items-center gap-2 text-xl font-semibold">
                    {{ page ? form.title.en || 'Untitled page' : 'New page' }}
                    <Badge v-if="page?.is_home" variant="secondary"
                        >Home page</Badge
                    >
                    <Badge v-if="isDirty" variant="outline"
                        >Unsaved changes</Badge
                    >
                </h1>
                <p class="text-sm text-muted-foreground">
                    Build the page from sections. Drag, hide or restyle each
                    one.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <LocaleSwitcher v-model="locale" />
                <Button v-if="page" variant="outline" as-child>
                    <a :href="page.url" target="_blank" rel="noopener">
                        <ExternalLink />
                        View
                    </a>
                </Button>
                <Button
                    v-if="canEdit"
                    type="submit"
                    :disabled="form.processing"
                >
                    <Spinner v-if="form.processing" />
                    Save page
                </Button>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">
            <div class="space-y-3">
                <div
                    v-for="(block, index) in blocks"
                    :key="block.id"
                    :draggable="canEdit"
                    :class="draggingIndex === index ? 'opacity-40' : ''"
                    @dragstart="onDragStart($event, index)"
                    @dragover.prevent
                    @drop.prevent="onDrop(index)"
                    @dragend="draggingIndex = null"
                >
                    <BlockEditorCard
                        v-model="blocks[index]"
                        :definition="definitions.get(block.type)"
                        :settings-fields="settingsFields"
                        :index="index"
                        :total="blocks.length"
                        :errors="errors"
                        :disabled="!canEdit"
                        @move="moveBlock(index, index + $event)"
                        @duplicate="duplicateBlock(index)"
                        @remove="removeBlock(index)"
                    />
                </div>

                <div
                    v-if="!blocks.length"
                    class="flex flex-col items-center justify-center rounded-xl border border-dashed py-16 text-center"
                >
                    <LayoutTemplate class="size-8 text-muted-foreground" />
                    <p class="mt-3 font-medium">
                        This page has no sections yet
                    </p>
                    <p class="text-sm text-muted-foreground">
                        Add a hero, text or any other section to get started.
                    </p>
                </div>

                <Button
                    v-if="canEdit"
                    type="button"
                    variant="outline"
                    class="w-full border-dashed"
                    @click="libraryOpen = true"
                >
                    <Plus />
                    Add section
                </Button>
                <InputError :message="errors.blocks" />
            </div>

            <aside class="space-y-5">
                <div class="space-y-4 rounded-xl border bg-card p-5">
                    <h2 class="font-semibold">Page settings</h2>
                    <div class="grid gap-2">
                        <Label for="page-title"
                            >Title ({{ locale.toUpperCase() }})</Label
                        >
                        <Input
                            id="page-title"
                            :model-value="form.title[locale] ?? ''"
                            :placeholder="
                                locale === 'np' ? (form.title.en ?? '') : ''
                            "
                            :disabled="!canEdit"
                            @update:model-value="onTitleInput"
                        />
                        <InputError
                            :message="
                                form.errors[
                                    'title.en' as keyof typeof form.errors
                                ]
                            "
                        />
                    </div>
                    <div class="grid gap-2">
                        <Label for="page-slug">URL slug</Label>
                        <div
                            class="flex items-center rounded-md border border-input pl-3 text-sm text-muted-foreground focus-within:ring-[3px] focus-within:ring-ring/50"
                        >
                            /
                            <input
                                id="page-slug"
                                v-model="form.slug"
                                class="h-9 w-full bg-transparent px-1 text-foreground outline-none"
                                :disabled="!canEdit || page?.is_home"
                            />
                        </div>
                        <InputError :message="form.errors.slug" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="page-status">Status</Label>
                        <select
                            id="page-status"
                            v-model="form.status"
                            :disabled="!canEdit"
                            class="h-9 rounded-md border border-input bg-transparent px-3 text-sm dark:bg-input/30"
                        >
                            <option
                                v-for="status in statuses"
                                :key="status.value"
                                :value="status.value"
                            >
                                {{ status.label }}
                            </option>
                        </select>
                    </div>
                </div>

                <div class="space-y-4 rounded-xl border bg-card p-5">
                    <h2 class="font-semibold">Search engines</h2>
                    <div class="grid gap-2">
                        <Label for="seo-title"
                            >SEO title ({{ locale.toUpperCase() }})</Label
                        >
                        <Input
                            id="seo-title"
                            v-model="form.seo.title[locale]"
                            :disabled="!canEdit"
                            maxlength="70"
                        />
                        <InputError
                            :message="
                                form.errors[
                                    'seo.title.en' as keyof typeof form.errors
                                ]
                            "
                        />
                    </div>
                    <div class="grid gap-2">
                        <Label for="seo-description"
                            >Description ({{ locale.toUpperCase() }})</Label
                        >
                        <textarea
                            id="seo-description"
                            v-model="form.seo.description[locale]"
                            rows="3"
                            maxlength="300"
                            :disabled="!canEdit"
                            class="rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50 dark:bg-input/30"
                        />
                    </div>
                </div>

                <Link
                    :href="pagesIndex()"
                    class="block text-sm text-muted-foreground hover:text-foreground"
                    >← Back to all pages</Link
                >
            </aside>
        </div>

        <BlockLibrary
            v-model:open="libraryOpen"
            :block-types="blockTypes"
            @select="addBlock"
        />
    </form>
</template>

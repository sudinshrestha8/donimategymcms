<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    Check,
    ExternalLink,
    Pencil,
    Plus,
    Search,
    Trash2,
    X,
} from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { useTranslate } from '@/composables/useTranslate';
import { create, destroy, edit, index } from '@/routes/admin/collections';
import type { Paginated, ResourceSummary } from '@/types/cms';

const props = defineProps<{
    resource: ResourceSummary;
    columns: { name: string; label: string; type: string }[];
    records: Paginated<
        Record<string, unknown> & { id: number; public_url: string | null }
    >;
    filters: { search: string };
}>();

defineOptions({
    layout: (props: { resource: ResourceSummary }) => ({
        breadcrumbs: [
            { title: props.resource.label, href: index(props.resource.key) },
        ],
    }),
});

const { mediaUrl } = useTranslate();
const canEdit = computed(() => usePage().props.auth.can.manageContent);
const search = ref(props.filters.search);

let searchTimer: ReturnType<typeof setTimeout> | undefined;

watch(search, (value) => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        router.get(
            index.url(props.resource.key),
            value ? { search: value } : {},
            {
                preserveState: true,
                replace: true,
            },
        );
    }, 300);
});

function remove(id: number): void {
    if (
        confirm(
            `Delete this ${props.resource.singularLabel.toLowerCase()}? This cannot be undone.`,
        )
    ) {
        router.delete(
            destroy.url({ collection: props.resource.key, record: id }),
            { preserveScroll: true },
        );
    }
}
</script>

<template>
    <Head :title="resource.label" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading
                :title="resource.label"
                :description="`${records.total} ${records.total === 1 ? resource.singularLabel.toLowerCase() : resource.label.toLowerCase()}`"
            />
            <Button v-if="canEdit" as-child>
                <Link :href="create(resource.key)">
                    <Plus />
                    New {{ resource.singularLabel.toLowerCase() }}
                </Link>
            </Button>
        </div>

        <div class="relative max-w-sm">
            <Search
                class="absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
            />
            <Input v-model="search" placeholder="Search…" class="pl-9" />
        </div>

        <div class="overflow-x-auto rounded-xl border bg-card">
            <table class="w-full text-sm">
                <thead
                    class="border-b bg-muted/40 text-left text-xs tracking-wide text-muted-foreground uppercase"
                >
                    <tr>
                        <th
                            v-for="column in columns"
                            :key="column.name"
                            class="px-4 py-3 font-medium whitespace-nowrap"
                        >
                            {{ column.label }}
                        </th>
                        <th class="px-4 py-3" />
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr
                        v-for="record in records.data"
                        :key="record.id"
                        class="hover:bg-muted/30"
                    >
                        <td
                            v-for="column in columns"
                            :key="column.name"
                            class="px-4 py-3"
                        >
                            <template v-if="column.type === 'image'">
                                <img
                                    v-if="record[column.name]"
                                    :src="
                                        mediaUrl(
                                            record[column.name] as string,
                                        ) ?? undefined
                                    "
                                    alt=""
                                    class="size-10 rounded-md border object-cover"
                                />
                                <span
                                    v-else
                                    class="block size-10 rounded-md bg-muted"
                                />
                            </template>
                            <template v-else-if="column.type === 'boolean'">
                                <Check
                                    v-if="record[column.name]"
                                    class="size-4 text-emerald-600"
                                />
                                <X
                                    v-else
                                    class="size-4 text-muted-foreground"
                                />
                            </template>
                            <Badge
                                v-else-if="column.type === 'badge'"
                                variant="outline"
                                >{{ record[column.name] }}</Badge
                            >
                            <Link
                                v-else-if="
                                    column.name ===
                                    columns.find((c) => c.type === 'text')?.name
                                "
                                :href="
                                    edit({
                                        collection: resource.key,
                                        record: record.id,
                                    })
                                "
                                class="font-medium hover:underline"
                            >
                                {{ record[column.name] || '—' }}
                            </Link>
                            <span v-else class="text-muted-foreground">{{
                                record[column.name] ?? '—'
                            }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                <Button
                                    v-if="record.public_url"
                                    variant="ghost"
                                    size="icon-sm"
                                    as-child
                                    title="View on site"
                                >
                                    <a
                                        :href="record.public_url"
                                        target="_blank"
                                        rel="noopener"
                                        ><ExternalLink
                                    /></a>
                                </Button>
                                <Button
                                    variant="ghost"
                                    size="icon-sm"
                                    as-child
                                    title="Edit"
                                >
                                    <Link
                                        :href="
                                            edit({
                                                collection: resource.key,
                                                record: record.id,
                                            })
                                        "
                                        ><Pencil
                                    /></Link>
                                </Button>
                                <Button
                                    v-if="canEdit"
                                    variant="ghost"
                                    size="icon-sm"
                                    title="Delete"
                                    class="text-destructive"
                                    @click="remove(record.id)"
                                >
                                    <Trash2 />
                                </Button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!records.data.length">
                        <td
                            :colspan="columns.length + 1"
                            class="px-4 py-12 text-center text-muted-foreground"
                        >
                            Nothing here yet.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <nav v-if="records.last_page > 1" class="flex flex-wrap gap-1">
            <template v-for="link in records.links" :key="link.label">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    preserve-scroll
                    :class="[
                        'rounded-md border px-3 py-1.5 text-sm',
                        link.active
                            ? 'border-primary bg-primary text-primary-foreground'
                            : 'hover:bg-muted',
                    ]"
                >
                    <span v-html="link.label" />
                </Link>
                <span
                    v-else
                    class="rounded-md border px-3 py-1.5 text-sm text-muted-foreground"
                    v-html="link.label"
                />
            </template>
        </nav>
    </div>
</template>

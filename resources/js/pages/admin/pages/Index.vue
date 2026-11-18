<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    Copy,
    ExternalLink,
    FileText,
    Pencil,
    Plus,
    Trash2,
} from '@lucide/vue';
import { computed } from 'vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { create, destroy, duplicate, edit, index } from '@/routes/admin/pages';

defineProps<{
    pages: {
        id: number;
        title: string;
        slug: string;
        status: string;
        is_home: boolean;
        blocks_count: number;
        url: string;
        updated_at: string | null;
    }[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Pages', href: index() }],
    },
});

const canEdit = computed(() => usePage().props.auth.can.manageContent);

function duplicatePage(id: number): void {
    router.post(duplicate.url(id));
}

function deletePage(id: number, title: string): void {
    if (confirm(`Delete "${title}"? This cannot be undone.`)) {
        router.delete(destroy.url(id));
    }
}
</script>

<template>
    <Head title="Pages" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading
                title="Pages"
                description="Every page is built from reorderable sections."
            />
            <Button v-if="canEdit" as-child>
                <Link :href="create()">
                    <Plus />
                    New page
                </Link>
            </Button>
        </div>

        <div class="overflow-hidden rounded-xl border bg-card">
            <table class="w-full text-sm">
                <thead
                    class="border-b bg-muted/40 text-left text-xs tracking-wide text-muted-foreground uppercase"
                >
                    <tr>
                        <th class="px-4 py-3 font-medium">Page</th>
                        <th class="hidden px-4 py-3 font-medium md:table-cell">
                            Sections
                        </th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="hidden px-4 py-3 font-medium md:table-cell">
                            Updated
                        </th>
                        <th class="px-4 py-3" />
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr
                        v-for="page in pages"
                        :key="page.id"
                        class="hover:bg-muted/30"
                    >
                        <td class="px-4 py-3">
                            <Link
                                :href="edit(page.id)"
                                class="flex items-center gap-3"
                            >
                                <span
                                    class="flex size-9 items-center justify-center rounded-lg bg-primary/10 text-primary"
                                >
                                    <FileText class="size-4" />
                                </span>
                                <span>
                                    <span
                                        class="flex items-center gap-2 font-medium"
                                    >
                                        {{ page.title }}
                                        <Badge
                                            v-if="page.is_home"
                                            variant="secondary"
                                            >Home</Badge
                                        >
                                    </span>
                                    <span class="text-xs text-muted-foreground"
                                        >/{{
                                            page.is_home ? '' : page.slug
                                        }}</span
                                    >
                                </span>
                            </Link>
                        </td>
                        <td
                            class="hidden px-4 py-3 text-muted-foreground md:table-cell"
                        >
                            {{ page.blocks_count }}
                        </td>
                        <td class="px-4 py-3">
                            <Badge
                                :variant="
                                    page.status === 'published'
                                        ? 'default'
                                        : 'outline'
                                "
                                class="capitalize"
                            >
                                {{ page.status }}
                            </Badge>
                        </td>
                        <td
                            class="hidden px-4 py-3 text-muted-foreground md:table-cell"
                        >
                            {{ page.updated_at }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                <Button
                                    variant="ghost"
                                    size="icon-sm"
                                    as-child
                                    title="View"
                                >
                                    <a
                                        :href="page.url"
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
                                    <Link :href="edit(page.id)"
                                        ><Pencil
                                    /></Link>
                                </Button>
                                <template v-if="canEdit">
                                    <Button
                                        variant="ghost"
                                        size="icon-sm"
                                        title="Duplicate"
                                        @click="duplicatePage(page.id)"
                                    >
                                        <Copy />
                                    </Button>
                                    <Button
                                        v-if="!page.is_home"
                                        variant="ghost"
                                        size="icon-sm"
                                        title="Delete"
                                        class="text-destructive"
                                        @click="deletePage(page.id, page.title)"
                                    >
                                        <Trash2 />
                                    </Button>
                                </template>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

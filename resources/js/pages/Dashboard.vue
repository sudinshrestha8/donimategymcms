<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    Boxes,
    Briefcase,
    ExternalLink,
    FileText,
    Handshake,
    Image,
    Newspaper,
} from '@lucide/vue';
import type { LucideIcon } from '@lucide/vue';
import { computed } from 'vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { dashboard, home } from '@/routes';
import { index as collectionsIndex } from '@/routes/admin/collections';
import { index as mediaIndex } from '@/routes/admin/media';
import { edit as pageEdit, index as pagesIndex } from '@/routes/admin/pages';

const props = defineProps<{
    counts: Record<
        'pages' | 'projects' | 'posts' | 'brands' | 'clients' | 'media',
        number
    >;
    recentPages: {
        id: number;
        title: string;
        status: string;
        updated_at: string | null;
    }[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Dashboard', href: dashboard() }],
    },
});

const user = computed(() => usePage().props.auth.user);

const cards = computed<
    { label: string; count: number; icon: LucideIcon; href: string }[]
>(() => [
    {
        label: 'Pages',
        count: props.counts.pages,
        icon: FileText,
        href: pagesIndex.url(),
    },
    {
        label: 'Projects',
        count: props.counts.projects,
        icon: Briefcase,
        href: collectionsIndex.url('projects'),
    },
    {
        label: 'News posts',
        count: props.counts.posts,
        icon: Newspaper,
        href: collectionsIndex.url('posts'),
    },
    {
        label: 'Brands',
        count: props.counts.brands,
        icon: Boxes,
        href: collectionsIndex.url('brands'),
    },
    {
        label: 'Clients',
        count: props.counts.clients,
        icon: Handshake,
        href: collectionsIndex.url('clients'),
    },
    {
        label: 'Media files',
        count: props.counts.media,
        icon: Image,
        href: mediaIndex.url(),
    },
]);
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading
                :title="`Welcome back, ${user.name.split(' ')[0]}`"
                description="Manage everything visitors see on the website."
            />
            <a
                :href="home.url()"
                target="_blank"
                rel="noopener"
                class="inline-flex items-center gap-2 text-sm font-medium text-primary hover:underline"
            >
                View website
                <ExternalLink class="size-4" />
            </a>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <Link
                v-for="card in cards"
                :key="card.label"
                :href="card.href"
                class="flex items-center gap-4 rounded-xl border bg-card p-5 transition hover:border-primary/40 hover:shadow-sm"
            >
                <span
                    class="flex size-11 items-center justify-center rounded-lg bg-primary/10 text-primary"
                >
                    <component :is="card.icon" class="size-5" />
                </span>
                <span>
                    <span class="block text-2xl font-semibold">{{
                        card.count
                    }}</span>
                    <span class="text-sm text-muted-foreground">{{
                        card.label
                    }}</span>
                </span>
            </Link>
        </div>

        <div class="rounded-xl border bg-card">
            <h2 class="border-b px-5 py-4 font-semibold">
                Recently edited pages
            </h2>
            <ul class="divide-y">
                <li v-for="page in recentPages" :key="page.id">
                    <Link
                        :href="pageEdit(page.id)"
                        class="flex items-center justify-between gap-4 px-5 py-3 hover:bg-muted/40"
                    >
                        <span class="font-medium">{{ page.title }}</span>
                        <span
                            class="flex items-center gap-3 text-sm text-muted-foreground"
                        >
                            {{ page.updated_at }}
                            <Badge
                                :variant="
                                    page.status === 'published'
                                        ? 'default'
                                        : 'outline'
                                "
                                class="capitalize"
                                >{{ page.status }}</Badge
                            >
                        </span>
                    </Link>
                </li>
            </ul>
        </div>
    </div>
</template>

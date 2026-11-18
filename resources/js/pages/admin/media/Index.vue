<script setup lang="ts">
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { Copy, Trash2, Upload } from '@lucide/vue';
import { computed } from 'vue';
import { toast } from 'vue-sonner';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { destroy, index, store, update } from '@/routes/admin/media';
import type { MediaItem, Paginated } from '@/types/cms';

defineProps<{
    media: Paginated<MediaItem>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Media library', href: index() }],
    },
});

const canEdit = computed(() => usePage().props.auth.can.manageContent);
const upload = useForm<{ file: File | null }>({ file: null });

function onFileSelected(event: Event): void {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];
    input.value = '';

    if (!file || upload.processing) {
        return;
    }

    upload.clearErrors();
    upload.file = file;
    upload.post(store.url(), {
        preserveScroll: true,
        onSuccess: () => upload.defaults('file', null),
        onHttpException: (response) => {
            upload.setError(
                'file',
                response.status === 413
                    ? 'The image exceeds the server’s upload limit. Choose a smaller image.'
                    : 'The image could not be uploaded. Please try again.',
            );

            return false;
        },
        onNetworkError: () => {
            upload.setError(
                'file',
                'The image could not be uploaded. Check your connection and try again.',
            );

            return false;
        },
        onFinish: () => upload.reset('file'),
    });
}

function saveAlt(item: MediaItem, alt: string): void {
    if (alt === (item.alt ?? '')) {
        return;
    }

    router.patch(update.url(item.id), { alt }, { preserveScroll: true });
}

function copyPath(item: MediaItem): void {
    void navigator.clipboard.writeText(item.url);
    toast.success('Image link copied.');
}

function remove(item: MediaItem): void {
    if (
        confirm(
            `Delete ${item.filename}? Pages using it will show an empty image.`,
        )
    ) {
        router.delete(destroy.url(item.id), { preserveScroll: true });
    }
}

function formatSize(bytes: number): string {
    return bytes > 1024 * 1024
        ? `${(bytes / 1024 / 1024).toFixed(1)} MB`
        : `${Math.round(bytes / 1024)} KB`;
}
</script>

<template>
    <Head title="Media library" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading
                title="Media library"
                description="Images used across the website. Add alt text for accessibility."
            />
            <label
                v-if="canEdit"
                class="inline-flex h-9 cursor-pointer items-center gap-2 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90"
            >
                <Spinner v-if="upload.processing" />
                <Upload v-else class="size-4" />
                {{ upload.processing ? 'Uploading…' : 'Upload image' }}
                <input
                    type="file"
                    accept="image/jpeg,image/png,image/webp,image/gif"
                    class="sr-only"
                    :disabled="upload.processing"
                    @change="onFileSelected"
                />
            </label>
        </div>
        <InputError role="alert" :message="upload.errors.file" />

        <div
            class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6"
        >
            <div
                v-for="item in media.data"
                :key="item.id"
                class="overflow-hidden rounded-xl border bg-card"
            >
                <img
                    :src="item.url"
                    :alt="item.alt ?? ''"
                    class="aspect-square w-full bg-muted object-cover"
                    loading="lazy"
                />
                <div class="space-y-2 p-3">
                    <p
                        class="truncate text-xs font-medium"
                        :title="item.filename"
                    >
                        {{ item.filename }}
                    </p>
                    <p class="text-[11px] text-muted-foreground">
                        <template v-if="item.width"
                            >{{ item.width }}×{{ item.height }} · </template
                        >{{ formatSize(item.size) }}
                    </p>
                    <input
                        :value="item.alt ?? ''"
                        placeholder="Alt text"
                        :disabled="!canEdit"
                        class="h-8 w-full rounded-md border border-input bg-transparent px-2 text-xs outline-none focus-visible:ring-2 focus-visible:ring-ring/50"
                        @change="
                            saveAlt(
                                item,
                                ($event.target as HTMLInputElement).value,
                            )
                        "
                    />
                    <div class="flex justify-end gap-1">
                        <Button
                            variant="ghost"
                            size="icon-sm"
                            title="Copy link"
                            @click="copyPath(item)"
                        >
                            <Copy />
                        </Button>
                        <Button
                            v-if="canEdit"
                            variant="ghost"
                            size="icon-sm"
                            title="Delete"
                            class="text-destructive"
                            @click="remove(item)"
                        >
                            <Trash2 />
                        </Button>
                    </div>
                </div>
            </div>
        </div>

        <p
            v-if="!media.data.length"
            class="rounded-xl border border-dashed py-16 text-center text-sm text-muted-foreground"
        >
            No images uploaded yet.
        </p>

        <nav v-if="media.last_page > 1" class="flex gap-2">
            <Button
                v-if="media.prev_page_url"
                variant="outline"
                size="sm"
                as-child
            >
                <Link :href="media.prev_page_url" preserve-scroll
                    >Previous</Link
                >
            </Button>
            <Button
                v-if="media.next_page_url"
                variant="outline"
                size="sm"
                as-child
            >
                <Link :href="media.next_page_url" preserve-scroll>Next</Link>
            </Button>
        </nav>
    </div>
</template>

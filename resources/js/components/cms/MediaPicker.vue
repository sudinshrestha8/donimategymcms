<script setup lang="ts">
import { HttpResponseError } from '@inertiajs/core';
import { useHttp } from '@inertiajs/vue3';
import { ImagePlus, Search, Trash2, Upload } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { useTranslate } from '@/composables/useTranslate';
import { cn } from '@/lib/utils';
import { library, store } from '@/routes/admin/media';
import type { MediaItem, Paginated } from '@/types/cms';

defineProps<{
    disabled?: boolean;
}>();

const path = defineModel<string | null>({ required: true });

const { mediaUrl } = useTranslate();

const open = ref(false);
const fileInput = ref<HTMLInputElement | null>(null);
const search = ref('');
const items = ref<MediaItem[]>([]);
const nextPage = ref<number | null>(1);

const listing = useHttp<Record<string, never>, Paginated<MediaItem>>({});
const upload = useHttp<{ file: File | null }, MediaItem>({ file: null });

const preview = computed(() => mediaUrl(path.value));
const acceptedImageTypes = 'image/jpeg,image/png,image/webp,image/gif';

async function load(reset = false): Promise<void> {
    if (reset) {
        items.value = [];
        nextPage.value = 1;
    }

    if (nextPage.value === null) {
        return;
    }

    const response = await listing.get(
        library.url({
            query: { page: nextPage.value, search: search.value || undefined },
        }),
    );

    items.value = [...items.value, ...response.data];
    nextPage.value =
        response.current_page < response.last_page
            ? response.current_page + 1
            : null;
}

function openLibrary(): void {
    upload.clearErrors();
    open.value = true;
    void load(true);
}

let searchTimer: ReturnType<typeof setTimeout> | undefined;

watch(search, () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => void load(true), 300);
});

async function onFileSelected(event: Event): Promise<void> {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];
    input.value = '';

    if (!file || upload.processing) {
        return;
    }

    upload.clearErrors();
    upload.file = file;

    try {
        const media = await upload.post(store.url(), {
            onSuccess: () => upload.defaults('file', null),
        });

        if (media?.path) {
            items.value = [media, ...items.value];
            choose(media);
        } else if (!upload.errors.file) {
            upload.setError(
                'file',
                'The server did not return an uploaded image.',
            );
        }
    } catch (error) {
        const status =
            error instanceof HttpResponseError ? error.response.status : null;

        if (status === 413) {
            upload.setError(
                'file',
                'The image exceeds the server’s upload limit. Choose a smaller image.',
            );
        } else if (status === 401 || status === 419) {
            upload.setError(
                'file',
                'Your session has expired. Sign in again and retry the upload.',
            );
        } else {
            upload.setError(
                'file',
                'The image could not be uploaded. Please try again.',
            );
        }
    } finally {
        upload.reset('file');
    }
}

function choose(media: MediaItem): void {
    path.value = media.path;
    open.value = false;
}
</script>

<template>
    <div>
        <div
            class="flex items-center gap-3 rounded-md border border-dashed border-input p-2"
        >
            <div
                class="flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-md bg-muted"
            >
                <img
                    v-if="preview"
                    :src="preview"
                    alt=""
                    class="h-full w-full object-cover"
                />
                <ImagePlus v-else class="size-5 text-muted-foreground" />
            </div>
            <div class="min-w-0 flex-1">
                <p class="truncate text-xs text-muted-foreground">
                    {{ path || 'No image selected' }}
                </p>
                <div class="mt-1.5 flex flex-wrap gap-2">
                    <Button
                        type="button"
                        size="sm"
                        :disabled="disabled || upload.processing"
                        @click="fileInput?.click()"
                    >
                        <Spinner v-if="upload.processing" />
                        <Upload v-else />
                        {{ upload.processing ? 'Uploading…' : 'Upload image' }}
                    </Button>
                    <input
                        ref="fileInput"
                        type="file"
                        :accept="acceptedImageTypes"
                        :disabled="disabled || upload.processing"
                        hidden
                        @change="onFileSelected"
                    />
                    <Button
                        type="button"
                        size="sm"
                        variant="outline"
                        :disabled="disabled || upload.processing"
                        @click="openLibrary"
                    >
                        Choose existing
                    </Button>
                    <Button
                        v-if="path"
                        type="button"
                        size="sm"
                        variant="ghost"
                        class="text-destructive"
                        :disabled="disabled || upload.processing"
                        aria-label="Remove image"
                        @click="path = null"
                    >
                        <Trash2 />
                    </Button>
                </div>
            </div>
        </div>
        <InputError
            v-if="!open && upload.errors.file"
            class="mt-2"
            role="alert"
            :message="upload.errors.file"
        />

        <Dialog v-model:open="open">
            <DialogContent class="sm:max-w-4xl">
                <DialogHeader>
                    <DialogTitle>Media library</DialogTitle>
                    <DialogDescription
                        >Pick an existing image or upload a new one (JPG, PNG,
                        WebP or GIF, up to 5 MB).</DialogDescription
                    >
                </DialogHeader>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <div class="relative flex-1">
                        <Search
                            class="absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                        />
                        <Input
                            v-model="search"
                            placeholder="Search by file name…"
                            class="pl-9"
                        />
                    </div>
                    <label
                        :class="
                            cn(
                                'inline-flex h-9 cursor-pointer items-center justify-center gap-2 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90',
                                upload.processing &&
                                    'pointer-events-none opacity-60',
                            )
                        "
                    >
                        <Spinner v-if="upload.processing" />
                        <Upload v-else class="size-4" />
                        {{ upload.processing ? 'Uploading…' : 'Upload' }}
                        <input
                            type="file"
                            :accept="acceptedImageTypes"
                            class="sr-only"
                            :disabled="upload.processing"
                            @change="onFileSelected"
                        />
                    </label>
                </div>
                <InputError role="alert" :message="upload.errors.file" />

                <div
                    class="grid max-h-[55vh] grid-cols-3 gap-3 overflow-y-auto sm:grid-cols-5"
                >
                    <button
                        v-for="media in items"
                        :key="media.id"
                        type="button"
                        :disabled="upload.processing"
                        :class="
                            cn(
                                'group overflow-hidden rounded-lg border text-left transition hover:border-primary',
                                media.path === path && 'ring-2 ring-primary',
                            )
                        "
                        @click="choose(media)"
                    >
                        <img
                            :src="media.url"
                            :alt="media.alt ?? ''"
                            class="aspect-square w-full bg-muted object-cover"
                            loading="lazy"
                        />
                        <p
                            class="truncate px-2 py-1.5 text-[11px] text-muted-foreground"
                        >
                            {{ media.filename }}
                        </p>
                    </button>
                    <p
                        v-if="!items.length && !listing.processing"
                        class="col-span-full py-10 text-center text-sm text-muted-foreground"
                    >
                        No images yet. Upload the first one.
                    </p>
                </div>

                <div class="flex justify-center">
                    <Button
                        v-if="nextPage"
                        type="button"
                        variant="outline"
                        size="sm"
                        :disabled="listing.processing"
                        @click="load()"
                    >
                        <Spinner v-if="listing.processing" />
                        Load more
                    </Button>
                </div>
            </DialogContent>
        </Dialog>
    </div>
</template>

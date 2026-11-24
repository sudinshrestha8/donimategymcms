<script setup lang="ts">
import {
    AlignCenter,
    AlignJustify,
    AlignLeft,
    AlignRight,
    Bold,
    Code,
    Italic,
    Link as LinkIcon,
    List,
    ListOrdered,
    Redo2,
    Undo2,
    Unlink,
} from '@lucide/vue';
import TextAlign from '@tiptap/extension-text-align';
import { DOMParser as ProseMirrorParser } from '@tiptap/pm/model';
import StarterKit from '@tiptap/starter-kit';
import { EditorContent, useEditor } from '@tiptap/vue-3';
import type { Component } from 'vue';
import { computed, nextTick, ref, useTemplateRef, watch } from 'vue';
import { Button } from '@/components/ui/button';
import { cn } from '@/lib/utils';
import {
    isSafeHref,
    legacyToDocument,
    parseHtmlSource,
    parseRichText,
    serializeHtmlSource,
    serializeRichText,
    TEXT_ALIGNMENTS,
} from '@/lib/richText';
import type { RichTextDocument, TextAlignment } from '@/lib/richText';

const props = withDefaults(
    defineProps<{
        id: string;
        labelledBy: string;
        rows?: number;
        disabled?: boolean;
        invalid?: boolean;
        inheritedAlignment?: TextAlignment;
    }>(),
    { rows: 10, disabled: false, invalid: false, inheritedAlignment: 'left' },
);

const model = defineModel<string>({ required: true });

const storedSource = parseHtmlSource(model.value);
const htmlMode = ref(storedSource !== null);
const htmlSource = ref(storedSource ?? '');
const htmlInput = useTemplateRef<HTMLTextAreaElement>('htmlInput');
let sourceEdited = storedSource !== null;
let emittedValue = model.value;

function publish(value: string): void {
    emittedValue = value;
    model.value = value;
}

function toDocument(value: string): RichTextDocument {
    return (
        parseRichText(value) ??
        legacyToDocument(parseHtmlSource(value) === null ? value : '')
    );
}

const editor = useEditor({
    content: toDocument(model.value),
    editable: !props.disabled,
    extensions: [
        StarterKit.configure({
            blockquote: false,
            code: false,
            codeBlock: false,
            heading: false,
            horizontalRule: false,
            strike: false,
            underline: false,
            link: {
                openOnClick: false,
                autolink: true,
                defaultProtocol: 'https',
                HTMLAttributes: { target: null, rel: null, class: null },
                isAllowedUri: (url, { defaultValidate }) =>
                    isSafeHref(url) && defaultValidate(url),
            },
        }),
        TextAlign.configure({
            types: ['paragraph'],
            alignments: [...TEXT_ALIGNMENTS],
        }),
    ],
    editorProps: {
        attributes: {
            id: props.id,
            role: 'textbox',
            'aria-multiline': 'true',
            'aria-labelledby': props.labelledBy,
            class: 'outline-none',
        },
    },
    onUpdate: ({ editor }) => {
        publish(serializeRichText(editor.getJSON() as RichTextDocument));
    },
});

watch(model, (value) => {
    if (editor.value && value !== emittedValue) {
        emittedValue = value;
        const source = parseHtmlSource(value);
        htmlMode.value = source !== null;
        htmlSource.value = source ?? '';
        sourceEdited = source !== null;
        editor.value.commands.setContent(toDocument(value), {
            emitUpdate: false,
        });
    }
});

watch(
    () => props.disabled,
    (disabled) => editor.value?.setEditable(!disabled, false),
);

watch(
    [editor, () => props.invalid],
    ([instance, invalid]) =>
        instance?.view.dom.setAttribute('aria-invalid', String(invalid)),
    { immediate: true },
);

/**
 * List items always start aligned next to their markers, like the public site.
 */
const defaultAlignment = computed<TextAlignment>(() =>
    editor.value?.isActive('listItem') ? 'left' : props.inheritedAlignment,
);

const currentAlignment = computed<TextAlignment>(
    () =>
        (editor.value?.getAttributes('paragraph').textAlign as
            | TextAlignment
            | null
            | undefined) ?? defaultAlignment.value,
);

/**
 * Paragraphs that match the default alignment keep no explicit alignment, so they follow
 * the section if its alignment changes later.
 */
function align(alignment: TextAlignment): void {
    const chain = editor.value?.chain().focus();

    if (alignment === defaultAlignment.value) {
        chain?.unsetTextAlign().run();
    } else {
        chain?.setTextAlign(alignment).run();
    }
}

const alignments: { value: TextAlignment; label: string; icon: Component }[] = [
    { value: 'left', label: 'Align left', icon: AlignLeft },
    { value: 'center', label: 'Align center', icon: AlignCenter },
    { value: 'right', label: 'Align right', icon: AlignRight },
    { value: 'justify', label: 'Justify', icon: AlignJustify },
];

const linkOpen = ref(false);
const linkUrl = ref('');
const linkError = ref('');
const linkInput = useTemplateRef<HTMLInputElement>('linkInput');

function openLink(): void {
    linkUrl.value = (editor.value?.getAttributes('link').href as string) ?? '';
    linkError.value = '';
    linkOpen.value = true;
    nextTick(() => linkInput.value?.focus());
}

function closeLink(): void {
    linkOpen.value = false;
    editor.value?.commands.focus();
}

function applyLink(): void {
    const href = linkUrl.value.trim();

    if (href === '') {
        removeLink();

        return;
    }

    if (!isSafeHref(href)) {
        linkError.value =
            'Use a relative path such as /contact, or an http, https, mailto or tel link.';

        return;
    }

    const chain = editor.value?.chain().focus().extendMarkRange('link');

    if (editor.value?.state.selection.empty && !editor.value.isActive('link')) {
        chain
            ?.insertContent({
                type: 'text',
                text: href,
                marks: [{ type: 'link', attrs: { href } }],
            })
            .run();
    } else {
        chain?.setLink({ href }).run();
    }

    linkOpen.value = false;
}

function removeLink(): void {
    editor.value?.chain().focus().extendMarkRange('link').unsetLink().run();
    linkOpen.value = false;
}

function openHtml(): void {
    const instance = editor.value;

    if (!instance) {
        return;
    }

    linkOpen.value = false;
    htmlSource.value = instance.isEmpty ? '' : instance.getHTML();
    sourceEdited = false;
    htmlMode.value = true;
    void nextTick(() => htmlInput.value?.focus());
}

function writeHtml(event: Event): void {
    htmlSource.value = (event.target as HTMLTextAreaElement).value;
    sourceEdited = true;
    publish(serializeHtmlSource(htmlSource.value));
}

function openVisual(): void {
    const instance = editor.value;

    if (!instance) {
        return;
    }

    if (sourceEdited) {
        if (
            htmlSource.value.trim() &&
            !window.confirm(
                'Convert to visual text? This keeps supported text formatting and removes custom layouts and styles.',
            )
        ) {
            return;
        }

        // Parse the source in an inert template before passing supported nodes to Tiptap.
        const template = document.createElement('template');
        template.innerHTML = htmlSource.value;
        const visualDocument = ProseMirrorParser.fromSchema(
            instance.schema,
        ).parse(template.content);
        instance.commands.setContent(visualDocument, { emitUpdate: false });
        publish(serializeRichText(instance.getJSON() as RichTextDocument));
    }

    htmlMode.value = false;
    sourceEdited = false;
    void nextTick(() => instance.commands.focus());
}

const toolbarButton =
    'aria-pressed:bg-primary/10 aria-pressed:text-primary aria-pressed:ring-1 aria-pressed:ring-primary/30';
</script>

<template>
    <div
        :class="
            cn(
                'overflow-hidden rounded-md border border-input shadow-xs transition-[color,box-shadow] focus-within:border-ring focus-within:ring-[3px] focus-within:ring-ring/50 dark:bg-input/30',
                invalid && 'border-destructive ring-destructive/20',
                disabled && 'opacity-50',
            )
        "
    >
        <div v-if="htmlMode">
            <div
                class="flex flex-wrap items-center justify-between gap-2 border-b border-input bg-muted/40 px-2 py-1"
            >
                <span class="px-1 text-xs font-medium">HTML source</span>
                <Button
                    type="button"
                    variant="ghost"
                    size="sm"
                    :disabled="disabled || !editor"
                    @click="openVisual"
                >
                    Visual editor
                </Button>
            </div>
            <textarea
                :id="id"
                ref="htmlInput"
                :value="htmlSource"
                :rows="rows"
                :disabled="disabled"
                :aria-labelledby="labelledBy"
                :aria-describedby="`${id}-html-help`"
                :aria-invalid="invalid"
                spellcheck="false"
                class="block w-full resize-y bg-transparent px-3 py-2 font-mono text-sm outline-none"
                @input="writeHtml"
            />
            <p
                :id="`${id}-html-help`"
                class="border-t border-input px-3 py-2 text-xs text-muted-foreground"
            >
                Type or paste HTML with inline CSS or a &lt;style&gt; block. Use
                classes to style elements in this section, and @media rules for
                responsive layouts.
            </p>
        </div>
        <div
            v-if="editor && !htmlMode"
            role="toolbar"
            aria-label="Formatting"
            :aria-controls="id"
            class="flex flex-wrap items-center gap-0.5 border-b border-input bg-muted/40 p-1"
        >
            <Button
                type="button"
                variant="ghost"
                size="icon-sm"
                :class="toolbarButton"
                aria-label="Bold"
                title="Bold (Ctrl+B)"
                :aria-pressed="editor.isActive('bold')"
                :disabled="disabled"
                @mousedown.prevent
                @click="editor.chain().focus().toggleBold().run()"
            >
                <Bold />
            </Button>
            <Button
                type="button"
                variant="ghost"
                size="icon-sm"
                :class="toolbarButton"
                aria-label="Italic"
                title="Italic (Ctrl+I)"
                :aria-pressed="editor.isActive('italic')"
                :disabled="disabled"
                @mousedown.prevent
                @click="editor.chain().focus().toggleItalic().run()"
            >
                <Italic />
            </Button>

            <span class="mx-1 h-5 w-px bg-border" aria-hidden="true" />

            <Button
                v-for="alignment in alignments"
                :key="alignment.value"
                type="button"
                variant="ghost"
                size="icon-sm"
                :class="toolbarButton"
                :aria-label="alignment.label"
                :title="alignment.label"
                :aria-pressed="currentAlignment === alignment.value"
                :disabled="disabled"
                @mousedown.prevent
                @click="align(alignment.value)"
            >
                <component :is="alignment.icon" />
            </Button>

            <span class="mx-1 h-5 w-px bg-border" aria-hidden="true" />

            <Button
                type="button"
                variant="ghost"
                size="icon-sm"
                :class="toolbarButton"
                aria-label="Bulleted list"
                title="Bulleted list"
                :aria-pressed="editor.isActive('bulletList')"
                :disabled="disabled"
                @mousedown.prevent
                @click="editor.chain().focus().toggleBulletList().run()"
            >
                <List />
            </Button>
            <Button
                type="button"
                variant="ghost"
                size="icon-sm"
                :class="toolbarButton"
                aria-label="Numbered list"
                title="Numbered list"
                :aria-pressed="editor.isActive('orderedList')"
                :disabled="disabled"
                @mousedown.prevent
                @click="editor.chain().focus().toggleOrderedList().run()"
            >
                <ListOrdered />
            </Button>

            <span class="mx-1 h-5 w-px bg-border" aria-hidden="true" />

            <Button
                type="button"
                variant="ghost"
                size="icon-sm"
                :class="toolbarButton"
                aria-label="Link"
                title="Add or edit link"
                :aria-pressed="editor.isActive('link')"
                :aria-expanded="linkOpen"
                :disabled="disabled"
                @mousedown.prevent
                @click="openLink"
            >
                <LinkIcon />
            </Button>
            <Button
                type="button"
                variant="ghost"
                size="icon-sm"
                aria-label="Remove link"
                title="Remove link"
                :disabled="disabled || !editor.isActive('link')"
                @mousedown.prevent
                @click="removeLink"
            >
                <Unlink />
            </Button>

            <span class="mx-1 h-5 w-px bg-border" aria-hidden="true" />

            <Button
                type="button"
                variant="ghost"
                size="icon-sm"
                aria-label="Undo"
                title="Undo (Ctrl+Z)"
                :disabled="disabled || !editor.can().undo()"
                @mousedown.prevent
                @click="editor.chain().focus().undo().run()"
            >
                <Undo2 />
            </Button>
            <Button
                type="button"
                variant="ghost"
                size="icon-sm"
                aria-label="Redo"
                title="Redo (Ctrl+Shift+Z)"
                :disabled="disabled || !editor.can().redo()"
                @mousedown.prevent
                @click="editor.chain().focus().redo().run()"
            >
                <Redo2 />
            </Button>
            <Button
                type="button"
                variant="ghost"
                size="sm"
                class="ml-auto"
                :disabled="disabled"
                @click="openHtml"
            >
                <Code />
                HTML
            </Button>
        </div>

        <div
            v-if="linkOpen"
            class="grid gap-1.5 border-b border-input bg-muted/20 p-2"
        >
            <div class="flex flex-wrap items-center gap-2">
                <label :for="`${id}-link`" class="text-xs font-medium">
                    Link URL
                </label>
                <input
                    :id="`${id}-link`"
                    ref="linkInput"
                    v-model="linkUrl"
                    type="text"
                    placeholder="/contact or https://…"
                    :aria-invalid="!!linkError"
                    class="h-8 min-w-48 flex-1 rounded-md border border-input bg-background px-2 text-sm outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50"
                    @keydown.enter.prevent="applyLink"
                    @keydown.esc.prevent="closeLink"
                />
                <Button type="button" size="sm" @click="applyLink">
                    Apply
                </Button>
                <Button
                    type="button"
                    size="sm"
                    variant="ghost"
                    @click="closeLink"
                >
                    Cancel
                </Button>
            </div>
            <p v-if="linkError" class="text-xs text-destructive">
                {{ linkError }}
            </p>
        </div>

        <EditorContent
            v-if="!htmlMode"
            :editor="editor"
            :style="{
                minHeight: `${rows * 1.5 + 1}rem`,
                textAlign: inheritedAlignment,
            }"
            class="cursor-text px-3 py-2 text-base md:text-sm [&_.ProseMirror]:min-h-[inherit] [&_.ProseMirror_a]:text-primary [&_.ProseMirror_a]:underline [&_.ProseMirror_a]:underline-offset-2 [&_.ProseMirror_li]:text-left [&_.ProseMirror_li>p]:my-0.5 [&_.ProseMirror_ol]:my-2 [&_.ProseMirror_ol]:list-decimal [&_.ProseMirror_ol]:pl-6 [&_.ProseMirror_p]:my-2 [&_.ProseMirror_p]:leading-relaxed [&_.ProseMirror_ul]:my-2 [&_.ProseMirror_ul]:list-disc [&_.ProseMirror_ul]:pl-6"
        />
    </div>
</template>

/**
 * CMS fields store Tiptap documents and HTML source as versioned JSON strings.
 * Unwrapped strings are legacy plain text.
 */
export const RICH_TEXT_FORMAT = 'tiptap';
export const RICH_TEXT_VERSION = 1;
const HTML_FORMAT = 'html';

export type HtmlRichText = { html: string };
export type TranslatableRichText =
    | string
    | null
    | Record<string, string | HtmlRichText | null | undefined>;

export const TEXT_ALIGNMENTS = ['left', 'center', 'right', 'justify'] as const;

export type TextAlignment = (typeof TEXT_ALIGNMENTS)[number];

export type RichTextMark = {
    type: string;
    attrs?: Record<string, unknown>;
};

export type RichTextNode = {
    type: string;
    attrs?: Record<string, unknown>;
    content?: RichTextNode[];
    text?: string;
    marks?: RichTextMark[];
};

export type RichTextDocument = {
    type: 'doc';
    content?: RichTextNode[];
};

export type LegacyChunk =
    | { kind: 'paragraph'; lines: string[] }
    | { kind: 'list'; items: string[] };

const LEGACY_BULLET = /^\s*[-•]\s+/;

export function parseHtmlSource(value: string): string | null {
    if (!value.trimStart().startsWith('{')) {
        return null;
    }

    try {
        const envelope = JSON.parse(value);
        return envelope?.format === HTML_FORMAT &&
            envelope.version === RICH_TEXT_VERSION &&
            typeof envelope.html === 'string'
            ? envelope.html
            : null;
    } catch {
        return null;
    }
}

export function serializeHtmlSource(html: string): string {
    return html.trim() === ''
        ? ''
        : JSON.stringify({
              format: HTML_FORMAT,
              version: RICH_TEXT_VERSION,
              html,
          });
}

export function parseRichText(value: string): RichTextDocument | null {
    if (!value.trimStart().startsWith('{')) {
        return null;
    }

    try {
        const envelope = JSON.parse(value);

        return envelope?.format === RICH_TEXT_FORMAT &&
            envelope.version === RICH_TEXT_VERSION &&
            envelope.doc?.type === 'doc'
            ? (envelope.doc as RichTextDocument)
            : null;
    } catch {
        return null;
    }
}

/**
 * Serialize an editor document; a visually empty document becomes an empty string so the
 * field counts as blank for validation and language fallback.
 */
export function serializeRichText(doc: RichTextDocument): string {
    if (plainText(doc).trim() === '') {
        return '';
    }

    return JSON.stringify({
        format: RICH_TEXT_FORMAT,
        version: RICH_TEXT_VERSION,
        doc,
    });
}

export function plainText(node: RichTextNode | RichTextDocument): string {
    if ('text' in node && typeof node.text === 'string') {
        return node.text;
    }

    return (node.content ?? []).map(plainText).join(' ');
}

export function legacyChunks(text: string): LegacyChunk[] {
    return text
        .replace(/\r\n/g, '\n')
        .split(/\n\s*\n/)
        .map((chunk) => chunk.split('\n').filter((line) => line.trim() !== ''))
        .filter((lines) => lines.length > 0)
        .map((lines) =>
            lines.every((line) => LEGACY_BULLET.test(line))
                ? {
                      kind: 'list' as const,
                      items: lines.map((line) =>
                          line.replace(LEGACY_BULLET, ''),
                      ),
                  }
                : { kind: 'paragraph' as const, lines },
        );
}

function paragraph(lines: string[]): RichTextNode {
    return {
        type: 'paragraph',
        content: lines.flatMap((line, index) => [
            ...(index > 0 ? [{ type: 'hardBreak' }] : []),
            ...(line === '' ? [] : [{ type: 'text', text: line }]),
        ]),
    };
}

/**
 * Convert legacy plain text into an editor document that renders the same way.
 */
export function legacyToDocument(text: string): RichTextDocument {
    return {
        type: 'doc',
        content: legacyChunks(text).map((chunk) =>
            chunk.kind === 'list'
                ? {
                      type: 'bulletList',
                      content: chunk.items.map((item) => ({
                          type: 'listItem',
                          content: [paragraph([item])],
                      })),
                  }
                : paragraph(chunk.lines),
        ),
    };
}

/**
 * Same policy as App\Rules\SafeUrl: relative paths, anchors and http(s), mailto and tel links.
 */
export function isSafeHref(href: string): boolean {
    // eslint-disable-next-line no-control-regex
    const normalized = href.replace(/[\x00-\x20]+/g, '');
    const scheme = /^([a-z][a-z0-9+.-]*):/i.exec(normalized)?.[1];

    return (
        normalized !== '' &&
        (scheme === undefined ||
            ['http', 'https', 'mailto', 'tel'].includes(scheme.toLowerCase()))
    );
}

export function textAlignment(node: RichTextNode): TextAlignment | null {
    const alignment = node.attrs?.textAlign;

    return TEXT_ALIGNMENTS.includes(alignment as TextAlignment)
        ? (alignment as TextAlignment)
        : null;
}

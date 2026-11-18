/**
 * Tailwind classes for the accent colours editors can pick on cards.
 */
export const accentClasses: Record<
    string,
    { tile: string; text: string; bar: string }
> = {
    primary: {
        tile: 'bg-site-primary/10 text-site-primary',
        text: 'text-site-primary',
        bar: 'bg-site-primary',
    },
    accent: {
        tile: 'bg-site-accent/10 text-site-accent',
        text: 'text-site-accent',
        bar: 'bg-site-accent',
    },
    secondary: {
        tile: 'bg-site-secondary/10 text-site-secondary',
        text: 'text-site-secondary',
        bar: 'bg-site-secondary',
    },
    success: {
        tile: 'bg-site-success/10 text-site-success',
        text: 'text-site-success',
        bar: 'bg-site-success',
    },
    teal: {
        tile: 'bg-site-teal/10 text-site-teal',
        text: 'text-site-teal',
        bar: 'bg-site-teal',
    },
};

export function accent(name: string | null | undefined) {
    return accentClasses[name ?? 'primary'] ?? accentClasses.primary;
}

export const gridColumns: Record<string, string> = {
    '2': 'md:grid-cols-2',
    '3': 'md:grid-cols-2 lg:grid-cols-3',
    '4': 'sm:grid-cols-2 lg:grid-cols-4',
};

export function splitLines(text: string): string[] {
    return text
        .split(/\r?\n/)
        .map((line) => line.replace(/^\s*[-•]\s*/, '').trim())
        .filter(Boolean);
}

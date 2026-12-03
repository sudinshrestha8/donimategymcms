<script setup lang="ts">
/**
 * Decorative light training artwork (soft red glow, diagonal streaks, weight plates
 * and a barbell). Used behind heroes and page headers until a real gym photo is chosen.
 */
</script>

<template>
    <svg
        viewBox="0 0 1200 700"
        preserveAspectRatio="xMidYMid slice"
        class="h-full w-full"
        aria-hidden="true"
    >
        <defs>
            <linearGradient id="ba-base" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="var(--site-bg)" />
                <stop offset="60%" stop-color="var(--site-bg-soft)" />
                <stop
                    offset="100%"
                    stop-color="var(--site-primary)"
                    stop-opacity="0.18"
                />
            </linearGradient>
            <radialGradient id="ba-glow" cx="0.82" cy="0.35" r="0.55">
                <stop
                    offset="0%"
                    stop-color="var(--site-primary)"
                    stop-opacity="0.22"
                />
                <stop
                    offset="100%"
                    stop-color="var(--site-primary)"
                    stop-opacity="0"
                />
            </radialGradient>
            <linearGradient id="ba-streak" x1="0" y1="0" x2="0" y2="1">
                <stop
                    offset="0%"
                    stop-color="var(--site-primary)"
                    stop-opacity="0"
                />
                <stop
                    offset="50%"
                    stop-color="var(--site-primary)"
                    stop-opacity="0.3"
                />
                <stop
                    offset="100%"
                    stop-color="var(--site-primary)"
                    stop-opacity="0"
                />
            </linearGradient>
        </defs>

        <rect width="1200" height="700" fill="url(#ba-base)" />
        <rect width="1200" height="700" fill="url(#ba-glow)" />

        <g fill="url(#ba-streak)">
            <polygon points="520,700 580,700 860,0 800,0" opacity="0.5" />
            <polygon points="640,700 670,700 950,0 920,0" opacity="0.8" />
            <polygon points="760,700 850,700 1130,0 1040,0" opacity="0.35" />
            <polygon
                points="900,700 925,700 1200,40 1200,0 1185,0"
                opacity="0.7"
            />
        </g>

        <g
            fill="none"
            stroke="var(--site-primary)"
            stroke-opacity="0.14"
            stroke-width="2"
            transform="translate(930 360)"
        >
            <circle r="270" />
            <circle r="215" />
            <circle r="150" stroke-opacity="0.2" />
            <circle r="48" stroke-opacity="0.28" />
        </g>

        <g transform="translate(0 600)" opacity="0.55">
            <rect
                x="60"
                y="-4"
                width="1080"
                height="8"
                rx="4"
                fill="var(--site-heading)"
                fill-opacity="0.08"
            />
            <g fill="var(--site-primary)" fill-opacity="0.3">
                <rect x="120" y="-56" width="22" height="112" rx="4" />
                <rect x="148" y="-42" width="16" height="84" rx="4" />
                <rect x="1058" y="-56" width="22" height="112" rx="4" />
                <rect x="1036" y="-42" width="16" height="84" rx="4" />
            </g>
        </g>
    </svg>
</template>

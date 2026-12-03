<script setup lang="ts">
/**
 * Quiet backdrop for heroes and page headers until a real gym photo is chosen:
 * a soft panel with a single brand-red band and faint floor markings.
 */
</script>

<template>
    <svg
        viewBox="0 0 1200 700"
        preserveAspectRatio="xMidYMid slice"
        class="h-full w-full"
        aria-hidden="true"
    >
        <rect width="1200" height="700" fill="var(--site-bg)" />
        <rect x="720" width="480" height="700" fill="var(--site-bg-soft)" />
        <rect x="720" width="10" height="700" fill="var(--site-primary)" />
        <g stroke="var(--site-heading)" stroke-opacity="0.06" stroke-width="1">
            <line x1="730" y1="140" x2="1200" y2="140" />
            <line x1="730" y1="280" x2="1200" y2="280" />
            <line x1="730" y1="420" x2="1200" y2="420" />
            <line x1="730" y1="560" x2="1200" y2="560" />
        </g>
    </svg>
</template>

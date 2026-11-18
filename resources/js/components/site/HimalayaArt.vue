<script setup lang="ts">
/**
 * Decorative illustration of Himalayan ridges with a glowing network,
 * used behind the hero whenever no photo has been uploaded.
 */
</script>

<template>
    <svg
        viewBox="0 0 800 600"
        preserveAspectRatio="xMidYMax slice"
        class="h-full w-full"
        aria-hidden="true"
    >
        <defs>
            <linearGradient id="hz-sky" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="var(--site-primary-dark)" />
                <stop offset="100%" stop-color="var(--site-primary)" />
            </linearGradient>
            <linearGradient id="hz-far" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#ffffff" stop-opacity="0.35" />
                <stop offset="100%" stop-color="#ffffff" stop-opacity="0.05" />
            </linearGradient>
            <linearGradient id="hz-near" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="var(--site-primary-dark)" />
                <stop offset="100%" stop-color="var(--site-dark)" />
            </linearGradient>
            <radialGradient id="hz-glow" cx="0.7" cy="0.25" r="0.5">
                <stop
                    offset="0%"
                    stop-color="var(--site-accent)"
                    stop-opacity="0.45"
                />
                <stop
                    offset="100%"
                    stop-color="var(--site-accent)"
                    stop-opacity="0"
                />
            </radialGradient>
        </defs>

        <rect width="800" height="600" fill="url(#hz-sky)" />
        <rect width="800" height="600" fill="url(#hz-glow)" />

        <g
            stroke="#ffffff"
            stroke-opacity="0.25"
            stroke-width="1.2"
            fill="none"
        >
            <path d="M120 140 L260 90 L400 150 L560 70 L700 130" />
            <path d="M260 90 L330 200 L400 150" />
            <path d="M560 70 L620 190 L700 130" />
        </g>
        <g fill="var(--site-accent)">
            <circle cx="120" cy="140" r="5" />
            <circle cx="260" cy="90" r="6" />
            <circle cx="400" cy="150" r="5" />
            <circle cx="560" cy="70" r="7" />
            <circle cx="700" cy="130" r="5" />
            <circle cx="330" cy="200" r="4" />
            <circle cx="620" cy="190" r="4" />
        </g>

        <path
            d="M0 420 L120 300 L200 360 L320 220 L420 330 L520 240 L640 350 L720 290 L800 340 L800 600 L0 600 Z"
            fill="url(#hz-far)"
        />
        <path
            d="M320 220 L355 262 L338 258 L320 275 L300 250 L288 256 Z M520 240 L548 272 L532 270 L518 284 L503 266 L494 268 Z"
            fill="#ffffff"
            fill-opacity="0.85"
        />
        <path
            d="M0 480 L90 400 L170 450 L260 360 L360 450 L470 380 L560 450 L660 390 L800 460 L800 600 L0 600 Z"
            fill="url(#hz-near)"
            fill-opacity="0.9"
        />
        <g fill="#ffffff">
            <rect x="80" y="520" width="18" height="80" opacity="0.08" />
            <rect x="104" y="500" width="24" height="100" opacity="0.1" />
            <rect x="560" y="510" width="22" height="90" opacity="0.08" />
            <rect x="588" y="488" width="16" height="112" opacity="0.1" />
            <rect x="610" y="530" width="26" height="70" opacity="0.08" />
        </g>
    </svg>
</template>

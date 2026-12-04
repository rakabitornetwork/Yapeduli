<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<style type="text/tailwindcss">
    @theme {
        --font-sans: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
        --font-display: "Fraunces", ui-serif, Georgia, serif;

        --color-forest-50: #f0f7f1;
        --color-forest-100: #dcecdf;
        --color-forest-200: #bbd9c1;
        --color-forest-300: #8fbf9a;
        --color-forest-400: #5e9f6d;
        --color-forest-500: #3d824e;
        --color-forest-600: #2c683c;
        --color-forest-700: #245332;
        --color-forest-800: #1f432a;
        --color-forest-900: #1a3824;
        --color-forest-950: #0d1f13;

        --color-earth-50: #faf7f2;
        --color-earth-100: #f2ebdf;
        --color-earth-200: #e4d3ba;
        --color-earth-300: #d2b48c;
        --color-earth-400: #bd9262;
        --color-earth-500: #a77746;
        --color-earth-600: #8c5f39;
        --color-earth-700: #704a2f;
        --color-earth-800: #5c3d2a;
        --color-earth-900: #4c3325;

        --color-sun-300: #f7d48a;
        --color-sun-400: #f2bc4f;
        --color-sun-500: #e39d26;
        --color-sun-600: #c47d15;

        --color-sea-400: #3fb4c4;
        --color-sea-500: #1f97a8;
    }

    @layer base {
        [x-cloak] { display: none !important; }
        html { scroll-behavior: smooth; }
    }

    @layer components {
        .prose-content { @apply text-earth-900/90 leading-relaxed; }
        .prose-content > * + * { @apply mt-4; }
        .prose-content h1 { @apply font-display text-3xl font-semibold text-forest-900; }
        .prose-content h2 { @apply font-display text-2xl font-semibold text-forest-900 mt-8; }
        .prose-content h3 { @apply text-xl font-semibold text-forest-900 mt-6; }
        .prose-content a { @apply text-forest-700 underline decoration-forest-300 underline-offset-2 hover:text-forest-900; }
        .prose-content ul { @apply list-disc pl-6 space-y-1; }
        .prose-content ol { @apply list-decimal pl-6 space-y-1; }
        .prose-content blockquote { @apply border-l-4 border-forest-300 bg-forest-50 px-4 py-2 italic text-forest-900; }
        .prose-content img { @apply rounded-xl; }
        .prose-content pre { @apply overflow-x-auto rounded-lg bg-forest-950 p-4 text-sm text-forest-50; }
        .prose-content .ql-align-center { @apply text-center; }
        .prose-content .ql-align-right { @apply text-right; }
        .prose-content .ql-align-justify { @apply text-justify; }
    }
</style>
<script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

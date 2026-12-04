<script>document.documentElement.classList.add('js');</script>
<style>
    @keyframes rise-in { from { opacity: 0; transform: translateY(28px); } to { opacity: 1; transform: none; } }
    @keyframes fade-in { from { opacity: 0; } to { opacity: 1; } }
    @keyframes drop-in { from { opacity: 0; transform: translateY(-100%); } to { opacity: 1; transform: none; } }
    @keyframes zoom-settle { from { transform: scale(1.12); } to { transform: scale(1); } }
    @keyframes pop-in { from { opacity: 0; transform: scale(0.82) rotate(-6deg); } to { opacity: 1; transform: none; } }
    @keyframes float-soft { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
    @keyframes line-grow { from { transform: scaleX(0); } to { transform: scaleX(1); } }

    .anim-rise { animation: rise-in 0.9s cubic-bezier(0.22, 1, 0.36, 1) both; animation-delay: var(--d, 0ms); }
    .anim-fade { animation: fade-in 1.2s ease-out both; animation-delay: var(--d, 0ms); }
    .anim-drop { animation: drop-in 0.8s cubic-bezier(0.22, 1, 0.36, 1) both; animation-delay: var(--d, 0ms); }
    .anim-zoom { animation: zoom-settle 2.4s cubic-bezier(0.22, 1, 0.36, 1) both; }
    .anim-pop { animation: pop-in 1s cubic-bezier(0.34, 1.4, 0.64, 1) both; animation-delay: var(--d, 0ms); }
    .anim-float { animation: float-soft 6s ease-in-out infinite; }
    .anim-line { transform-origin: left; animation: line-grow 1.1s cubic-bezier(0.22, 1, 0.36, 1) both; animation-delay: var(--d, 0ms); }

    .js [data-reveal]:not(.is-revealed) { opacity: 0; }
    .js [data-reveal].is-revealed { animation: rise-in 0.9s cubic-bezier(0.22, 1, 0.36, 1) both; animation-delay: var(--d, 0ms); }

    @media (prefers-reduced-motion: reduce) {
        .anim-rise, .anim-fade, .anim-drop, .anim-zoom, .anim-pop, .anim-float, .anim-line,
        .js [data-reveal].is-revealed { animation: none !important; }
        .js [data-reveal]:not(.is-revealed) { opacity: 1; }
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const targets = [];

        document.querySelectorAll('[data-reveal-group]').forEach((group) => {
            Array.from(group.children).forEach((child, index) => {
                child.setAttribute('data-reveal', '');
                child.style.setProperty('--d', Math.min(index % 4, 3) * 110 + 'ms');
                targets.push(child);
            });
        });

        document.querySelectorAll('[data-reveal]').forEach((element) => {
            if (! targets.includes(element)) {
                targets.push(element);
            }
        });

        if (! ('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            targets.forEach((element) => element.classList.add('is-revealed'));
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });

        targets.forEach((element) => observer.observe(element));
    });
</script>

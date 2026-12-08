import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

/*
 * ZIMNATCOM for UNESCO — front-end behaviour.
 *
 * Alpine drives the mega-menu, mobile navigation drawer, search panel
 * (components/header.blade.php), the accordion and the tabs. The collapse
 * plugin provides the measured height animation used by x-accordion.
 */

window.Alpine = Alpine;

Alpine.plugin(collapse);

Alpine.start();

/*
 * Pointer tracking for the background glow.
 *
 * The glow's radial centre reads --spot-x / --spot-y. The dot grid is static
 * and the canvas particles drive their own animation, so this positions the
 * light and nothing more — no animation loop runs while the page is idle.
 */
const glowSections = document.querySelectorAll('[data-spotlight]');

if (glowSections.length && window.matchMedia('(pointer: fine)').matches) {
    glowSections.forEach((el) => {
        el.addEventListener(
            'pointermove',
            (event) => {
                const rect = el.getBoundingClientRect();
                el.style.setProperty('--spot-x', `${event.clientX - rect.left}px`);
                el.style.setProperty('--spot-y', `${event.clientY - rect.top}px`);
            },
            { passive: true },
        );
    });
}

/*
 * Morphing particle field.
 *
 * antigravity.google renders this with a full-bleed <canvas> inside
 * .morphing-particles-container. Reimplemented here dependency-free on a 2D
 * context in the Commission's palette. Particles pick a RANDOM formation from
 * eight shapes (never the same twice in a row), ease into it, and part around
 * the pointer. Drawing is batched into nine fill() calls per frame rather than
 * one per particle, which is what allows the higher particle count.
 * Wrapped in try/catch so a decorative effect can never take the page — or
 * Alpine's menu — down with it.
 */
try {
    const fields = document.querySelectorAll('[data-particles]');
    const canPoint = window.matchMedia('(pointer: fine)').matches;
    const canMove = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (fields.length && canPoint && canMove) {
        const TAU = Math.PI * 2;
        const TINTS = [
            [12, 124, 176], // brand azure
            [143, 110, 36], // heritage gold
            [7, 46, 66], // deep sea
        ];
        const ALPHAS = [0.18, 0.34, 0.54];
        const SHAPES = 8;
        const MIN_HOLD = 4200;
        const HOLD_SPREAD = 3200;
        const REPEL = 150;
        const EASE = 0.022;
        const MAX_DOTS = 1600;

        fields.forEach((canvas) => {
            const ctx = canvas.getContext('2d');
            if (!ctx) return;

            const surface = canvas.parentElement || document.body;
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            const pointer = { x: -1e4, y: -1e4 };

            let width = 1;
            let height = 1;
            let dots = [];
            let buckets = [];
            let clusters = [];
            let shape = 0;
            let morphAt = performance.now();
            let frame = 0;
            let live = false;
            let resizeTimer = 0;

            const pickShape = () => {
                let next = shape;
                while (next === shape) next = Math.floor(Math.random() * SHAPES);
                shape = next;
            };

            const layout = () => {
                const rect = canvas.getBoundingClientRect();
                width = Math.max(1, rect.width);
                height = Math.max(1, rect.height);
                canvas.width = Math.round(width * dpr);
                canvas.height = Math.round(height * dpr);
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

                clusters = Array.from({ length: 5 }, () => [
                    width * (0.15 + Math.random() * 0.7),
                    height * (0.15 + Math.random() * 0.7),
                ]);

                buckets = TINTS.flatMap((tint) =>
                    ALPHAS.map((alpha) => ({
                        style: `rgba(${tint[0]},${tint[1]},${tint[2]},${alpha})`,
                        items: [],
                    })),
                );

                // Density scales with area; the cap keeps two on-screen sections
                // inside a comfortable frame budget.
                const count = Math.min(MAX_DOTS, Math.max(360, Math.round((width * height) / 1200)));

                dots = Array.from({ length: count }, (_, i) => {
                    const dot = {
                        x: Math.random() * width,
                        y: Math.random() * height,
                        hx: Math.random() * width,
                        hy: Math.random() * height,
                        px: 0,
                        py: 0,
                        r: 0.5 + Math.random() * 1.5,
                        cluster: Math.floor(Math.random() * 5),
                        jx: Math.random() - 0.5,
                        jy: Math.random() - 0.5,
                        bucket: i % buckets.length,
                    };
                    buckets[dot.bucket].items.push(dot);
                    return dot;
                });
            };

            const target = (dot, i, n) => {
                const cols = Math.max(1, Math.round(Math.sqrt((n * width) / height)));
                const rows = Math.max(1, Math.ceil(n / cols));
                const cx = width / 2;
                const cy = height / 2;

                switch (shape) {
                    case 1: // grid
                        return [((i % cols) + 0.5) * (width / cols), (Math.floor(i / cols) + 0.5) * (height / rows)];
                    case 2: {
                        // circle
                        const a = (i / n) * TAU;
                        const r = Math.min(width, height) * 0.34;
                        return [cx + Math.cos(a) * r, cy + Math.sin(a) * r];
                    }
                    case 3: {
                        // wide ellipse
                        const a = (i / n) * TAU;
                        return [cx + Math.cos(a) * width * 0.42, cy + Math.sin(a) * height * 0.3];
                    }
                    case 4: {
                        // spiral
                        const t = i / n;
                        const a = t * TAU * 4.2;
                        const r = Math.min(width, height) * (0.05 + t * 0.42);
                        return [cx + Math.cos(a) * r, cy + Math.sin(a) * r];
                    }
                    case 5: {
                        // sine bands
                        const x = ((i % cols) + 0.5) * (width / cols);
                        const band = Math.floor(i / cols);
                        const y =
                            cy +
                            Math.sin((x / width) * Math.PI * 3) * height * 0.18 +
                            (band - rows / 2) * 9;
                        return [x, y];
                    }
                    case 6: {
                        // concentric rings
                        const ring = (i % 3) + 1;
                        const a = (i / n) * TAU * (ring + 1);
                        const r = Math.min(width, height) * 0.11 * ring;
                        return [cx + Math.cos(a) * r, cy + Math.sin(a) * r];
                    }
                    case 7: {
                        // clusters
                        const centre = clusters[dot.cluster];
                        return [centre[0] + dot.jx * width * 0.16, centre[1] + dot.jy * height * 0.24];
                    }
                    default:
                        // loose cloud
                        return [dot.hx, dot.hy];
                }
            };

            const draw = (now) => {
                if (!live) return;

                if (now >= morphAt) {
                    pickShape();
                    morphAt = now + MIN_HOLD + Math.random() * HOLD_SPREAD;
                }

                for (let i = 0; i < dots.length; i += 1) {
                    const dot = dots[i];
                    const point = target(dot, i, dots.length);

                    dot.x += (point[0] - dot.x) * EASE;
                    dot.y += (point[1] - dot.y) * EASE;

                    const dx = dot.x - pointer.x;
                    const dy = dot.y - pointer.y;
                    const distance = Math.sqrt(dx * dx + dy * dy);

                    dot.px = dot.x;
                    dot.py = dot.y;

                    if (distance < REPEL && distance > 0.01) {
                        const push = (1 - distance / REPEL) * 36;
                        dot.px += (dx / distance) * push;
                        dot.py += (dy / distance) * push;
                    }
                }

                ctx.clearRect(0, 0, width, height);

                // One path and one fill per tint/alpha bucket.
                for (let b = 0; b < buckets.length; b += 1) {
                    const bucket = buckets[b];
                    if (!bucket.items.length) continue;

                    ctx.beginPath();
                    for (let k = 0; k < bucket.items.length; k += 1) {
                        const dot = bucket.items[k];
                        ctx.moveTo(dot.px + dot.r, dot.py);
                        ctx.arc(dot.px, dot.py, dot.r, 0, TAU);
                    }
                    ctx.fillStyle = bucket.style;
                    ctx.fill();
                }

                frame = requestAnimationFrame(draw);
            };

            surface.addEventListener(
                'pointermove',
                (event) => {
                    const rect = canvas.getBoundingClientRect();
                    pointer.x = event.clientX - rect.left;
                    pointer.y = event.clientY - rect.top;
                },
                { passive: true },
            );
            surface.addEventListener('pointerleave', () => {
                pointer.x = -1e4;
                pointer.y = -1e4;
            }, { passive: true });

            window.addEventListener(
                'resize',
                () => {
                    clearTimeout(resizeTimer);
                    resizeTimer = setTimeout(layout, 200);
                },
                { passive: true },
            );

            layout();

            if ('IntersectionObserver' in window) {
                new IntersectionObserver(
                    (entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting && !live) {
                                live = true;
                                frame = requestAnimationFrame(draw);
                            } else if (!entry.isIntersecting && live) {
                                live = false;
                                cancelAnimationFrame(frame);
                            }
                        });
                    },
                    { rootMargin: '150px' },
                ).observe(canvas);
            } else {
                live = true;
                frame = requestAnimationFrame(draw);
            }
        });
    }
} catch (error) {
    /* decorative only — never fatal */
}

/*
 * Scroll reveal.
 *
 * Elements carrying [data-reveal] fade and rise into place once they enter the
 * viewport, staggered by their data-reveal-delay (ms). One observer handles the
 * whole page and unobserves each element after it lands, so nothing keeps
 * running after the work is done. Visitors who prefer reduced motion — or whose
 * browser lacks IntersectionObserver — get the settled state straight away.
 * Wrapped in try/catch so a decorative effect can never break the page.
 */
try {
    const reveals = document.querySelectorAll('[data-reveal]');

    if (reveals.length) {
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (reduced || !('IntersectionObserver' in window)) {
            reveals.forEach((el) => el.classList.add('is-in'));
        } else {
            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;

                        const el = entry.target;
                        const delay = Number(el.dataset.revealDelay || 0);

                        if (delay > 0) {
                            el.style.transitionDelay = `${delay}ms`;
                        }

                        el.classList.add('is-in');
                        observer.unobserve(el);
                    });
                },
                { rootMargin: '0px 0px -10% 0px', threshold: 0.1 },
            );

            reveals.forEach((el) => observer.observe(el));
        }
    }
} catch (error) {
    /* decorative only — never fatal */
}

/*
 * Visibility-driven video.
 *
 * Chrome will not start a muted video that is offscreen when the page loads,
 * so decorative footage further down the page never begins. These videos start
 * when they scroll into view and pause again when they leave, which also keeps
 * them from decoding in the background. Skipped entirely for reduced motion.
 */
try {
    const autoplayVideos = document.querySelectorAll('video[data-video-autoplay]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (autoplayVideos.length && !reducedMotion && 'IntersectionObserver' in window) {
        const videoObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    const video = entry.target;

                    if (entry.isIntersecting) {
                        video.play().catch(() => {});
                    } else {
                        video.pause();
                    }
                });
            },
            { threshold: 0.15 },
        );

        autoplayVideos.forEach((video) => videoObserver.observe(video));
    }
} catch (error) {
    /* decorative only — never fatal */
}

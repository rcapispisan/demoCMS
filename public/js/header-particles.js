/**
 * Header particle field — tuned for a calm, premium law-firm aesthetic.
 *
 * Tweak colors, density, and motion via CSS custom properties on .site-header
 * (see public layout :root / .site-header block). Relevant variables:
 *
 *   --header-particle-r, --header-particle-g, --header-particle-b
 *   --header-particle-spacing        (px, grid step)
 *   --header-particle-max            (approx cap on dots)
 *   --header-particle-opacity-min    (faint layer)
 *   --header-particle-opacity-mid    (typical bright-ish dots)
 *   --header-particle-opacity-bright (rarer highlights, still restrained)
 *   --header-particle-glow-boost     (0–1, extra pulse for twinkle subset)
 *   --header-particle-drift          (px amplitude, multi-frequency slow drift)
 *   --header-particle-shimmer        (0–1, micro twinkle on opacity, ChatGPT-like)
 *   --header-particle-pulse-speed    (animation scale, lower = slower overall)
 *   --header-particle-glow-speed     (twinkle / shimmer speed scale)
 *   --header-canvas-opacity          (whole canvas vs CSS gradient beneath)
 *   --header-particle-center-calm    (0–1, how much to fade dots in center)
 *   --header-particle-center-width   (horizontal spread of the calm zone)
 *   --header-particle-center-y       (0–1, vertical focus of calm zone, logo area)
 */
(function () {
    'use strict';

    var header = document.querySelector('.site-header');
    var canvas = document.getElementById('siteHeaderParticles');
    if (!header || !canvas || !canvas.getContext) return;

    var ctx = canvas.getContext('2d', { alpha: true });
    if (!ctx) return;

    var particles = [];
    var raf = 0;
    var start = performance.now();
    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function readCssFloat(el, prop, fallback) {
        var raw = getComputedStyle(el).getPropertyValue(prop).trim();
        var n = parseFloat(raw);
        return Number.isFinite(n) ? n : fallback;
    }

    function clamp(n, a, b) {
        return Math.max(a, Math.min(b, n));
    }

    function smooth01(t) {
        t = clamp(t, 0, 1);
        return t * t * (3 - 2 * t);
    }

    function buildParticles(w, h) {
        particles = [];
        var spacing = clamp(readCssFloat(header, '--header-particle-spacing', 22), 14, 40);
        var maxDots = Math.floor(clamp(readCssFloat(header, '--header-particle-max', 1400), 400, 2800));
        var oMin = clamp(readCssFloat(header, '--header-particle-opacity-min', 0.045), 0.01, 0.2);
        var oMid = clamp(readCssFloat(header, '--header-particle-opacity-mid', 0.11), 0.02, 0.35);
        var oBright = clamp(readCssFloat(header, '--header-particle-opacity-bright', 0.2), 0.05, 0.45);

        var margin = spacing * 0.35;
        var jitter = spacing * 0.42;
        var count = 0;

        for (var y = margin; y < h - margin && count < maxDots; y += spacing) {
            var rowPhase = (y / spacing) * 0.5;
            for (var x = margin; x < w - margin && count < maxDots; x += spacing) {
                if (Math.random() < 0.14) continue;

                var jx = (Math.random() - 0.5) * jitter;
                var jy = (Math.random() - 0.5) * jitter;
                var roll = Math.random();

                var layer = 0;
                var baseA = oMin;
                if (roll > 0.93) {
                    layer = 2;
                    baseA = oBright;
                } else if (roll > 0.72) {
                    layer = 1;
                    baseA = oMid;
                }

                var twinkle = roll > 0.978;
                var radius = layer === 2 ? 0.9 + Math.random() * 0.55 : 0.55 + Math.random() * 0.45;

                particles.push({
                    bx: x + jx,
                    by: y + jy,
                    layer: layer,
                    baseA: baseA,
                    r: radius,
                    phase: Math.random() * Math.PI * 2,
                    phase2: Math.random() * Math.PI * 2,
                    phase3: Math.random() * Math.PI * 2,
                    rowPhase: rowPhase,
                    twinkle: twinkle,
                    seed: Math.random() * 1000,
                    freqX: 0.027 + Math.random() * 0.018,
                    freqY: 0.021 + Math.random() * 0.016,
                });
                count++;
            }
        }
    }

    function resize() {
        var rect = header.getBoundingClientRect();
        var dpr = Math.min(2, window.devicePixelRatio || 1);
        var w = Math.max(1, Math.floor(rect.width));
        var h = Math.max(1, Math.floor(rect.height));

        canvas.width = Math.floor(w * dpr);
        canvas.height = Math.floor(h * dpr);
        canvas.style.width = w + 'px';
        canvas.style.height = h + 'px';

        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        buildParticles(w, h);
    }

    function centerCalmFactor(x, y, w, h) {
        var strength = clamp(readCssFloat(header, '--header-particle-center-calm', 0.72), 0, 1);
        var calmW = clamp(readCssFloat(header, '--header-particle-center-width', 0.4), 0.15, 0.65);
        var cyN = clamp(readCssFloat(header, '--header-particle-center-y', 0.3), 0.12, 0.55);
        var cx = w * 0.5;
        var cy = h * cyN;
        var rx = Math.max(1, w * calmW * 0.55);
        var ry = Math.max(1, h * 0.5);
        var dx = (x - cx) / rx;
        var dy = (y - cy) / ry;
        var dist = Math.sqrt(dx * dx + dy * dy);
        var edge = smooth01(dist);
        return 1 - strength * (1 - edge);
    }

    function drawFrame(now) {
        var rect = header.getBoundingClientRect();
        var w = Math.max(1, rect.width);
        var h = Math.max(1, rect.height);
        var t = (now - start) * 0.001;

        var pr = Math.round(clamp(readCssFloat(header, '--header-particle-r', 218), 0, 255));
        var pg = Math.round(clamp(readCssFloat(header, '--header-particle-g', 228), 0, 255));
        var pb = Math.round(clamp(readCssFloat(header, '--header-particle-b', 244), 0, 255));

        var pulseScale = clamp(readCssFloat(header, '--header-particle-pulse-speed', 1), 0.25, 2.5);
        var glowScale = clamp(readCssFloat(header, '--header-particle-glow-speed', 1), 0.25, 2.5);
        var driftPx = clamp(readCssFloat(header, '--header-particle-drift', 2.2), 0, 10);
        var glowBoost = clamp(readCssFloat(header, '--header-particle-glow-boost', 0.5), 0, 1);
        var shimmerAmt = clamp(readCssFloat(header, '--header-particle-shimmer', 0.55), 0, 1);

        ctx.clearRect(0, 0, w, h);

        for (var i = 0; i < particles.length; i++) {
            var p = particles[i];
            var ps = pulseScale;
            var gs = glowScale;

            /* Slow, non-circular drift: sum of incommensurate sines → gentle wandering, not bouncing */
            var f1 = p.freqX * ps;
            var f2 = p.freqY * ps;
            var f3 = (p.freqX * 0.71 + p.freqY * 0.53) * ps;
            var dx =
                driftPx *
                (0.52 * Math.sin(t * f1 + p.phase) +
                    0.33 * Math.sin(t * f2 * 1.07 + p.phase2) +
                    0.15 * Math.sin(t * f3 + p.phase3 + p.rowPhase));
            var dy =
                driftPx *
                (0.48 * Math.sin(t * f2 * 0.93 + p.phase2 * 1.02) +
                    0.34 * Math.cos(t * f1 * 0.88 + p.phase * 1.04) +
                    0.18 * Math.sin(t * f3 * 1.11 + p.rowPhase));

            var px = p.bx + dx;
            var py = p.by + dy;

            var calm = centerCalmFactor(px, py, w, h);
            /* Very soft global “breath” */
            var breath = 0.93 + 0.07 * Math.sin(t * 0.11 * ps + p.rowPhase * 0.3);
            /* Micro-shimmer (opacity), calm near logo */
            var shim =
                1 +
                shimmerAmt *
                    (0.04 * Math.sin(t * 0.62 * gs + p.phase) * Math.sin(t * 0.09 * gs + p.phase3) +
                        0.035 * Math.sin(t * 0.38 * gs + p.phase2));
            var a = p.baseA * calm * breath * shim;

            if (p.twinkle) {
                var g = Math.sin(t * 0.31 * gs + p.phase2);
                var glow = (g + 1) * 0.5;
                glow = glow * glow * glow * glow;
                a += glow * glowBoost * 0.22 * calm;
            }

            a = clamp(a, 0, 0.52);

            ctx.fillStyle = 'rgba(' + pr + ',' + pg + ',' + pb + ',' + a.toFixed(4) + ')';
            ctx.beginPath();
            ctx.arc(px, py, p.r, 0, Math.PI * 2);
            ctx.fill();
        }

        if (reducedMotion) return;

        raf = requestAnimationFrame(drawFrame);
    }

    function tickOnce(now) {
        drawFrame(now || performance.now());
    }

    function init() {
        cancelAnimationFrame(raf);
        resize();
        if (reducedMotion) {
            tickOnce(performance.now());
            return;
        }
        start = performance.now();
        raf = requestAnimationFrame(drawFrame);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    window.addEventListener('resize', function () {
        if (reducedMotion) {
            resize();
            tickOnce(performance.now());
            return;
        }
        cancelAnimationFrame(raf);
        resize();
        raf = requestAnimationFrame(drawFrame);
    });

    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            cancelAnimationFrame(raf);
        } else if (!reducedMotion) {
            start = performance.now();
            raf = requestAnimationFrame(drawFrame);
        }
    });
})();

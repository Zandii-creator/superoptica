const REDUCED_MOTION = '(prefers-reduced-motion: reduce)';
const DESKTOP_VIEWPORT = '(min-width: 1024px)';
const DURATION_MS = 10000;
const SETTLE_DELAY_MS = 180;

/**
 * Carrusel del hero de la portada.
 *
 * La navegacion por deslizamiento es nativa (scroll-snap); este modulo solo
 * agrega el avance automatico y las barras de progreso. La animacion de la
 * barra activa es el reloj: cuando termina, avanza el panel, de modo que
 * barra y panel nunca se desincronizan.
 */
export default function heroCarousel() {
    const root = document.querySelector('[data-hero-carousel]');

    if (!root) {
        return;
    }

    const track = root.querySelector('[data-hero-carousel-track]');
    const panels = Array.from(root.querySelectorAll('[data-hero-carousel-panel]'));
    const bars = Array.from(root.querySelectorAll('[data-hero-carousel-bar]'));

    if (!track || panels.length < 2 || bars.length < 2) {
        return;
    }

    const reduced = window.matchMedia(REDUCED_MOTION);
    const desktop = window.matchMedia(DESKTOP_VIEWPORT);
    const suspendedBy = new Set();

    let active = 0;
    let animation = null;
    let held = false;
    let settleTimer = null;

    if (document.hidden) {
        suspendedBy.add('hidden');
    }

    const canRun = () =>
        !reduced.matches && !desktop.matches && !held && suspendedBy.size === 0;

    const closestIndex = () => {
        const trackLeft = track.getBoundingClientRect().left;
        let closest = 0;
        let distance = Infinity;

        panels.forEach((panel, index) => {
            const delta = Math.abs(panel.getBoundingClientRect().left - trackLeft);

            if (delta < distance) {
                distance = delta;
                closest = index;
            }
        });

        return closest;
    };

    const paintBars = (index) => {
        bars.forEach((bar, position) => {
            bar.style.transform = position < index ? 'scaleX(1)' : 'scaleX(0)';
        });
    };

    const neutralBars = () => {
        bars.forEach((bar) => {
            bar.style.transform = 'scaleX(0)';
        });
    };

    const stopAnimation = () => {
        if (animation === null) {
            return;
        }

        animation.onfinish = null;
        animation.cancel();
        animation = null;
    };

    const pause = () => {
        if (animation !== null && animation.playState === 'running') {
            animation.pause();
        }
    };

    const startBar = (index) => {
        active = index;
        stopAnimation();

        if (reduced.matches || desktop.matches) {
            neutralBars();
            return;
        }

        paintBars(index);

        if (!canRun()) {
            return;
        }

        const bar = bars[index];

        if (!bar) {
            return;
        }

        animation = bar.animate(
            [{ transform: 'scaleX(0)' }, { transform: 'scaleX(1)' }],
            { duration: DURATION_MS, easing: 'linear', fill: 'forwards' },
        );

        animation.onfinish = () => {
            const finished = animation;
            animation = null;
            finished.cancel();
            goTo(active + 1);
        };
    };

    const resume = () => {
        if (!canRun()) {
            return;
        }

        if (animation !== null) {
            if (animation.playState === 'paused') {
                animation.play();
            }

            return;
        }

        startBar(active);
    };

    const suspend = (reason) => {
        suspendedBy.add(reason);
        pause();
    };

    const release = (reason) => {
        suspendedBy.delete(reason);
        resume();
    };

    const handleSettled = () => {
        window.clearTimeout(settleTimer);
        settleTimer = null;

        const index = closestIndex();

        if (index !== active) {
            startBar(index);
            return;
        }

        resume();
    };

    const scheduleSettle = () => {
        window.clearTimeout(settleTimer);
        settleTimer = window.setTimeout(handleSettled, SETTLE_DELAY_MS);
    };

    const goTo = (index) => {
        const total = panels.length;
        const targetIndex = ((index % total) + total) % total;
        const panel = panels[targetIndex];
        const left =
            panel.getBoundingClientRect().left - track.getBoundingClientRect().left + track.scrollLeft;

        active = targetIndex;
        paintBars(targetIndex);
        track.scrollTo({ left, behavior: reduced.matches ? 'auto' : 'smooth' });
        scheduleSettle();
    };

    track.addEventListener('pointerenter', (event) => {
        if (event.pointerType === 'mouse') {
            suspend('hover');
        }
    });

    track.addEventListener('pointerleave', (event) => {
        if (event.pointerType === 'mouse') {
            release('hover');
        }
    });

    track.addEventListener('focusin', () => suspend('focus'));
    track.addEventListener('focusout', (event) => {
        if (!track.contains(event.relatedTarget)) {
            release('focus');
        }
    });

    track.addEventListener('pointerdown', () => {
        held = true;
        pause();
    });

    const releaseHold = () => {
        if (!held) {
            return;
        }

        held = false;
        scheduleSettle();
    };

    window.addEventListener('pointerup', releaseHold);
    window.addEventListener('pointercancel', releaseHold);

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            suspend('hidden');
        } else {
            release('hidden');
        }
    });

    track.addEventListener('scroll', scheduleSettle, { passive: true });
    track.addEventListener('scrollend', handleSettled);

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        release('offscreen');
                    } else {
                        suspend('offscreen');
                    }
                });
            },
            { threshold: 0.25 },
        );

        observer.observe(root);
    }

    const onPreferenceChange = () => {
        if (reduced.matches || desktop.matches) {
            stopAnimation();
            neutralBars();
        } else {
            startBar(active);
        }
    };

    reduced.addEventListener('change', onPreferenceChange);
    desktop.addEventListener('change', onPreferenceChange);

    startBar(closestIndex());
}

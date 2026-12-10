const WIDTH = 360;
const BASELINE = 12;
const AMPLITUDE = 9;
const RADIUS = 110;
const DURATION = 1400;

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

function initializeWaveLink(link) {
    if (link.dataset.waveLinkInitialized) return;

    link.dataset.waveLinkInitialized = 'true';
    const path = link.querySelector('.link__underline path');
    let frame;

    function reset() {
        cancelAnimationFrame(frame);
        path.setAttribute('d', `M0 ${BASELINE} H${WIDTH}`);
    }

    function play() {
        reset();

        if (reducedMotion.matches) return;

        const start = performance.now();

        function render(now) {
            const progress = Math.min((now - start) / DURATION, 1);
            const center = -RADIUS + progress * (WIDTH + RADIUS * 2);

            let geometry = '';

            for (let x = 0; x <= WIDTH; x += 2) {
                const distance = (x - center) / RADIUS;
                let y = BASELINE;

                if (Math.abs(distance) < 1) {
                    const envelope = Math.cos((Math.PI * distance) / 2) ** 2;

                    y += AMPLITUDE * Math.sin(Math.PI * distance) * envelope * (1 - 0.2 * progress);
                }

                geometry += `${x === 0 ? 'M' : 'L'}${x} ${y} `;
            }

            path.setAttribute('d', geometry);

            if (progress < 1) {
                frame = requestAnimationFrame(render);
            } else {
                reset();
            }
        }

        frame = requestAnimationFrame(render);
    }

    reset();

    link.addEventListener('mouseenter', play);
    link.addEventListener('mouseleave', reset);
    link.addEventListener('focusin', play);
    link.addEventListener('focusout', reset);
}

function initializeWaveLinks() {
    document.querySelectorAll('.link--wave').forEach(initializeWaveLink);
}

document.addEventListener('livewire:navigated', initializeWaveLinks);
initializeWaveLinks();

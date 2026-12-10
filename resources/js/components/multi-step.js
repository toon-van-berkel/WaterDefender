document.addEventListener('alpine:init', () => {
    Alpine.data('multiStep', () => ({
        stepObserver: null,
        resizeObserver: null,
        morphHook: null,

        init() {
            this.$nextTick(() => {
                const { track } = this.$refs;

                this.resizeObserver = new ResizeObserver(() => this.measure());
                this.slides.forEach((slide) => this.resizeObserver.observe(slide));

                this.morphHook = Livewire.hook('morph.updating', ({ el, toEl }) => {
                    if (!el.contains(this.$root)) return;

                    const index = [...toEl.querySelectorAll('.multi-step__slide')].findIndex(
                        (slide) => slide.getAttribute('aria-hidden') === 'false',
                    );

                    const slide = this.slides[index];
                    if (!slide || slide === this.activeSlide) return;

                    slide.inert = false;
                    this.focus(slide);
                });

                this.stepObserver = new MutationObserver(() => {
                    this.$refs.viewport.scrollTop = 0;
                    this.measure();
                });
                this.stepObserver.observe(track, {
                    subtree: true,
                    attributes: true,
                    attributeFilter: ['aria-hidden'],
                });

                this.measure();
            });
        },

        get slides() {
            return [...this.$refs.track.querySelectorAll('.multi-step__slide')];
        },

        get activeSlide() {
            return this.slides.find((slide) => slide.getAttribute('aria-hidden') === 'false');
        },

        focus(slide) {
            const heading = slide?.querySelector('h1, h2, h3, [role="heading"]');
            if (!heading) return;

            heading.focus({ preventScroll: true });
        },

        measure() {
            const { viewport } = this.$refs;
            const slide = this.activeSlide;
            if (!slide) return;

            const { maxHeight, overflowY } = getComputedStyle(viewport);
            const limit = parseFloat(maxHeight) || Infinity;
            const scrollable = overflowY !== 'visible';

            if (scrollable) {
                viewport.style.setProperty('--multi-step-slide-height', `${Math.min(slide.scrollHeight, limit)}px`);
            } else {
                viewport.style.removeProperty('--multi-step-slide-height');
            }

            viewport.dataset.scrollable = String(scrollable && slide.scrollHeight > limit);
        },

        destroy() {
            this.stepObserver?.disconnect();
            this.resizeObserver?.disconnect();
            this.morphHook?.();
        },
    }));
});

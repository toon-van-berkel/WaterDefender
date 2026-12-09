document.addEventListener('alpine:init', () => {
    Alpine.data('multiStep', () => ({
        stepObserver: null,
        resizeObserver: null,

        init() {
            this.$nextTick(() => {
                const track = this.$refs.track;
                this.resizeObserver = new ResizeObserver(() => this.measureActiveSlide());
                this.slides().forEach((slide) => this.resizeObserver.observe(slide));
                this.stepObserver = new MutationObserver(() => {
                    this.syncInactiveSlides();
                    this.$refs.viewport.scrollTop = 0;
                    this.activeSlide()?.focus({ preventScroll: true });
                    this.measureActiveSlide();
                });
                this.stepObserver.observe(track, { subtree: true, attributes: true, attributeFilter: ['aria-hidden'] });
                this.syncInactiveSlides();
                this.measureActiveSlide();
            });
        },

        activeSlide() {
            return this.$refs.track?.querySelector('.multi-step__slide[aria-hidden="false"]');
        },

        slides() {
            return [...(this.$refs.track?.querySelectorAll('.multi-step__slide') ?? [])];
        },

        syncInactiveSlides() {
            this.slides().forEach((slide) => {
                slide.inert = slide.getAttribute('aria-hidden') === 'true';
            });
        },

        measureActiveSlide() {
            const slide = this.activeSlide();
            if (!slide) return;
            const viewport = this.$refs.viewport;
            const styles = getComputedStyle(viewport);
            const maxHeight = Number.parseFloat(styles.maxHeight);
            if (styles.overflowY === 'visible') {
                viewport.style.removeProperty('--multi-step-slide-height');
                viewport.dataset.scrollable = 'false';
                return;
            }
            const overflowing = slide.scrollHeight > maxHeight;
            viewport.style.setProperty('--multi-step-slide-height', `${Math.min(slide.scrollHeight, maxHeight)}px`);
            viewport.dataset.scrollable = overflowing ? 'true' : 'false';
        },

        destroy() {
            this.stepObserver?.disconnect();
            this.resizeObserver?.disconnect();
        },
    }));
});

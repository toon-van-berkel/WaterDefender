document.addEventListener('alpine:init', () => {
    Alpine.data('multiStep', () => ({
        activeSlide: null,
        expandedSections: new Set(),
        scrollRequest: 0,
        pendingError: false,
        removeHooks: [],

        init() {
            this.activeSlide = this.currentSlide();
            this.expandedSections = this.currentSections();
            this.onToggle = (event) => {
                if (!(event.target instanceof HTMLDetailsElement) || !event.target.matches('.collapsible-section'))
                    return;
                if (event.target.open) {
                    this.scrollAfterTransition(null, event.target, 'nearest');
                } else {
                    this.scrollRequest++;
                }
            };
            this.$root.addEventListener('toggle', this.onToggle, true);

            this.removeHooks.push(
                Livewire.hook('morphed', ({ el }) => {
                    if (el.contains(this.$root)) this.afterUpdate();
                }),
                Livewire.hook('commit', ({ component, commit, succeed }) => {
                    if (!component.el.contains(this.$root)) return;
                    if (!commit.calls.some(({ method }) => ['nextStep', 'donate'].includes(method))) return;

                    succeed(() => requestAnimationFrame(() => this.scrollToError()));
                }),
            );
        },

        currentSlide() {
            return this.$root.querySelector('.multi-step__slide[aria-hidden="false"]');
        },

        currentSections() {
            return new Set(
                this.$root.querySelectorAll(
                    '.collapsible-section:has(> .collapsible-section__trigger[aria-expanded="true"])',
                ),
            );
        },

        afterUpdate() {
            const slide = this.currentSlide();
            const sections = this.currentSections();
            const opened = [...sections].find((section) => !this.expandedSections.has(section));
            const closed = [...this.expandedSections].some((section) => !sections.has(section));
            this.expandedSections = sections;

            if (slide && slide !== this.activeSlide) {
                this.activeSlide = slide;
                const heading = slide.querySelector('h1, h2, h3');
                if (!heading) return;

                heading.focus({ preventScroll: true });
                this.scrollAfterTransition(slide, heading, 'start');
            } else if (opened) {
                const content = opened.querySelector('.collapsible-section__content');
                if (this.pendingError) {
                    this.pendingError = false;
                    this.scrollToError(content);
                } else {
                    this.scrollAfterTransition(content, opened, 'nearest');
                }
            } else if (closed) {
                this.scrollRequest++;
            }
        },

        scrollToError(animated = null) {
            const slide = this.currentSlide();
            const error = slide?.querySelector('.form-error, [aria-invalid="true"]');
            if (!error) return;

            const collapsed = error.closest('.collapsible-section__content[aria-hidden="true"]');
            if (collapsed) {
                this.pendingError = true;
                collapsed.closest('.collapsible-section').querySelector('.collapsible-section__trigger').click();
                return;
            }

            const container = error.closest('.donation-widget__field, .amount-input');
            const field = container?.querySelector('input, textarea, select') || container?.querySelector('button');
            field?.focus({ preventScroll: true });
            this.scrollAfterTransition(animated, field || error, 'nearest');
        },

        scrollAfterTransition(animated, target, block) {
            const request = ++this.scrollRequest;
            requestAnimationFrame(async () => {
                await Promise.allSettled((animated?.getAnimations() ?? []).map((animation) => animation.finished));
                if (request !== this.scrollRequest || !target.isConnected) return;

                const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                target.scrollIntoView({ block, behavior: reducedMotion ? 'instant' : 'smooth', container: 'nearest' });
            });
        },

        destroy() {
            this.scrollRequest++;
            this.$root.removeEventListener('toggle', this.onToggle, true);
            this.removeHooks.forEach((remove) => remove());
        },
    }));
});

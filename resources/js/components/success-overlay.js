function successOverlay() {
    return {
        open: false,
        heading: '',
        description: '',
        destination: '',
        seconds: 3,
        timer: null,
        navigating: false,

        start(detail) {
            this.heading = detail.heading;
            this.description = detail.description;
            this.destination = detail.destination;
            this.seconds = 3;
            this.navigating = false;
            this.clearTimers();
            this.open = true;
            this.$nextTick(() => this.$refs.dialog.focus());

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                this.beginCountdown();
            }
        },

        entranceFinished(event) {
            if (event.animationName !== 'auth-success-content-enter') return;

            this.beginCountdown();
        },

        beginCountdown() {
            if (this.navigating || this.timer) return;

            this.timer = setInterval(() => {
                this.seconds -= 1;

                if (this.seconds > 0) return;

                clearInterval(this.timer);

                this.continueNavigation();
            }, 1000);
        },

        continueNavigation() {
            if (this.navigating || !this.destination) return;

            this.navigating = true;
            this.clearTimers();
            // Revalidate the authenticated session on a fresh page request.
            window.location.assign(this.destination);
        },

        finish() {
            if (!this.navigating) return;

            this.open = false;
            this.navigating = false;
            this.clearTimers();
        },

        clearTimers() {
            clearInterval(this.timer);
            this.timer = null;
        },

        destroy() {
            this.clearTimers();
        },
    };
}

document.addEventListener('alpine:init', () => {
    Alpine.data('successOverlay', successOverlay);
});

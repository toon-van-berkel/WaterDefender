function successOverlay() {
    return {
        open: false,
        heading: 'Success',
        description: 'The requested action was completed.',
        destination: '',
        navigating: false,

        start(detail) {
            this.heading = detail.heading;
            this.description = detail.description;
            this.destination = detail.destination;
            this.navigating = false;
            this.open = true;
            this.$nextTick(() => {
                this.$refs.dialog.showModal();
                this.$refs.dialog.focus();
            });
        },

        continueNavigation() {
            if (this.navigating || !this.destination) return;

            this.navigating = true;
            window.location.assign(this.destination);
        },

        finish() {
            if (!this.navigating) return;

            this.$refs.dialog.close();
            this.open = false;
            this.navigating = false;
        },
    };
}

document.addEventListener('alpine:init', () => {
    Alpine.data('successOverlay', successOverlay);
});

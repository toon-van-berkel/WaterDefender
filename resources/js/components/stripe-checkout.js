import { loadStripe } from '@stripe/stripe-js/pure';

const stripeCheckout = (publishableKey, setup = false) => {
    let paymentElement = null;
    let actions = null;
    let billingAddress = null;
    let destroyed = false;

    return {
        loading: true,
        ready: false,
        submitting: false,
        error: '',

        async init() {
            try {
                const stripe = await loadStripe(publishableKey, {
                    developerTools: {
                        assistant: {
                            enabled: false,
                        },
                    },
                });

                if (!stripe || destroyed) return;

                const clientSecret = setup ? await this.$wire.startPaymentDetails() : await this.$wire.donate();

                if (destroyed) return;

                if (!clientSecret) {
                    this.error = 'Unable to initialize payment.';
                    return;
                }

                const donor = setup ? null : this.$wire.donor;
                const fullName = donor ? [donor.firstName, donor.lastName].join(' ').trim() : '';

                billingAddress = fullName
                    ? {
                          name: fullName,
                          address: {
                              country: donor.country || 'NL',
                          },
                      }
                    : null;

                const checkout = stripe.initCheckoutElementsSdk({
                    clientSecret,
                    ...(donor
                        ? {
                              defaultValues: {
                                  billingAddress: {
                                      name: fullName || null,
                                      address: {
                                          country: donor.country || 'NL',
                                      },
                                  },
                              },
                          }
                        : {}),
                });

                paymentElement = checkout.createPaymentElement({
                    layout: {
                        type: 'accordion',
                        radios: 'always',
                    },
                    fields: {
                        billingDetails: {
                            name: fullName ? 'never' : 'auto',
                            address: {
                                country: fullName ? 'never' : 'auto',
                            },
                        },
                    },
                });

                paymentElement.mount(this.$refs.payment);

                const result = await checkout.loadActions();

                if (destroyed) return;

                if (result.type === 'error') {
                    this.error = result.error.message;
                    return;
                }

                actions = result.actions;
                this.ready = true;
            } catch {
                this.error = 'Unable to confirm payment. Please try again.';
                this.submitting = false;
            } finally {
                if (!destroyed) {
                    this.loading = false;
                }
            }
        },

        async confirm() {
            if (!actions || !this.ready || this.submitting) return;

            this.submitting = true;
            this.error = '';

            try {
                const result = await actions.confirm(billingAddress ? { billingAddress } : {});

                if (result.type === 'error') {
                    this.error = result.error.message;
                    this.submitting = false;
                } else if (setup) {
                    await this.$wire.finishPaymentDetails();
                }
            } catch (error) {
                this.error = String(error);
                this.submitting = false;
            }
        },

        destroy() {
            destroyed = true;

            // Remove Stripe's iframe when Livewire removes the payment step.
            paymentElement?.destroy();
        },
    };
};

const register = () => {
    window.Alpine.data('stripeCheckout', stripeCheckout);
};

if (window.Alpine) {
    register();
} else {
    document.addEventListener('alpine:init', register, { once: true });
}

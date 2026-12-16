import { loadStripe } from '@stripe/stripe-js/pure/index.js';

const stripeCheckout = (publishableKey, setup = false, monthly = false) => {
    let paymentElement = null;
    let actions = null;
    let stripe = null;
    let billingAddress = null;
    let billingDetails = null;
    let destroyed = false;

    return {
        loading: true,
        ready: false,
        submitting: false,
        error: '',
        paymentStarted: false,
        initializationFailed: false,

        init() {
            if (monthly) {
                this.$watch('$wire.monthlyConsent', (consent) => {
                    if (consent && !this.paymentStarted) this.initialize();
                });

                if (!this.$wire.monthlyConsent) {
                    this.loading = false;
                    return;
                }
            }

            this.initialize();
        },

        async initialize() {
            if (this.paymentStarted) return;
            this.paymentStarted = true;
            this.loading = true;
            this.initializationFailed = false;
            this.error = '';

            try {
                stripe = await loadStripe(publishableKey, {
                    developerTools: {
                        assistant: {
                            enabled: false,
                        },
                    },
                });

                if (destroyed) return;
                if (!stripe) throw new Error('Stripe could not be loaded. Please try again.');

                const payment = setup ? await this.$wire.startPaymentDetails() : await this.$wire.donate();
                const clientSecret = setup ? payment?.clientSecret : payment;

                if (destroyed) return;

                if (!clientSecret) {
                    this.error = 'Unable to initialize payment.';
                    return;
                }

                const donor = setup ? payment : this.$wire.donor;
                const fullName = (
                    setup ? (donor?.name ?? '') : [donor?.firstName, donor?.lastName].filter(Boolean).join(' ')
                ).trim();
                billingDetails = {
                    ...(fullName ? { name: fullName } : {}),
                    ...(donor?.email ? { email: donor.email } : {}),
                    ...(donor?.country ? { address: { country: donor.country } } : {}),
                };
                billingAddress = donor?.country
                    ? {
                          ...(fullName ? { name: fullName } : {}),
                          address: { country: donor.country },
                      }
                    : null;

                const checkout = stripe.initCheckoutElementsSdk({
                    clientSecret,
                    ...(donor
                        ? {
                              defaultValues: {
                                  billingAddress: {
                                      ...(fullName ? { name: fullName } : {}),
                                      ...(donor.country ? { address: { country: donor.country } } : {}),
                                  },
                              },
                          }
                        : {}),
                });

                paymentElement = checkout.createPaymentElement({
                    ...(setup || monthly ? { terms: { ideal: 'never', sepaDebit: 'never' } } : {}),
                    layout: {
                        type: 'accordion',
                        radios: 'always',
                    },
                    fields: {
                        billingDetails: {
                            name: fullName ? 'never' : 'auto',
                            email: 'never',
                            ...(setup
                                ? { address: 'never' }
                                : { address: { country: donor?.country ? 'never' : 'auto' } }),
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
            } catch (error) {
                this.error = error instanceof Error ? error.message : 'Unable to initialize payment. Please try again.';
                this.submitting = false;
            } finally {
                if (!destroyed) {
                    this.loading = false;
                    if (!this.ready) {
                        paymentElement?.destroy();
                        paymentElement = null;
                        this.paymentStarted = false;
                        this.initializationFailed = true;
                    }
                }
            }
        },

        async confirm() {
            if (!actions || !this.ready || this.submitting) return;

            this.submitting = true;
            this.error = '';

            try {
                let paymentMethod;
                if (monthly && billingDetails?.name) {
                    const method = await stripe.createPaymentMethod({
                        type: 'ideal',
                        ideal: {},
                        billing_details: billingDetails,
                    });
                    if (method.error) throw new Error(method.error.message);
                    paymentMethod = method.paymentMethod.id;
                }

                const result = await actions.confirm({
                    ...(paymentMethod ? { paymentMethod } : {}),
                    ...(!paymentMethod && billingDetails?.name && billingAddress ? { billingAddress } : {}),
                });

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

const stripeDonationRetry = (publishableKey) => {
    let paymentActions = null;
    let paymentElement = null;

    return {
        submitting: false,
        error: '',
        paymentReady: false,

        async confirm() {
            if (this.submitting) return;

            this.submitting = true;
            this.error = '';

            try {
                if (paymentActions) {
                    const result = await paymentActions.confirm();
                    if (result.type === 'error') throw new Error(result.error.message);
                    return;
                }

                const stripe = await loadStripe(publishableKey);
                if (!stripe) throw new Error('Unable to connect to Stripe.');

                const payment = await this.$wire.donate();
                if (!payment) {
                    this.submitting = false;
                    return;
                }

                const { clientSecret, email, country } = payment;
                const name = (payment.name ?? '').trim();
                const checkout = stripe.initCheckoutElementsSdk({
                    clientSecret,
                    defaultValues: {
                        billingAddress: { ...(name ? { name } : {}), address: { country } },
                    },
                });
                const loaded = await checkout.loadActions();
                if (loaded.type === 'error') throw new Error(loaded.error.message);

                if (!name) {
                    paymentElement = checkout.createPaymentElement({
                        terms: { ideal: 'never', sepaDebit: 'never' },
                        fields: { billingDetails: { name: 'auto', email: 'never' } },
                    });
                    paymentElement.mount(this.$refs.payment);
                    paymentActions = loaded.actions;
                    this.paymentReady = true;
                    this.submitting = false;
                    return;
                }

                const method = await stripe.createPaymentMethod({
                    type: 'ideal',
                    ideal: {},
                    billing_details: { name, email, address: { country } },
                });
                if (method.error) throw new Error(method.error.message);

                const result = await loaded.actions.confirm({
                    paymentMethod: method.paymentMethod.id,
                });
                if (result.type === 'error') throw new Error(result.error.message);
            } catch (error) {
                this.error = error.message || 'Unable to retry payment. Please try again.';
                this.submitting = false;
            }
        },

        destroy() {
            paymentElement?.destroy();
        },
    };
};

const register = () => {
    window.Alpine.data('stripeCheckout', stripeCheckout);
    window.Alpine.data('stripeDonationRetry', stripeDonationRetry);
};

if (window.Alpine) {
    register();
} else {
    document.addEventListener('alpine:init', register, { once: true });
}

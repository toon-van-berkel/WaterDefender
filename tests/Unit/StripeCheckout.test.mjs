import assert from 'node:assert/strict';
import test, { mock } from 'node:test';

test('checkout uses the supplied name and suppresses duplicate terms for monthly and setup', async () => {
    const calls = [];
    let loadFailure = false;
    const stripe = {
        initCheckoutElementsSdk: (options) => {
            calls.push(['initialize', options]);
            return {
                createPaymentElement: (options) => {
                    calls.push(['element', options]);
                    return { mount() {}, destroy() {} };
                },
                loadActions: async () => ({ type: 'success', actions: { confirm: async (options) => {
                    calls.push(['confirm', options]);
                    return { type: 'success' };
                } } }),
            };
        },
        createPaymentMethod: async (options) => {
            calls.push(['method', options]);
            return { paymentMethod: { id: 'pm_test' } };
        },
    };
    mock.module('@stripe/stripe-js/pure/index.js', { exports: { loadStripe: async () => {
        if (loadFailure) throw new Error('Stripe connection failed');
        return stripe;
    } } });
    const components = {};
    globalThis.window = { Alpine: { data: (name, factory) => { components[name] = factory; } } };
    await import('../../resources/js/components/stripe-checkout.js');

    for (const [setup, monthly] of [[false, false], [false, true], [true, false]]) {
        calls.length = 0;
        const checkout = components.stripeCheckout('pk_test', setup, monthly);
        checkout.$refs = { payment: {} };
        checkout.$wire = {
            donor: { firstName: 'Account', lastName: 'Holder', email: 'test@example.com', country: 'NL' },
            donate: async () => 'secret',
            startPaymentDetails: async () => ({ clientSecret: 'secret', name: 'Account Holder', email: 'test@example.com', country: 'NL' }),
            finishPaymentDetails: async () => {},
        };
        await checkout.initialize();
        await checkout.confirm();
        assert.equal(checkout.error, '');
        assert.equal(calls[0][1].defaultValues.email, undefined);
        assert.equal(calls[0][1].defaultValues.billingAddress.name, 'Account Holder');
        assert.deepEqual(calls[1][1].terms, setup || monthly ? { ideal: 'never', sepaDebit: 'never' } : undefined);
        if (monthly) {
            assert.equal(calls[2][1].billing_details.name, 'Account Holder');
            assert.equal(calls[3][1].paymentMethod, 'pm_test');
            assert.equal(Object.hasOwn(calls[3][1], 'billingAddress'), false);
        } else if (setup) {
            assert.equal(calls[2][1].billingAddress.name, 'Account Holder');
        }
    }

    const checkout = components.stripeCheckout('pk_test', false, true);
    checkout.$refs = { payment: {} };
    checkout.$wire = {
        donor: { firstName: 'Account', lastName: 'Holder', email: 'test@example.com', country: 'NL' },
        donate: async () => 'secret',
    };
    loadFailure = true;
    await checkout.initialize();
    assert.equal(checkout.error, 'Stripe connection failed');
    assert.equal(checkout.initializationFailed, true);
    loadFailure = false;
    await checkout.initialize();
    assert.equal(checkout.ready, true);
    assert.equal(checkout.initializationFailed, false);
    assert.equal(checkout.error, '');

    calls.length = 0;
    const retry = components.stripeDonationRetry('pk_test');
    retry.$wire = { donate: async () => ({ clientSecret: 'secret', name: 'Account Holder', email: 'test@example.com', country: 'NL' }) };
    await retry.confirm();
    assert.equal(retry.error, '');
    assert.equal(calls[0][1].defaultValues.email, undefined);
    assert.equal(calls[1][1].billing_details.email, 'test@example.com');
    assert.deepEqual(calls[1][1].billing_details, {
        name: 'Account Holder',
        email: 'test@example.com',
        address: { country: 'NL' },
    });
    assert.equal(calls[2][1].email, undefined);
    assert.equal(calls[2][1].paymentMethod, 'pm_test');
    assert.equal(Object.hasOwn(calls[2][1], 'billingAddress'), false);
});

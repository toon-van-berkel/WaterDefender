const { test, expect } = require('@playwright/test');

test.use({
    baseURL: 'https://waterdefender.test',
    channel: 'chrome',
    ignoreHTTPSErrors: true,
});

test('exposes the monthly mandate as a keyboard-accessible disclosure', async ({ page }) => {
    await page.goto('/donate');
    const updated = page.waitForResponse((response) =>
        response.url().includes('/livewire-') && response.request().method() === 'POST',
    );
    await page.locator('input[name="frequency"][value="monthly"]').check({ force: true });
    await updated;
    await page.getByRole('button', { name: 'Continue', exact: true }).click();
    await page.locator('#firstName').fill('Sandbox');
    await page.locator('#lastName').fill('Donor');
    await page.locator('#email').fill('donor@example.com');
    await page.getByRole('button', { name: 'Continue', exact: true }).click();

    const consent = page.getByLabel(/I authorise WaterDefender to collect/);
    const disclosure = page.locator('details').filter({ hasText: 'Read the SEPA Direct Debit mandate and terms' });
    await expect(consent).toBeVisible();
    await expect(disclosure).not.toHaveAttribute('open', '');
    await expect(page.getByRole('button', { name: 'Donate', exact: true })).toBeDisabled();
    await disclosure.locator('summary').focus();
    await page.keyboard.press('Enter');
    await expect(disclosure).toHaveAttribute('open', '');
    await expect(disclosure.getByRole('link')).toBeVisible();
    await page.keyboard.press('Enter');
    await expect(disclosure).not.toHaveAttribute('open', '');
});

for (const viewport of [
    { width: 1440, height: 650 },
    { width: 900, height: 700 },
    { width: 375, height: 667 },
]) {
    test(`donation steps remain reachable at ${viewport.width}px`, async ({ page }) => {
        await page.setViewportSize(viewport);
        await page.route('https://js.stripe.com/**', (route) => route.abort());
        await page.goto('/donate');

        const slides = page.locator('.multi-step__slide');
        const assertLayout = async () => {
            await expect(page.locator('.multi-step__slide:visible')).toHaveCount(1);
            for (const slide of await slides.all()) {
                if ((await slide.getAttribute('aria-hidden')) === 'true') {
                    await expect(slide).toBeHidden();
                    await expect(slide).toHaveAttribute('inert', '');
                }
            }
            expect(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth)).toBe(true);
        };

        await assertLayout();
        await page.getByRole('button', { name: 'Continue', exact: true }).click();
        await expect(page.getByRole('heading', { name: 'Your details' })).toBeFocused();
        await assertLayout();

        const contactFields = page.locator('.donation-widget__pair').filter({ has: page.locator('#email') });
        const [email, country] = await contactFields.locator('.donation-widget__field').evaluateAll((fields) =>
            fields.map((field) => field.getBoundingClientRect().top),
        );
        if (viewport.width > 420) {
            expect(email).toBe(country);
        } else {
            expect(country).toBeGreaterThan(email);
        }

        await page.getByRole('button', { name: 'Add residential address' }).click();
        const back = page.getByRole('button', { name: 'Back', exact: true });
        await back.scrollIntoViewIfNeeded();
        await expect(back).toBeInViewport();
        const scrollPosition = await page.evaluate(() => ({
            page: window.scrollY,
            form: document.querySelector('.wave-split__content').scrollTop,
        }));
        expect(scrollPosition.page + scrollPosition.form).toBeGreaterThan(0);

        await page.getByRole('button', { name: 'Continue', exact: true }).click();
        await expect(page.getByRole('alert').first()).toBeVisible();
        await assertLayout();
        await page.locator('#firstName').fill('Test');
        await page.locator('#lastName').fill('Donor');
        await page.getByLabel(/Email address/).fill('donor@example.com');
        await page.getByRole('button', { name: 'Continue', exact: true }).click();
        await expect(page.getByRole('heading', { name: 'Overview and payment' })).toBeFocused();
        await assertLayout();

        await page.getByRole('button', { name: 'Back', exact: true }).click();
        await expect(page.getByRole('heading', { name: 'Your details' })).toBeFocused();
        await assertLayout();
        await page.getByRole('button', { name: 'Back', exact: true }).click();
        await expect(page.getByRole('heading', { name: 'Choose your donation' })).toBeFocused();
        await assertLayout();
    });
}

test('keeps the desktop image and layout stationary while expanding and scrolling the form', async ({ page }) => {
    await page.setViewportSize({ width: 1440, height: 700 });
    await page.goto('/donate');

    const layout = page.locator('.wave-split--donation');
    const image = layout.locator('.wave-split__background img');
    const form = layout.locator('.wave-split__content');
    const dimensions = async (element) => {
        const { width, height } = await element.boundingBox();
        return { width, height };
    };
    const layoutSize = await dimensions(layout);
    const imageSize = await dimensions(image);
    expect(await image.evaluate((element) => getComputedStyle(element).objectFit)).toBe('cover');

    await page.getByRole('button', { name: 'Continue', exact: true }).click();
    await expect(page.getByRole('heading', { name: 'Your details' })).toBeFocused();
    for (const [title, field] of [
        ['Add billing address', '#address'],
        ['Add residential address', '#residentialAddress'],
        ['Add a message', '#message'],
    ]) {
        const trigger = page.getByRole('button', { name: title });
        await trigger.click();
        await expect(trigger).toHaveAttribute('aria-expanded', 'true');
        await trigger.locator('..').locator('.collapsible-section__content').evaluate(async (content) => {
            await Promise.allSettled(content.getAnimations().map((animation) => animation.finished));
        });
        await expect.poll(async () => {
            const section = await trigger.locator('..').boundingBox();
            const panel = await form.boundingBox();
            return !!section && !!panel && section.y >= panel.y && section.y + section.height <= panel.y + panel.height + 1;
        }).toBe(true);
        await page.locator(field).scrollIntoViewIfNeeded();
        await expect(page.locator(field)).toBeInViewport();
        expect(await dimensions(layout)).toEqual(layoutSize);
        expect(await dimensions(image)).toEqual(imageSize);
    }

    const next = page.getByRole('button', { name: 'Continue', exact: true });
    await next.scrollIntoViewIfNeeded();
    await expect(next).toBeInViewport();
    await next.click();
    const email = page.locator('#email');
    await expect(email).toHaveAttribute('aria-invalid', 'true');
    await expect.poll(async () => {
        const field = await email.boundingBox();
        const panel = await form.boundingBox();
        return !!field && !!panel && field.y >= panel.y && field.y + field.height <= panel.y + panel.height;
    }).toBe(true);
    expect(await page.evaluate(() => window.scrollY)).toBe(0);
    expect(await form.evaluate((element) => element.scrollTop)).toBeGreaterThan(0);
});

test('scrolls after expansion and validation without jumping on ordinary updates', async ({ page }) => {
    await page.setViewportSize({ width: 900, height: 650 });
    await page.goto('/donate');

    const heading = page.getByRole('heading', { name: 'Your details' });
    const belowNavbar = async (locator) => {
        const box = await locator.boundingBox();
        const header = await page.locator('.site-header').boundingBox();
        return !!box && !!header && box.y >= header.y + header.height && box.y < 650;
    };

    await page.getByRole('button', { name: 'Continue', exact: true }).click();
    await expect.poll(() => belowNavbar(heading)).toBe(true);

    for (const title of ['Add billing address', 'Add residential address', 'Add a message']) {
        const trigger = page.getByRole('button', { name: title });
        await trigger.click();
        await expect(trigger).toHaveAttribute('aria-expanded', 'true');
        const content = trigger.locator('..').locator('.collapsible-section__content');
        await expect.poll(async () => {
            const box = await content.boundingBox();
            return !!box && box.height > 0 && box.y + box.height <= 650;
        }).toBe(true);
    }

    const message = page.locator('#message');
    await message.scrollIntoViewIfNeeded();
    const before = await page.evaluate(() => window.scrollY);
    const messageUpdate = (value) => page.waitForResponse((response) => {
        if (!response.url().includes('/livewire') || response.request().method() !== 'POST') return false;
        return response.request().postDataJSON()?.components?.some((component) => component.updates['billing.donationMessage'] === value);
    });
    const update = messageUpdate('A short message');
    await message.fill('A short message');
    await update;
    expect(Math.abs((await page.evaluate(() => window.scrollY)) - before)).toBeLessThan(30);
    const secondUpdate = messageUpdate('A revised message');
    await message.fill('A revised message');
    await secondUpdate;
    expect(Math.abs((await page.evaluate(() => window.scrollY)) - before)).toBeLessThan(30);

    await page.getByRole('button', { name: 'Continue', exact: true }).click();
    const email = page.locator('#email');
    await expect.poll(() => belowNavbar(email)).toBe(true);
    await page.getByRole('button', { name: 'Continue', exact: true }).click();
    await expect.poll(() => belowNavbar(email)).toBe(true);

    const trigger = page.getByRole('button', { name: 'Add a message' });
    await trigger.click();
    await expect(trigger).toHaveAttribute('aria-expanded', 'false');
    await expect.poll(() => belowNavbar(trigger)).toBe(true);
});

test('respects reduced motion when changing steps', async ({ page }) => {
    await page.emulateMedia({ reducedMotion: 'reduce' });
    await page.goto('/donate');
    await page.getByRole('button', { name: 'Continue', exact: true }).click();
    await expect(page.getByRole('heading', { name: 'Your details' })).toBeFocused();
    expect(await page.locator('.multi-step__slide[aria-hidden="false"]').evaluate((slide) => getComputedStyle(slide).animationName)).toBe('none');
});

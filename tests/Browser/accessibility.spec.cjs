const { test, expect } = require('@playwright/test');
const { AxeBuilder } = require('@axe-core/playwright');
const { execFileSync } = require('node:child_process');

const publicRoutes = ['/', '/about', '/donate', '/faq', '/privacy-policy', '/donation-terms', '/login', '/register', '/forgot-password'];
const roleRoutes = {
    user: ['/dashboard', '/dashboard/profile', '/dashboard/profile/edit', '/dashboard/donations', '/dashboard/monthly-donations'],
    support: ['/dashboard', '/dashboard/profile', '/dashboard/support/inbox', '/dashboard/support/search'],
    admin: ['/dashboard', '/dashboard/profile', '/dashboard/admin', '/dashboard/admin/users', '/dashboard/admin/activity'],
};

let users;
const php = process.env.PHP_BINARY || (process.platform === 'win32'
    ? `${process.env.USERPROFILE}\\.config\\herd\\bin\\php85\\php.exe`
    : 'php');

function createUsers() {
    const suffix = Date.now();
    const code = `
        $suffix = '${suffix}';
        $users = collect([
            'user' => App\\Models\\User::factory(),
            'support' => App\\Models\\User::factory()->support(),
            'admin' => App\\Models\\User::factory()->admin(),
        ])->mapWithKeys(fn ($factory, $role) => [$role => tap($factory->create(['email' => $role . '-' . $suffix . '@example.test']))->only(['id', 'email'])]);
        echo json_encode($users->all());
    `;

    return JSON.parse(execFileSync(php, ['artisan', 'tinker', '--execute', code], { encoding: 'utf8' }).trim().split('\n').pop());
}

function deleteUsers() {
    if (!users) return;

    const ids = Object.values(users).map((user) => user.id).join(',');
    execFileSync(php, ['artisan', 'tinker', '--execute', `App\\Models\\User::whereIn('id', [${ids}])->forceDelete();`], { stdio: 'ignore' });
}

async function login(page, user) {
    await page.goto('/login');
    await page.locator('#email').fill(user.email);
    await page.locator('#password').fill('password');
    await page.waitForTimeout(500);
    await page.getByRole('button', { name: /log in/i }).click();
    await page.getByRole('button', { name: 'Continue now' }).click();
    await expect(page).not.toHaveURL(/\/login$/);
}

async function assertRenderedDom(page) {
    const result = await page.evaluate(() => {
        const ids = new Map();
        document.querySelectorAll('[id]').forEach((element) => ids.set(element.id, (ids.get(element.id) || 0) + 1));
        const missingReferences = [];
        document.querySelectorAll('[aria-labelledby], [aria-describedby], [aria-controls]').forEach((element) => {
            for (const attribute of ['aria-labelledby', 'aria-describedby', 'aria-controls']) {
                if (!element.hasAttribute(attribute)) continue;
                for (const id of element.getAttribute(attribute).split(/\s+/)) {
                    if (id && !document.getElementById(id)) missingReferences.push({ attribute, id });
                }
            }
        });
        const emptyHeadings = [...document.querySelectorAll('h1,h2,h3,h4,h5,h6')]
            .filter((heading) => !heading.textContent.trim())
            .map((heading) => heading.outerHTML);
        const adjacentLinks = [...document.querySelectorAll('a + a')]
            .filter((link) => [link, link.previousElementSibling].every((element) => {
                const style = getComputedStyle(element);
                return style.display !== 'none' && style.visibility !== 'hidden' && element.getBoundingClientRect().width > 0;
            }))
            .filter((link) => link.href === link.previousElementSibling.href)
            .map((link) => ({ href: link.href, text: link.textContent.trim() }));
        const redundantTitles = [...document.querySelectorAll('[title]')]
            .filter((element) => element.getAttribute('title').trim() === element.textContent.trim() || element.getAttribute('title').trim() === element.getAttribute('aria-label'))
            .map((element) => element.outerHTML);

        return {
            duplicateIds: [...ids].filter(([, count]) => count > 1),
            missingReferences,
            emptyHeadings,
            adjacentLinks,
            redundantTitles,
        };
    });

    expect(result.emptyHeadings, 'empty rendered headings').toEqual([]);
    expect(result.missingReferences, 'broken rendered ARIA references').toEqual([]);
    expect(result.duplicateIds.filter(([id]) => !id.startsWith('clip0_')), 'duplicate meaningful IDs').toEqual([]);
    expect(result.adjacentLinks, 'visible redundant adjacent links').toEqual([]);
    expect(result.redundantTitles, 'redundant title attributes').toEqual([]);
}

async function scan(page, route) {
    await page.goto(route);
    await page.waitForLoadState('networkidle');
    await assertRenderedDom(page);
    const levelA = await new AxeBuilder({ page })
        .withTags(['wcag2a', 'wcag21a', 'wcag22a'])
        .analyze();
    const levelAA = await new AxeBuilder({ page })
        .withTags(['wcag2aa', 'wcag21aa', 'wcag22aa'])
        .analyze();
    expect(levelA.violations, `WCAG Level A axe violations on ${route}`).toEqual([]);
    expect(levelAA.violations, `WCAG Level AA axe violations on ${route}`).toEqual([]);
}

test.beforeAll(() => {
    users = createUsers();
});

test.afterAll(() => {
    deleteUsers();
});

test.beforeEach(async ({ page }) => {
    await page.route(/stripe\.com|js\.stripe\.com|smtp|mailgun/i, (route) => route.abort());
});

test.describe('public routes', () => {
    for (const route of publicRoutes) {
        test(`has no Level A or AA violations on ${route}`, async ({ page }) => scan(page, route));
    }
});

for (const [role, routes] of Object.entries(roleRoutes)) {
    test.describe(`${role} routes`, () => {
        for (const route of routes) {
            test(`has no Level A or AA violations on ${route}`, async ({ page }) => {
                await login(page, users[role]);
                await scan(page, route);
            });
        }
    });
}

test('preserves accessible donation validation references after Livewire updates', async ({ page }) => {
    await page.goto('/donate');
    const activeSlide = page.locator('.multi-step__slide[aria-hidden="false"]');
    await activeSlide.getByRole('button', { name: 'Continue', exact: true }).click();
    await activeSlide.getByRole('button', { name: 'Continue', exact: true }).click();
    await expect(page.getByRole('alert')).toHaveCount(3);
    await assertRenderedDom(page);
});

test('restores focus when opening and closing the support dialog', async ({ page }) => {
    await page.goto('/');
    const trigger = page.getByRole('button', { name: 'Open support chat' });
    await trigger.focus();
    await trigger.click();
    await expect(page.locator('#support-chat-dialog')).toBeVisible();
    await page.getByRole('button', { name: 'Close support chat' }).click();
    await expect(trigger).toBeFocused();
});

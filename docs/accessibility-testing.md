# Accessibility browser tests

The browser accessibility suite uses Playwright and axe-core against a local Laravel application. It scans public routes and factory-created user, support and administrator sessions at desktop and mobile viewport sizes.

Run the suite locally:

```bash
npm install
npx playwright install chromium
npm run test:a11y
```

The suite starts `php artisan serve` automatically when the application is not already running. It creates uniquely named users with the existing `UserFactory`, removes them after the run, blocks Stripe and mail-related requests, and does not submit a payment.

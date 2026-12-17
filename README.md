<div align="center">

  <img src="https://capsule-render.vercel.app/api?type=waving&color=0:004A73,50:016597,100:01CBE1&height=120&section=header" width="100%" alt="" />

  <img src="./public/social-card-wide-transparent.png" width="650" alt="WaterDefender" />

  <br />

  <img src="https://readme-typing-svg.demolab.com?font=JetBrains+Mono&weight=500&size=18&duration=3000&pause=1500&color=01CBE1&center=true&vCenter=true&width=600&lines=Designed.+Developed.+Defended.;Built+with+Laravel+%26+Livewire.;TLE2+%E2%80%94+Developer+documentation." alt="WaterDefender project introduction" />

  <br />

  <img src="https://img.shields.io/badge/PHP_8.5-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/Laravel_13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel" />
  <img src="https://img.shields.io/badge/Livewire_4-FB70A9?style=for-the-badge&logo=livewire&logoColor=white" alt="Livewire" />
  <img src="https://img.shields.io/badge/Tailwind_4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS" />

[Technology Stack](#technology-stack) ·
[Getting Started](#getting-started) ·
[Development](#development) ·
[Project Structure](#project-structure) ·
[Database & ERD](#database--erd) ·
[Architecture](#application-architecture) ·
[Deployment](#deployment) ·
[Edge Cases](#edge-cases--error-handling) ·
[Contributing](#contributing) ·
[Developer Wiki](https://github.com/toon-van-berkel/WaterDefender/wiki)

</div>

---

## About

WaterDefender is a fictional educational TLE2 donation and supporter platform built with Laravel and Livewire. It demonstrates one-time and monthly donations, donor accounts, downloadable receipts, real-time support and staff administration. **The project is a demonstration; only Stripe sandbox payments should be used.**

Detailed implementation notes and component usage are available in the [Developer Wiki](https://github.com/toon-van-berkel/WaterDefender/wiki). The visual design is available in [Figma](https://www.figma.com/design/hGwwxIlItXOqkWtlkIBZys/WaterDefender?node-id=401-2110&t=s6K0Yj0ujWUZWVUX-1).

## Technology Stack

| Layer          | Technologies                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| :------------- | :------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| Backend        | <img src="https://img.shields.io/badge/PHP_8.5-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" /> <img src="https://img.shields.io/badge/Laravel_13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel" />                                                                                                                                                                                                                                                                                                                                    |
| Frontend       | <img src="https://img.shields.io/badge/Blade-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Blade" /> <img src="https://img.shields.io/badge/Livewire_4-FB70A9?style=for-the-badge&logo=livewire&logoColor=white" alt="Livewire" /> <img src="https://img.shields.io/badge/Blaze-FB70A9?style=for-the-badge" alt="Blaze" />                                                                                                                                                                                                                                      |
| Styling        | <img src="https://img.shields.io/badge/SCSS-CC6699?style=for-the-badge&logo=sass&logoColor=white" alt="SCSS" /> <img src="https://img.shields.io/badge/Tailwind_4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS" />                                                                                                                                                                                                                                                                                                                            |
| Build tooling  | <img src="https://img.shields.io/badge/Vite%2B-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite+" /> <img src="https://img.shields.io/badge/Node.js-339933?style=for-the-badge&logo=nodedotjs&logoColor=white" alt="Node.js" /> <img src="https://img.shields.io/badge/npm-CB3837?style=for-the-badge&logo=npm&logoColor=white" alt="npm" /> <img src="https://img.shields.io/badge/Composer-885630?style=for-the-badge&logo=composer&logoColor=white" alt="Composer" /> <img src="https://img.shields.io/badge/Volta-4B5563?style=for-the-badge" alt="Volta" /> |
| Authentication | <img src="https://img.shields.io/badge/Laravel_Fortify-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel Fortify" />                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| Broadcasting   | <img src="https://img.shields.io/badge/Laravel_Reverb-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Reverb" /> <img src="https://img.shields.io/badge/Laravel_Echo-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel Echo" />                                                                                                                                                                                                                                                                                                               |
| Visualizations | <img src="https://img.shields.io/badge/Chart.js-FF6384?style=for-the-badge&logo=chartdotjs&logoColor=white" alt="Chart.js" /> <img src="https://img.shields.io/badge/Matter.js-4B5563?style=for-the-badge" alt="Matter.js" />                                                                                                                                                                                                                                                                                                                                                   |
| Receipts       | <img src="https://img.shields.io/badge/Dompdf-4B5563?style=for-the-badge" alt="Dompdf" />                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       |
| Database       | <img src="https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white" alt="SQLite" />                                                                                                                                                                                                                                                                                                                                                                                                                                                           |
| Testing        | <img src="https://img.shields.io/badge/Pest_5-F472B6?style=for-the-badge" alt="Pest" />                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| Code quality   | <img src="https://img.shields.io/badge/Larastan-7C3AED?style=for-the-badge" alt="Larastan" /> <img src="https://img.shields.io/badge/PHPStan-4B5563?style=for-the-badge" alt="PHPStan" /> <img src="https://img.shields.io/badge/Laravel_Pint-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel Pint" /> <img src="https://img.shields.io/badge/Prettier-F7B93E?style=for-the-badge&logo=prettier&logoColor=white" alt="Prettier" />                                                                                                                        |
| Payments       | <img src="https://img.shields.io/badge/Stripe-635BFF?style=for-the-badge&logo=stripe&logoColor=white" alt="Stripe" />                                                                                                                                                                                                                                                                                                                                                                                                                                                           |
| Email testing  | <img src="https://img.shields.io/badge/Mailpit-22C55E?style=for-the-badge" alt="Mailpit" />                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| Containers     | <img src="https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker" /> <img src="https://img.shields.io/badge/Docker_Compose-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker Compose" />                                                                                                                                                                                                                                                                                                                     |
| CI/CD          | <img src="https://img.shields.io/badge/GitHub_Actions-2088FF?style=for-the-badge&logo=githubactions&logoColor=white" alt="GitHub Actions" />                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| Hosting        | <img src="https://img.shields.io/badge/NGINX-009639?style=for-the-badge&logo=nginx&logoColor=white" alt="NGINX" /> <img src="https://img.shields.io/badge/PHP--FPM-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP-FPM" />                                                                                                                                                                                                                                                                                                                                        |

## Getting Started

### Requirements

- PHP 8.5 (project development target). The audited lockfile requires at least PHP 8.4.1; install the extensions required by Composer, including PDO SQLite, cURL, DOM/XML, mbstring, intl and ZIP.
- Composer.
- Node.js 26.13.1 and npm 12.2.3 (Volta pins).
- Git.

### Installation

```bash
git clone https://github.com/toon-van-berkel/WaterDefender.git
cd WaterDefender
[ -f database/database.sqlite ] || touch database/database.sqlite
composer run setup
```

On Windows PowerShell, replace the database creation line with `if (!(Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite }`. The Composer setup script installs dependencies, creates the local environment if absent, generates the application key, applies forced migrations and builds assets. Run it only for a new installation; use the update procedure for an existing installation.

For plain HTTP local development, set `APP_URL=http://localhost:8000`, `BROADCAST_CONNECTION=reverb`, `VITE_REVERB_HOST=127.0.0.1`, `VITE_REVERB_PORT=8080` and `VITE_REVERB_SCHEME=http` in your local `.env`. Generate environment-specific Reverb credentials with `php artisan reverb:install` if needed.

```bash
composer run dev
```

Open the URL printed by the development server (the examples use [localhost:8000](http://localhost:8000)). Start Reverb separately with `php artisan reverb:start` if it is not already running. A queue worker is needed for asynchronous jobs only; donation email delivery and chat broadcasting are synchronous.

For manual setup, Laravel Herd, Mailpit and additional configuration, see [Local Development](https://github.com/toon-van-berkel/WaterDefender/wiki/Local-Development).

### Stripe Configuration (required for donations)

You need access to a Stripe account and its sandbox before donation functionality will work. If you do not have an account, [create one](https://dashboard.stripe.com/register) or request access from the project owner. **Use sandbox/test mode only.**

1. Select the sandbox and retrieve the publishable test key (`pk_test_`) and secret test key (`sk_test_`) from [API keys](https://dashboard.stripe.com/apikeys).
2. In [payment methods](https://dashboard.stripe.com/settings/payment_methods), enable **SEPA Direct Debit** and confirm **Recurring payments: Yes**. Enable **iDEAL | Wero** and, under **Configure payment types**, enable both **One time payments** and **Recurring payments**. The first monthly payment uses iDEAL; later automatic collections use SEPA Direct Debit. The currency is EUR.
3. Create one active monthly donation product in the sandbox [Product catalog](https://dashboard.stripe.com/test/products) and copy its `prod_` ID. The application creates variable monthly prices dynamically; do not use a fixed `price_` ID as the product ID.
4. Configure the following values in the project's `.env` file:

```dotenv
STRIPE_KEY=pk_test_YOUR_PUBLISHABLE_KEY
STRIPE_SECRET=sk_test_YOUR_SECRET_KEY
STRIPE_WEBHOOK_SECRET=whsec_YOUR_LISTENER_OR_ENDPOINT_SECRET
STRIPE_MONTHLY_DONATION_PRODUCT_ID=prod_YOUR_SANDBOX_PRODUCT_ID
```

5. Install the [Stripe CLI](https://docs.stripe.com/cli/install), authenticate with the same sandbox and run a listener:

```bash
stripe login
stripe listen --forward-to http://localhost:8000/stripe/webhook
```

For Herd, use the actual HTTPS development URL. Copy the `whsec_` signing secret printed by the listener into `STRIPE_WEBHOOK_SECRET`, then run `php artisan optimize:clear`. Keep the listener running while testing. For hosted setups, use the endpoint-specific Dashboard signing secret instead.

Use the documented development sandbox baseline: Flexible and hide classic Dashboard billing mode; required SEPA debit initiation notifications on; successful-payment and refund emails off; ordinary renewal and failed-payment emails off; finalized invoice and credit note emails on; SEPA automatic retries up to 2 times within 14 days. After exhausted retries, cancel the subscription and leave the invoice past-due.

The [Stripe Configuration guide](https://github.com/toon-van-berkel/WaterDefender/wiki/Stripe-Configuration) includes the complete Dashboard configuration checklist, exact webhook event list, product setup, hosted endpoint configuration and test scenarios. Never commit API keys, webhook signing secrets or a populated `.env`.

## Development

```bash
composer run test
npm run format:check
node --experimental-test-module-mocks --test tests/Unit/*.test.mjs
```

Use `composer run lint` and `npm run format` to format code. The PHP checks run in GitHub Actions on main/develop pushes and pull requests. The [full command reference](https://github.com/toon-van-berkel/WaterDefender/wiki/Local-Development#development) explains static analysis, formatting and browser-test scope.

## Project Structure

```text
WaterDefender/
├── app/                 # Application logic
├── bootstrap/           # Framework initialization
├── config/              # Application configuration
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/              # Public assets
├── resources/
│   ├── css/             # SCSS and CSS stylesheets
│   ├── js/              # JavaScript
│   └── views/           # Blade and Livewire views
├── routes/              # Application routes
├── tests/
│   ├── Feature/
│   └── Unit/
├── .env.example
├── composer.json
└── package.json
```

Shared Blade interface components live in [resources/views/components](resources/views/components). Reuse the button, popup, form controls, action menu, dropdown, tooltip, pagination and other existing components instead of duplicating UI markup. See the [component catalog](https://github.com/toon-van-berkel/WaterDefender/wiki/UI-Components) for props and usage.

## Application Architecture

WaterDefender uses Blade and Livewire for the interface, Eloquent for database access, Laravel services and actions for business logic, Stripe for payments, Reverb/Echo for real-time chat and Laravel Mail for notifications.

```mermaid
flowchart TD
    A[Donor / Staff] --> B[Blade and Livewire]
    B --> C[Laravel actions and services]
    C --> D[(SQLite)]
    C --> E[Stripe Checkout / Subscriptions]
    E --> F[Signed webhooks]
    F --> C
    C --> G[Email and PDF receipts]
    C --> H[Reverb / Echo support chat]
```

Payment completion is verified on the server rather than inferred from the browser redirect. Personal donation routes enforce ownership; staff permissions are checked separately. For the full donation lifecycle, payment service map, roles and guest activation flow, see [application architecture](https://github.com/toon-van-berkel/WaterDefender/wiki/Application-Architecture#application-architecture).

## Database & ERD

The schema uses SQLite and Laravel migrations as the source of truth. The diagrams below were cross-checked against an exported local SQLite schema from the stabilization phase: 18 application/framework tables, 182 columns and 13 database-enforced foreign keys (excluding SQLite's internal sequence table). The diagrams show the keys and principal business fields; migrations define the complete column list, defaults, indexes and nullability.

### Donations and payments

```mermaid
erDiagram
USERS |o--o{ RECURRING_DONATIONS : owns
    USERS |o--o{ DONATIONS : makes
    RECURRING_DONATIONS |o--o{ DONATIONS : generates
    USERS |o--o{ PENDING_CHECKOUTS : starts
    RECURRING_DONATIONS |o--o{ PENDING_CHECKOUTS : tracks
    DONATIONS |o--o{ DONATION_ADJUSTMENTS : has
    USERS |o--o{ EMAIL_LOGS : receives
    DONATIONS |o--o{ EMAIL_LOGS : generates
    RECURRING_DONATIONS |o--o{ EMAIL_LOGS : generates
    USERS {
        INTEGER id PK
        varchar email UK
        INTEGER roles
        boolean is_guest
        datetime deleted_at
    }
    RECURRING_DONATIONS {
        INTEGER id PK
        INTEGER user_id FK
        numeric amount
        varchar status
        varchar stripe_customer_id
        varchar stripe_subscription_id UK
        varchar stripe_checkout_session_id UK
        datetime paused_at
        datetime canceled_at
        datetime deleted_at
    }
    DONATIONS {
        INTEGER id PK
        INTEGER user_id FK
        INTEGER recurring_donation_id FK
        numeric amount
        varchar type
        varchar payment_method
        varchar stripe_checkout_session_id UK
        varchar stripe_payment_intent_id UK
        varchar stripe_invoice_payment_id UK
        varchar stripe_invoice_id
        varchar donor_email
        datetime confirmation_sent_at
        datetime activation_sent_at
        datetime deleted_at
    }
    PENDING_CHECKOUTS {
        varchar id PK
        INTEGER user_id FK
        INTEGER recurring_donation_id FK
        INTEGER amount_in_cents
        varchar currency
        varchar frequency
        varchar status
        boolean create_account
        TEXT snapshot
        varchar checkout_scope UK
        varchar stripe_checkout_session_id UK
        datetime monthly_consented_at
        varchar monthly_consent_version
        datetime completed_at
        datetime snapshot_purged_at
    }
    DONATION_ADJUSTMENTS {
        INTEGER id PK
        INTEGER donation_id FK
        varchar stripe_object_id UK
        varchar type
        varchar status
        INTEGER amount
        varchar currency
    }
    EMAIL_LOGS {
        INTEGER id PK
        INTEGER user_id FK
        INTEGER donation_id FK
        INTEGER recurring_donation_id FK
        varchar recipient
        varchar type
        varchar status
        varchar idempotency_key UK
        INTEGER attempts
        datetime sent_at
    }
```

- `donations` represents individual recorded payments. `recurring_donations` represents monthly agreements, not individual invoices. Their numeric IDs belong to separate namespaces.
- `pending_checkouts` holds encrypted donor snapshots and a UUID, along with payment scope, amount in cents, status and monthly consent. Its Stripe Checkout Session reference correlates events with subsequent payment records; it is not a foreign key to `donations`. A recurring donation can have several checkout records at the database level; the model exposes the latest checkout.
- `donations.amount` and `recurring_donations.amount` are decimal EUR amounts; `pending_checkouts.amount_in_cents` and `donation_adjustments.amount` are integer minor units. Keep conversions explicit.
- Nullable Stripe payment identifiers and idempotency keys have unique indexes where shown. Stripe invoice IDs and customer IDs are indexed but not unique.
- Donation records retain the submitted donor and billing details separately from editable account profiles. Refunds and disputes are recorded as adjustments rather than overwriting the original payment.

### Accounts, support and audit

```mermaid
erDiagram
USERS ||--o{ PASSKEYS : registers
    USERS |o--o{ SUPPORT_CONVERSATIONS : assigned
    USERS |o--o{ MESSAGES : sends
    USERS |o--o{ ACTIVITY_LOGS : performs
    SUPPORT_CONVERSATIONS |o..o{ MESSAGES : groups_by_uuid
    USERS {
        INTEGER id PK
        varchar name
        varchar email UK
        varchar password
        INTEGER roles
        boolean is_guest
        varchar guest_activation_token_hash
        datetime deleted_at
    }
    PASSKEYS {
        INTEGER id PK
        INTEGER user_id FK
        varchar name
        varchar credential_id UK
        TEXT credential
        datetime last_used_at
    }
    SUPPORT_CONVERSATIONS {
        varchar chat_uuid PK
        varchar sender_name
        varchar status
        INTEGER assigned_to FK
        INTEGER unread_count
        datetime last_message_at
    }
    MESSAGES {
        INTEGER id PK
        varchar chat_uuid
        INTEGER user_id FK
        varchar sender_name
        TEXT body
        boolean is_staff
        datetime created_at
    }
    ACTIVITY_LOGS {
        INTEGER id PK
        INTEGER user_id FK
        varchar event
        varchar subject_type
        INTEGER subject_id
        varchar idempotency_key UK
        datetime created_at
    }
```

All solid links in these diagrams represent actual SQLite foreign keys. The dashed conversation link is an application-level association through `chat_uuid`, not a database constraint. The `activity_logs.subject_type` and `subject_id` pair is a nullable polymorphic Eloquent reference (for example to a donation or user), not a foreign key. A separate nullable `user_id` identifies the actor.

Passkeys cascade on physical user deletion. The other 12 foreign keys use `ON DELETE SET NULL`, preserving historical records; users, donations and recurring donations also support soft deletion. The user role is an integer: 0 = user, 1 = support, 2 = admin.

### Framework tables

| Table                                | Purpose                                                       |
| ------------------------------------ | ------------------------------------------------------------- |
| `migrations`                         | Applied migration history                                     |
| `password_reset_tokens`              | Password reset tokens keyed by email                          |
| `sessions`                           | Session payload and optional indexed user ID (no database FK) |
| `cache`, `cache_locks`               | Shared database cache and locks                               |
| `jobs`, `job_batches`, `failed_jobs` | Queue storage and failure tracking                            |

When changing the schema, create a new migration and update the models, factories, tests and ERD together. Do not edit historical migrations that have already run in shared environments.

## Deployment

The existing hosting setup uses Ubuntu 26.04 LTS, Nginx, PHP 8.5-FPM, SQLite, HTTPS, Laravel Reverb and SMTP.

| Environment | Branch    | Address                                              | Reverb port (internal) |
| ----------- | --------- | ---------------------------------------------------- | ---------------------- |
| Development | `develop` | [dev.waterdefender.eu](https://dev.waterdefender.eu) | 8081                   |
| Production  | `main`    | [waterdefender.eu](https://waterdefender.eu)         | 8080                   |

1. Install Git, PHP/FPM and required extensions, Composer, Node/npm, Nginx and Certbot. Create an independent application checkout, SQLite database and `.env` for each environment.
2. Configure the application URL, disable exposed debug output, set environment-specific [Stripe sandbox and webhook credentials](https://github.com/toon-van-berkel/WaterDefender/wiki/Stripe-Configuration), Reverb configuration and a permitted SMTP provider. Generate an application key **only for a new environment**.
3. Install dependencies, run migrations and build production assets:

```bash
composer install --no-interaction --prefer-dist --optimize-autoloader
php artisan migrate --force
npm ci
npm run build
php artisan optimize:clear
```

4. Serve only Laravel's `public/` directory using Nginx/PHP-FPM; use HTTPS and a WebSocket reverse proxy to the correct Reverb process. Ensure PHP-FPM can write to SQLite, `storage` and `bootstrap/cache`.
5. Supervise Reverb, SMTP and any required queue workers. Configure the Laravel scheduler to invoke the checkout cleanup job daily at 03:00 UTC. The server inspection on 16 December 2026 found running Reverb and SMTP services, but no dedicated Laravel queue or scheduler process or application cron entry in the inspected locations.
6. Verify `php artisan migrate:status`, the `/up` health endpoint, authentication, sandbox payments, mail and WebSockets.

The repository defines a CI-success SSH deployment workflow for development. The server script supports development and production targets. The audited repository has no production deployment workflow. Before an update, back up the SQLite database consistently, validate CI, deploy the correct branch and restart long-running workers where needed. Never run `migrate:fresh` or regenerate the application key on an existing environment.

The [deployment runbook](https://github.com/toon-van-berkel/WaterDefender/wiki/Deployment#deployment) includes the full procedure, environment-variable example, process configuration and update instructions.

## Edge Cases & Error Handling

| Scenario                                                  | Handling                                                                                                                                                                      |
| --------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Repeated checkout or webhook                              | Reuse unchanged eligible sessions, verify Stripe state and prevent duplicate payment records using unique provider references and transactions.                               |
| Failed, cancelled, pending or mismatched payment          | Record only verified successful payments. Preserve resumable bank authorisation and reject inconsistent identity, amount or currency.                                         |
| Guest using a registered email                            | Do not automatically associate donations with an existing user by email or restore disabled accounts. Activation links are signed, time-limited and superseded when reissued. |
| Unauthorized access, account switching or overlapping IDs | Resolve donations and subscriptions separately, enforce ownership and reject stale authenticated Livewire state.                                                              |
| Abandoned donation forms                                  | Expire inactive drafts after 30 minutes. Purge old snapshots only after verified terminal unpaid Stripe state.                                                                |
| Monthly setup and subscription changes                    | Require mandate consent, preserve the current payment method until a new setup is verified and prevent resuming historical subscriptions.                                     |
| Refunds, disputes and email failures                      | Record payment adjustments separately; log notification delivery and failures without falsely reporting successful delivery.                                                  |
| Profile changes                                           | Require consent and current password when applicable; historical payment receipts remain based on stored donor snapshots.                                                     |

The [edge-case reference](https://github.com/toon-van-berkel/WaterDefender/wiki/Edge-Cases-and-Maintenance#edge-cases--error-handling) maps these and additional cases to source code and regression tests. The isolated audit of develop commit `535c0f22152312df79cc1bca920adac2ff4462bc` passed 459 PHP tests (1,989 assertions) and 9 JavaScript tests. See [Automated Tests](https://github.com/toon-van-berkel/WaterDefender/wiki/%5BDoD%5D-Automated-tests) for scope and exclusions.

## Maintenance & Future Development

- Supervise background services, scheduler and queue workers; monitor failed webhooks and mail.
- Consolidate deployment triggers, align runtime versions and verify database backups and restoration.
- Extend end-to-end testing and update migrations, ERDs, configuration and related regression tests together.

See [maintenance recommendations](https://github.com/toon-van-berkel/WaterDefender/wiki/Edge-Cases-and-Maintenance#maintenance--future-development) for details.

## Contributing

Create a feature or fix branch, follow the [Definition of Done](https://github.com/toon-van-berkel/WaterDefender/wiki/Definition-of-Done) and submit a pull request with the relevant test evidence.

## Contributors

<div align="center">

<a href="https://github.com/toon-van-berkel"><img src="https://wsrv.nl/?url=github.com%2Ftoon-van-berkel.png%3Fsize%3D160&amp;w=160&amp;h=160&amp;fit=cover&amp;mask=circle&amp;output=png" width="80" height="80" alt="Toon van Berkel" /></a>
<a href="https://github.com/Tinus899"><img src="https://wsrv.nl/?url=github.com%2FTinus899.png%3Fsize%3D160&amp;w=160&amp;h=160&amp;fit=cover&amp;mask=circle&amp;output=png" width="80" height="80" alt="Martijn Swarte" /></a>
<a href="https://github.com/kellseyvdongen"><img src="https://wsrv.nl/?url=github.com%2Fkellseyvdongen.png%3Fsize%3D160&amp;w=160&amp;h=160&amp;fit=cover&amp;mask=circle&amp;output=png" width="80" height="80" alt="Kellsey van Dongen" /></a>
<a href="https://github.com/KingPeasant1"><img src="https://wsrv.nl/?url=github.com%2FKingPeasant1.png%3Fsize%3D160&amp;w=160&amp;h=160&amp;fit=cover&amp;mask=circle&amp;output=png" width="80" height="80" alt="Ashwendly Martina" /></a>
<a href="https://github.com/IbsenE10"><img src="https://wsrv.nl/?url=github.com%2FIbsenE10.png%3Fsize%3D160&amp;w=160&amp;h=160&amp;fit=cover&amp;mask=circle&amp;output=png" width="80" height="80" alt="Ibsen Enser" /></a>

</div>

[Toon van Berkel](https://github.com/toon-van-berkel) · [Martijn Swarte](https://github.com/Tinus899) · [Kellsey van Dongen](https://github.com/kellseyvdongen) · [Ashwendly Martina](https://github.com/KingPeasant1) · [Ibsen Enser](https://github.com/IbsenE10)

[View repository contribution history](https://github.com/toon-van-berkel/WaterDefender/graphs/contributors).

---

<div align="center">

  <img src="./public/favicon.svg" width="60" alt="WaterDefender" />

  <br />

**Designed. Developed. Defended.**

TLE2 · WaterDefender · License declared in composer.json: MIT

  <img src="https://capsule-render.vercel.app/api?type=waving&color=0:004A73,50:016597,100:01CBE1&height=100&section=footer" width="100%" alt="" />

</div>

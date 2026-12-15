<div align="center">

  <img src="https://capsule-render.vercel.app/api?type=waving&color=0:004A73,50:016597,100:01CBE1&height=120&section=header" width="100%" alt="" />

  <img src="./public/social-card-wide-transparent.png" width="650" alt="WaterDefender" />

  <br />

  <img src="https://readme-typing-svg.demolab.com?font=JetBrains+Mono&weight=500&size=18&duration=3000&pause=1500&color=01CBE1&center=true&vCenter=true&width=600&lines=Designed.+Developed.+Defended.;Built+with+Laravel+%26+Livewire.;TLE2+%E2%80%94+Under+active+development." alt="WaterDefender project introduction" />

  <br />

![Laravel](https://img.shields.io/badge/Laravel_13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.5-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire_4-FB70A9?style=for-the-badge&logo=livewire&logoColor=white)
![SCSS](https://img.shields.io/badge/SCSS-CC6699?style=for-the-badge&logo=sass&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Vite+](https://img.shields.io/badge/Vite%2B-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![Reverb](https://img.shields.io/badge/Laravel_Reverb-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Stripe](https://img.shields.io/badge/Stripe-635BFF?style=for-the-badge&logo=stripe&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white)
![Mailpit](https://img.shields.io/badge/Mailpit-22C55E?style=for-the-badge&logo=maildotru&logoColor=white)

[Getting Started](#getting-started) ·
[Development](#development) ·
[Project Structure](#project-structure) ·
[Configuration](#configuration) ·
[Contributing](#contributing)

</div>

---

## About

WaterDefender is a Laravel-based web application developed as part
of the TLE2 project, combining reactive interfaces, real-time
communication, modern frontend tooling and automated code quality checks.

> [!NOTE]
> The project is currently under active development.

## Technology Stack

| Layer         | Technologies                               |
| :------------ | :----------------------------------------- |
| Backend       | PHP 8.5, Laravel 13                        |
| Frontend      | Blade, Livewire 4, Blaze                   |
| Styling       | SCSS, Tailwind CSS 4                       |
| Build tooling | Vite+, Node.js, npm                        |
| Broadcasting  | Laravel Reverb, Laravel Echo               |
| Database      | SQLite                                     |
| Testing       | Pest 5                                     |
| Code quality  | Larastan, PHPStan, Laravel Pint, Prettier  |
| Payments      | Stripe PHP SDK, Stripe.js, Stripe Elements |
| Email testing | Mailpit                                    |
| Containers    | Docker, Docker Compose                     |

## Getting Started

### Requirements

- PHP 8.5
- Composer
- Node.js 26.13.1
- npm 12.2.3

Node.js and npm versions are managed through Volta.

#### Optional development tools

- Docker with Docker Compose — local email testing.
- Stripe CLI — local payment and webhook testing.
- Stripe Sandbox account access — payment integration.

### Installation

```bash
git clone https://github.com/toon-van-berkel/WaterDefender.git
cd WaterDefender
composer run setup
```

The setup script installs dependencies, configures the environment,
generates the application key, runs migrations and builds frontend assets.

Configure Reverb if the required environment variables are missing:

```bash
php artisan reverb:install
```

Ensure `BROADCAST_CONNECTION=reverb` is set in `.env`.

<details>
<summary><b>Manual installation</b></summary>

<br />

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan reverb:install
npm install
npm run build
```

For Windows PowerShell, replace the `cp` command with:

```powershell
Copy-Item .env.example .env
```

If the SQLite database file does not exist, create
`database/database.sqlite` before running the migrations.

</details>

### Run locally

```bash
composer run dev
```

If Reverb is not started by the development script, run it
in a separate terminal:

```bash
php artisan reverb:start
```

Ensure a queue worker is running for queued background jobs
and broadcasts.

Open [localhost:8000](http://localhost:8000) in your browser.

<details>
<summary><b>Running with Laravel Herd</b></summary>

<br />

Ensure Herd uses PHP 8.5:

```bash
herd use 8.5
herd restart
```

Secure the `waterdefender.test` domain through Herd and configure
the following variables in `.env`:

```dotenv
APP_URL=https://waterdefender.test

BROADCAST_CONNECTION=reverb

REVERB_HOST=waterdefender.test
REVERB_PORT=8080
REVERB_SCHEME=https
```

For secure Vite WebSocket connections, ensure `vite.config.js`
uses the correct TLS certificate and HMR configuration.

Inside the Laravel Vite plugin:

```javascript
detectTls: 'waterdefender.test',
```

Inside the Vite server configuration:

```javascript
hmr: {
    host: 'waterdefender.test',
    protocol: 'wss',
},
```

Start the following services in separate terminals:

```bash
npm run dev
```

```bash
php artisan reverb:start --hostname=waterdefender.test
```

```bash
php artisan queue:work
```

Open [waterdefender.test](https://waterdefender.test) in your browser.

</details>

### Updating an existing installation

After pulling changes, synchronize local dependencies and migrations:

```bash
composer install
npm install
php artisan migrate
php artisan optimize:clear
```

Check `.env.example` for new environment variables and restart
the development services when necessary.

### Local Development Services

Additional services are required when developing or testing
email delivery and payment functionality.

#### Mailpit — Email Testing

Mailpit provides a local SMTP server and web interface for inspecting
outgoing emails without sending them to real recipients.

Ensure Docker is running and start the Mailpit container:

```bash
docker compose up -d mailpit
```

Configure the following variables in `.env`:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="no-reply@waterdefender.eu"
MAIL_FROM_NAME="${APP_NAME}"
```

Ensure `MAIL_URL` does not override the local SMTP configuration.

Open the Mailpit inbox at
[localhost:8025](http://localhost:8025).

Check the container status:

```bash
docker compose ps
```

Stop the container when it is no longer required:

```bash
docker compose stop mailpit
```

#### Stripe — Payment Testing

WaterDefender uses Stripe Elements and Checkout Sessions
to process one-time donations.

Install the [Stripe CLI](https://docs.stripe.com/stripe-cli)
and authenticate with the appropriate Stripe Sandbox account:

```bash
stripe login
```

Configure the Stripe credentials in `.env`:

```dotenv
STRIPE_KEY=
STRIPE_SECRET=
STRIPE_WEBHOOK_SECRET=
```

Use Sandbox credentials for local development.

Start the Stripe webhook listener in a separate terminal:

```bash
stripe listen --forward-to http://localhost:8000/stripe/webhook --events checkout.session.completed,checkout.session.async_payment_succeeded,checkout.session.async_payment_failed,checkout.session.expired,invoice_payment.paid,invoice.payment_failed,customer.subscription.updated,customer.subscription.deleted,charge.refunded,refund.created,refund.updated,refund.failed,charge.dispute.created,charge.dispute.updated,charge.dispute.closed
```

When using Laravel Herd, use the following command instead:

```bash
stripe listen --forward-to https://waterdefender.test/stripe/webhook --events checkout.session.completed,checkout.session.async_payment_succeeded,checkout.session.async_payment_failed,checkout.session.expired,invoice_payment.paid,invoice.payment_failed,customer.subscription.updated,customer.subscription.deleted,charge.refunded,refund.created,refund.updated,refund.failed,charge.dispute.created,charge.dispute.updated,charge.dispute.closed
```

Copy the webhook signing secret provided by the Stripe CLI
into `STRIPE_WEBHOOK_SECRET` in `.env`.

If the signing secret changes, update the environment configuration
and clear the application cache:

```bash
php artisan optimize:clear
```

Keep the Stripe listener running while testing payments.

> [!IMPORTANT]
> Only use Stripe Sandbox credentials and test payments during
> local development. Never commit API keys or webhook signing secrets.

## Development

### Available Commands

| Command                        | Description                           |
| :----------------------------- | :------------------------------------ |
| `composer run setup`           | Initialize the application            |
| `composer run dev`             | Start the development environment     |
| `composer run test`            | Run the complete quality check suite  |
| `composer run lint`            | Format PHP code                       |
| `composer run lint:check`      | Validate code formatting              |
| `composer run types:check`     | Run static analysis                   |
| `composer run ci:check`        | Run CI checks                         |
| `npm run dev`                  | Start the frontend development server |
| `npm run build`                | Build production assets               |
| `npm run format`               | Format frontend code using Prettier   |
| `php artisan migrate`          | Execute pending migrations            |
| `php artisan reverb:start`     | Start the WebSocket server            |
| `php artisan queue:work`       | Process background jobs               |
| `docker compose up -d mailpit` | Start the local email server          |
| `docker compose stop mailpit`  | Stop the local email server           |
| `docker compose ps`            | Check container status                |
| `stripe login`                 | Authenticate the Stripe CLI           |
| `stripe listen`                | Listen for Stripe webhook events      |

### Quality Control

Every contribution should pass the complete quality check suite.

```bash
composer run test
```

```mermaid
flowchart LR
    A[Source Code] --> B[Laravel Pint]
    B --> C[Larastan]
    C --> D[Pest]
    D --> E[Ready for Review]

    style A fill:#004A73,color:#fff,stroke:#01CBE1
    style B fill:#004A73,color:#fff,stroke:#01CBE1
    style C fill:#004A73,color:#fff,stroke:#01CBE1
    style D fill:#004A73,color:#fff,stroke:#01CBE1
    style E fill:#01CBE1,color:#004A73,stroke:#01CBE1
```

Individual checks can also be executed independently.

```bash
composer run lint:check
composer run types:check
php artisan test
```

### Code Formatting

WaterDefender uses automated code formatting to maintain a consistent
code style across the application.

| Formatter    | Responsibility           | Command             |
| :----------- | :----------------------- | :------------------ |
| Laravel Pint | PHP code formatting      | `composer run lint` |
| Prettier     | Frontend code formatting | `npm run format`    |

Run both formatters before submitting a pull request:

```bash
composer run lint
npm run format
```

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

### Architecture index

Shared interface components

| Component | Purpose |
| :-------- | :------ |
| [Confirmation modal](resources/views/components/confirmation-modal.blade.php) | Use `<x-confirmation-modal>` with `title`, `message`, a Livewire `action` and a trigger label as the slot. Optional labels and `variant="destructive"` customize the dialog. |
| [Button](resources/views/components/button.blade.php) | Use `<x-button>` for consistent controls, including the `danger` variant. |

### Payment details

The dashboard reuses the [Stripe payment step](resources/views/pages/donations/partials/stripe-payment.blade.php)
and Checkout Elements in setup mode for SEPA mandates. The
[recurring donation service](app/Services/StripeRecurringDonationService.php)
verifies the completed setup and updates only the matching subscription.
The signed `checkout.session.completed` webhook and the return page share
this verification. A newer setup supersedes older ones, and the previous
payment method stays in place until verification succeeds.

### Monthly donation product

Set `STRIPE_MONTHLY_DONATION_PRODUCT_ID` to the ID of an active, permanent
Stripe product in each environment. Keep it active while subscriptions reference
it. Checkout and amount changes create monthly EUR prices under this product.
Amount changes disable prorations and retain the billing schedule. Existing
subscriptions switch to the permanent product on their next amount change.

## Configuration

Environment-specific configuration is managed through `.env`.

```dotenv
DB_CONNECTION=sqlite

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

BROADCAST_CONNECTION=reverb
```

Laravel Reverb requires the following environment variables:

```dotenv
REVERB_APP_ID=
REVERB_APP_KEY=
REVERB_APP_SECRET=

REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http

VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"
```

Generate the required credentials using `php artisan reverb:install`.
The credential values must not be empty.

> [!IMPORTANT]
> Never commit a populated `.env` file or hardcode sensitive credentials.

After changing the environment configuration, run:

```bash
php artisan optimize:clear
```

Restart Vite and Reverb when their environment variables change.

## Contributing

1. Create a feature or fix branch.
2. Follow the existing Laravel and frontend conventions.
3. Add or update relevant tests.
4. Format PHP code using `composer run lint`.
5. Format frontend code using `npm run format`.
6. Run `composer run test`.
7. Submit a pull request.

## Contributors

<div align="center">

  <a href="https://github.com/toon-van-berkel/WaterDefender/graphs/contributors">
    <img src="https://contrib.rocks/image?repo=toon-van-berkel/WaterDefender" alt="Contributor Toon van Berkel" />
    <img src="https://contrib.rocks/image?repo=Tinus899/WaterDefender"        alt="Contributor Martijn Swarte" />
    <img src="https://contrib.rocks/image?repo=kellseyvdongen/WaterDefender"  alt="Contributor Kellsey van Dongen" />
    <img src="https://contrib.rocks/image?repo=KingPeasant1/WaterDefender"    alt="Contributor Ashwendly Martina" />
    <img src="https://contrib.rocks/image?repo=IbsenE10/WaterDefender"        alt="Contributor Ibsen Enser" />
  </a>

</div>

---

<div align="center">

  <img src="./public/favicon.svg" width="60" alt="WaterDefender" />

  <br />

**Designed. Developed. Defended.**

TLE2 · WaterDefender · MIT License

  <img src="https://capsule-render.vercel.app/api?type=waving&color=0:004A73,50:016597,100:01CBE1&height=100&section=footer" width="100%" alt="" />

</div>

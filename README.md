# Laravel Starter Kit

A production-ready Laravel 13 starter kit with authentication, billing, roles, media, admin panel, and monitoring — all wired up and ready to go.

## Stack

| Layer | Package | Version |
|---|---|---|
| Framework | Laravel | 13.x |
| UI Components | Tabler UI | latest |
| Reactive UI | Livewire | 4.x |
| Admin Panel | Filament | 5.x |
| Roles & Permissions | spatie/laravel-permission | 8.x |
| Billing | Laravel Cashier (Stripe) | 16.x |
| Media | spatie/laravel-medialibrary | 11.x |
| Activity Log | spatie/laravel-activitylog | 4.x |
| Backups | spatie/laravel-backup | 10.x |
| Health Checks | spatie/laravel-health | 1.x |
| Impersonation | lab404/laravel-impersonate | 1.x |
| Log Viewer | opcodesio/log-viewer | 3.x |
| Monitoring | Telescope + Pulse + Horizon | latest |
| Debug | fruitcake/laravel-debugbar | 4.x (dev) |

## Features

- **Auth** — Login, register, forgot/reset password, email verification (Laravel UI)
- **Roles** — Administrator, Manager, User (spatie/permission + seeders)
- **Billing** — Stripe subscriptions with Free/Pro/Enterprise plans (Laravel Cashier)
- **Admin panel** — Filament 5 at `/admin`, restricted to Administrator role
- **Impersonation** — Admins can impersonate any user
- **Media library** — File uploads via spatie/medialibrary
- **Notifications** — Welcome email, subscription events, admin alerts (queued)
- **Monitoring** — Telescope (dev), Pulse (production), Horizon (queues)
- **PWA** — manifest.webmanifest, service worker, offline page
- **Dark mode** — Default dark, toggle in sidebar

## Requirements

- PHP 8.3+
- MySQL 8+ or PostgreSQL
- Node.js 20+
- Redis (for Horizon/queues in production)
- Composer

## Installation

```bash
git clone git@github.com:mkopcic/laravel-starter-kit.git my-project
cd my-project

composer install
cp .env.example .env
php artisan key:generate

# Configure .env (database, mail, stripe...)

php artisan migrate
php artisan db:seed
```

## Default Credentials

After seeding:

| Email | Password | Role |
|---|---|---|
| `admin@starter-kit.test` | `password` | Administrator |
| `user@starter-kit.test` | `password` | User |

## Environment Variables

Key variables to configure in `.env`:

```env
APP_NAME="My App"
APP_URL=https://myapp.com
ADMIN_EMAIL=admin@myapp.com

# Database
DB_CONNECTION=mysql
DB_DATABASE=my_app
DB_USERNAME=root
DB_PASSWORD=secret

# Stripe
STRIPE_KEY=pk_live_...
STRIPE_SECRET=sk_live_...
STRIPE_WEBHOOK_SECRET=whsec_...
CASHIER_CURRENCY=eur

# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailgun.org
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_FROM_ADDRESS=hello@myapp.com

# Queue (use redis in production)
QUEUE_CONNECTION=redis
```

## Roles & Permissions

| Role | Permissions |
|---|---|
| **Administrator** | All permissions + Filament admin panel |
| **Manager** | users.view, media.view, media.manage |
| **User** | media.view |

Add/modify roles in `database/seeders/RolesSeeder.php`.

## Billing Plans

Three plans are seeded by default (Free/Pro/Enterprise). To activate Stripe billing:

1. Create products and prices in your Stripe dashboard
2. Set `stripe_price_id` on each plan in the database (or update `PlanSeeder`)
3. Set up the Stripe webhook pointing to `/stripe/webhook`

## Admin Panel

Filament admin panel is available at `/admin`. Only users with the **Administrator** role can access it.

Resources included:
- `UserResource` — list, view, edit users
- `PlanResource` — manage subscription plans

## Monitoring

| Tool | URL | Access |
|---|---|---|
| Telescope | `/telescope` | Administrator only |
| Pulse | `/pulse` | Administrator only |
| Horizon | `/horizon` | Administrator only |
| Log Viewer | `/log-viewer` | `logs.view` permission |

Telescope is enabled in all environments by default. Disable in production via `TELESCOPE_ENABLED=false` in `.env` or filter only exceptions.

## Queue Worker

```bash
# Development
php artisan queue:listen --tries=1

# Production (via Horizon)
php artisan horizon
```

## Development

```bash
composer run dev
# Starts: php artisan serve + queue:listen + pail + npm run dev
```

## Roadmap

- [x] Phase 1 — Base installation (auth, roles, billing, Tabler UI, PWA)
- [x] Phase 2 — Admin panel (Filament, UserResource, PlanResource)
- [ ] Phase 3 — Monitoring (Pulse dashboard, Horizon auth, health checks)
- [ ] Phase 4 — AI integration (laravel/ai, Claude provider)
- [ ] Phase 5 — SaaS extensions (Teams, API, 2FA, multi-tenancy)

## License

MIT

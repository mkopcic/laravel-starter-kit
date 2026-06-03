# Laravel Starter Kit

A production-ready Laravel 13 starter kit with authentication, billing, roles, media, admin panel, AI, and monitoring — all wired up and ready to go.

## Stack

| Layer | Package | Version |
|---|---|---|
| Framework | Laravel | 13.x |
| UI Components | Tabler UI | latest (local vendor) |
| Reactive UI | Livewire | 4.x |
| Admin Panel | Filament | 5.x |
| Auth Scaffolding | Laravel UI | 4.x |
| Roles & Permissions | spatie/laravel-permission | 8.x |
| Billing | Laravel Cashier (Stripe) | 16.x |
| Media | spatie/laravel-medialibrary | 11.x |
| Activity Log | spatie/laravel-activitylog | 4.x |
| Backups | spatie/laravel-backup | 10.x |
| Health Checks | spatie/laravel-health | 1.x |
| Impersonation | lab404/laravel-impersonate | 1.x |
| Log Viewer | opcodesio/log-viewer | 3.x |
| Queue Dashboard | Laravel Horizon | 5.x |
| Monitoring | Laravel Pulse | 1.x |
| Debugging | Laravel Telescope | 5.x |
| Debug Bar | fruitcake/laravel-debugbar | 4.x (dev) |
| AI | laravel/ai (Anthropic Claude) | 0.x |
| API Auth | Laravel Sanctum | 4.x |
| 2FA | pragmarx/google2fa | 9.x |
| Settings | spatie/laravel-settings | 3.x |
| Alerts | SweetAlert2 (npm) | 11.x |

## Features

### Auth
- Login, register, forgot/reset password, email verification (Laravel UI)
- All auth views styled with Tabler UI (dark mode default)
- Remember me, show/hide password toggle

### Roles & Permissions
- `Administrator` — full access + Filament admin panel
- `Manager` — user view, media management
- `User` — basic access
- Spatie permission middleware (`role:`, `permission:`) registered globally
- **Admin UI** — `RoleResource` and `PermissionResource` in Filament (`Access Control` group) to manage roles, assign permissions, and edit permissions (gated by `roles.manage`)
- User role assignment + role badge/filter in the Filament `UserResource`

### Billing (Stripe)
- Three seeded plans: Free / Pro / Enterprise
- Stripe Checkout + Billing Portal (Laravel Cashier)
- Webhook handler for subscription created/cancelled events
- Subscription limits middleware (`CheckSubscriptionLimits`)
- `User::getCurrentPlan()` and `User::canAdd($resource)` helpers

### Admin Panel (Filament 5)
- Available at `/admin` — Administrator role only
- `UserResource` — list, view, edit users
- `PlanResource` — manage subscription plans
- `StatsOverviewWidget` — users count, active subscriptions, new users (30d)
- `HealthOverviewWidget` — live health check status from spatie/health

### Teams (SaaS multi-user)
- `Team` + `TeamInvitation` models with full migrations
- `User::teams()` and `User::ownedTeams()` relationships
- Invitation token generated automatically

### REST API (Sanctum)
- `HasApiTokens` on User model
- Versioned routes under `/api/v1/`
- `POST /api/v1/login` — returns Bearer token
- `POST /api/v1/register` — creates user + assigns role + returns token
- `POST /api/v1/logout` — revokes current token
- `GET /api/v1/me` — returns user, roles, permissions, plan

### Two-Factor Authentication
- `TwoFactorAuth` Livewire component at `/settings`
- Enable → QR code scan → confirm code → enabled
- Disable with single click
- Uses `pragmarx/google2fa` (already bundled with Filament)

### AI Assistant
- `laravel/ai` with Anthropic Claude as default provider
- `AssistantAgent` — conversational agent with app context
- `AiChat` Livewire component — chat UI with history, loading state, clear
- Available at `/ai` for all authenticated users

### Monitoring (Administrator only)
- **Telescope** `/telescope` — requests, queries, jobs, mail, exceptions
- **Pulse** `/pulse` — real-time metrics dashboard
- **Horizon** `/horizon` — queue monitoring and management
- **Log Viewer** `/log-viewer` — `logs.view` permission required
- All restricted to Administrator role / appropriate permissions

### Health Checks (spatie/health)
- Database, Cache, Environment, OptimizedApp, Queue
- Results shown in Filament dashboard widget
- `php artisan health:check` runs via schedule every minute

### Backups (spatie/backup)
- Daily `backup:clean` at 01:00, `backup:run` at 02:00
- Failure notifications sent to `ADMIN_EMAIL`
- Stored locally by default, S3-ready

### PWA
- `manifest.webmanifest`, `sw.js`, `offline.html`
- Tabler-styled offline page
- Caches CSS/JS/fonts for offline use

### Feature Toggles (admin)
- `MonitoringSettings` (spatie/laravel-settings) stores which dev tools are enabled
- Filament admin page **System → Monitoring** (`/admin/manage-monitoring`) with toggles for Telescope, Pulse, Horizon and Log Viewer (gated by `settings.manage`)
- Each tool's access gate requires `Administrator` **and** the matching toggle; disabled tools are hidden from the sidebar and return 403

### Activity Log (spatie/activitylog)
- `LogsActivity` on all models (`User`, `Plan`, `Team`, `TeamInvitation`, `ContactSubmission`)
- Logs only dirty attributes, skips empty logs, never logs sensitive fields (password, remember_token, invitation token)
- Each model uses a named log (`user`, `plan`, `team`, …) for easy filtering

### Auth Events & Notifications
- Event listeners (registered in `AppServiceProvider`):
  - `Registered` → `SendNewUserNotifications`: welcome email to the user (with dashboard link) + `AdminNewUser` email to `ADMIN_EMAIL`
  - `Login` → `LogSuccessfulLogin`: activity-log entry (IP, user-agent) + `AdminAuthActivity` email to admin
  - `Logout` → `LogSuccessfulLogout`: activity-log entry + admin email
- All registration/auth emails use responsive **Tabler-styled HTML templates** in `resources/views/emails/`

### Frontend UX
- **SweetAlert2** (installed via npm, bundled by Vite into `resources/js/app.js`, loaded globally via `@vite`)
  - Delete confirmations: add `data-confirm-delete` to any link/button/form (optional `data-confirm-title` / `data-confirm-text`)
- **Tabler/Bootstrap toasts**: `window.showToast(message, type, title?)`; session `success`/`error` flashes auto-render as toasts globally

### Other
- Contact form with `ContactSubmission` model
- Privacy Policy + Terms of Service pages
- Media library at `/media` (spatie/medialibrary)
- Impersonation (Administrator → any non-admin user)
- Dark mode toggle in sidebar (persisted in localStorage)

---

## Live Demo

**[https://starter.bbk-osijek.hr](https://starter.bbk-osijek.hr)**

| Email | Password | Role |
|---|---|---|
| `admin@starter-kit.test` | `password` | Administrator |
| `user@starter-kit.test` | `password` | User |

---

## Requirements

- PHP 8.3+ (tested on 8.4)
- MySQL 8+ / MariaDB 10.6+
- Node.js 20+ (for `npm run build`)
- Redis (recommended for queues/Horizon in production)
- Composer 2

## Quick Start (Virtualmin / cPanel)

Clone into the domain's `public_html`, then point the **DocumentRoot** to `public_html/public`:

```apache
DocumentRoot /home/<user>/public_html/public
<Directory /home/<user>/public_html/public>
    AllowOverride All
    Require all granted
</Directory>
```

```bash
git clone git@github.com:mkopcic/laravel-starter-kit.git .
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate

# Edit .env — set APP_URL, DB_*, STRIPE_*, ANTHROPIC_API_KEY...

php artisan migrate --force
php artisan db:seed --force

npm install && npm run build
php artisan storage:link
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

> **Note:** The `database/migrations/2026_06_02_084441_create_team_user_table.php` must run **after** `create_teams_table` — the timestamps in this repo already ensure correct order.

## Quick Start (local)

```bash
git clone git@github.com:mkopcic/laravel-starter-kit.git my-project
cd my-project

composer install
cp .env.example .env
php artisan key:generate

# Edit .env — set DB_*, MAIL_*, STRIPE_*, ANTHROPIC_API_KEY...

php artisan migrate
php artisan db:seed

npm install && npm run build
php artisan serve
```

## Key Environment Variables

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

# AI (Claude)
AI_DEFAULT_PROVIDER=anthropic
ANTHROPIC_API_KEY=sk-ant-...

# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_FROM_ADDRESS=hello@myapp.com

# Queue (redis in production)
QUEUE_CONNECTION=redis
```

## API Usage

```bash
# Register
curl -X POST https://myapp.com/api/v1/register \
  -H "Content-Type: application/json" \
  -d '{"name":"John","email":"john@example.com","password":"secret","password_confirmation":"secret"}'

# Login
curl -X POST https://myapp.com/api/v1/login \
  -H "Content-Type: application/json" \
  -d '{"email":"john@example.com","password":"secret","device_name":"my-app"}'

# Authenticated request
curl https://myapp.com/api/v1/me \
  -H "Authorization: Bearer {token}"
```

## Directory Structure

```
app/
├── Ai/Agents/            # Laravel AI agents
├── Filament/
│   ├── Resources/        # UserResource, PlanResource
│   └── Widgets/          # StatsOverviewWidget, HealthOverviewWidget
├── Http/
│   ├── Controllers/
│   │   ├── Api/V1/       # AuthController, UserController (Sanctum)
│   │   └── ...           # Web controllers
│   └── Middleware/       # CheckSubscriptionLimits
├── Livewire/             # AiChat, TwoFactorAuth
├── Models/               # User, Plan, Team, TeamInvitation, ContactSubmission
├── Notifications/        # 5 notification classes
└── Providers/            # AppServiceProvider, Filament, Telescope, Horizon
database/
├── migrations/           # 20+ migrations
└── seeders/              # RolesSeeder, PlanSeeder, UsersSeeder
resources/views/
├── auth/                 # login, register, forgot/reset password, verify (Tabler)
├── layouts/              # app.blade.php, public.blade.php
├── partials/             # navigation.blade.php
├── livewire/             # ai-chat, two-factor-auth
├── ai/, settings/        # AI chat page, settings page
├── subscription/         # pricing, manage
├── admin/                # users table
└── pages/                # privacy, terms, contact
routes/
├── web.php
├── api.php               # v1 API routes
└── console.php           # scheduled commands
```

## Scheduled Commands

| Command | Schedule | Purpose |
|---|---|---|
| `backup:clean` | Daily 01:00 | Remove old backups |
| `backup:run` | Daily 02:00 | Create backup |
| `health:check` | Every minute | Run health checks |
| `horizon:snapshot` | Every 5 minutes | Horizon metrics |
| `telescope:prune --hours=48` | Daily | Prune Telescope entries |

## Monitoring URLs

| Tool | URL | Access |
|---|---|---|
| Filament Admin | `/admin` | Administrator role |
| Telescope | `/telescope` | Administrator role |
| Pulse | `/pulse` | Administrator role |
| Horizon | `/horizon` | Administrator role |
| Log Viewer | `/log-viewer` | `logs.view` permission |
| Health | `/up` | Public (Laravel health endpoint) |

## Roadmap

- [x] Phase 1 — Base installation (Laravel 13, Laravel UI + Tabler, Livewire, PWA)
- [x] Phase 2 — Admin panel (Filament 5, UserResource, PlanResource, widgets)
- [x] Phase 3 — Monitoring (Telescope, Pulse, Horizon, health checks, backups, schedule)
- [x] Phase 4 — AI integration (laravel/ai, Claude, AiChat Livewire component)
- [x] Phase 5 — SaaS extensions (Teams, Sanctum API v1, 2FA, Settings page)
- [x] Phase 6 — Access control UI (Role/Permission resources), monitoring feature toggles, activity logging on all models, auth event notifications + Tabler HTML emails, SweetAlert2 + Tabler toasts

## License

MIT

# Smart Blood Inventory & Temperature Monitoring System

Laravel 11 backend API for blood bag inventory management, refrigerator temperature monitoring, risk analytics, and critical alert processing.

## Submission package

| Requirement | Where to find it |
|-------------|------------------|
| GitHub Repository | Push this repo (see [docs/SUBMISSION.md](docs/SUBMISSION.md)) |
| Database SQL Dump | [database/dumps/demo.sql](database/dumps/demo.sql) |
| Postman Collection | [postman/Smart-Blood-Inventory.postman_collection.json](postman/Smart-Blood-Inventory.postman_collection.json) |
| Swagger Docs | [http://127.0.0.1:8000/api/documentation](http://127.0.0.1:8000/api/documentation) after `php artisan serve` |
| README (setup) | This file |
| Architecture explanation | [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) |
| Frontend console (demo UI) | [http://127.0.0.1:8000](http://127.0.0.1:8000) — see [Frontend section](#frontend-api-console-ui) |

Full checklist: [docs/SUBMISSION.md](docs/SUBMISSION.md)

## Tech Stack

- PHP 8.2+
- Laravel 11
- Laravel Sanctum (API tokens)
- MySQL 8 (assessment target) / SQLite (local + tests)
- Database queue driver
- L5-Swagger (OpenAPI)

## Features

- Role-based auth: Admin, Blood Bank Staff, Monitoring User
- Blood bank / refrigerator / blood bag CRUD
- Temperature ingest with risk analysis
- Blood expiry prediction APIs
- Dashboard analytics (cached) + live polling snapshot
- Critical temperature alerts via Jobs + Events + Notifications
- Real RFC 6238 TOTP 2FA
- Policies, Form Requests, API Resources, Observers, Service classes
- Unit & feature tests (`php artisan test`)
- Built-in browser frontend console (Blade + vanilla JS) for demoing the API

## Requirements

- PHP 8.2+ with extensions: `pdo_mysql` or `pdo_sqlite`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`
- Composer 2.x
- MySQL 8.x (recommended for submission) or SQLite for quick local runs
- Optional: Redis (for production cache/queues)

## Quick Start (SQLite)

```bash
composer install
cp .env.example .env
php artisan key:generate

# Ensure SQLite file exists (Laravel may already create it)
# Windows PowerShell:
New-Item -ItemType File -Force database/database.sqlite

# .env already defaults to sqlite for local demos
php artisan migrate --seed
php artisan serve
```

API base URL: `http://127.0.0.1:8000/api`

## MySQL Setup (Assessment Target)

1. Create database:

```sql
CREATE DATABASE bloodbank CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Update `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bloodbank
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database
CACHE_STORE=database
```

3. Migrate and seed:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

4. Or import the SQL dump (schema + demo data):

```bash
mysql -u root -p bloodbank < database/dumps/demo.sql
```

Refresh the dump after re-seeding:

```bash
php artisan db:seed
php scripts/export_demo_sql.php
```

## Demo Users

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@bloodbank.test | password |
| Staff | staff@bloodbank.test | password |
| Staff (East) | staff.east@bloodbank.test | password |
| Monitoring | monitor@bloodbank.test | password |

## Queue Worker

Alert and notification processing uses queued jobs:

```bash
php artisan queue:work
```

Also schedule expiry marking (optional cron):

```bash
php artisan schedule:work
# or cron: * * * * * php artisan schedule:run
```

## Key API Endpoints

### Auth
- `POST /api/auth/login` (throttled: 5/min)
- `POST /api/auth/logout`
- `GET /api/auth/me`
- `GET /api/auth/tokens` / `DELETE /api/auth/tokens/{id}`
- `POST /api/auth/2fa/enable|confirm|disable|verify`

### Inventory
- `/api/blood-banks` CRUD
- `/api/refrigerators` CRUD
- `/api/blood-bags` CRUD
- `POST /api/refrigerators/{id}/temperature-logs`

### Analytics & Alerts
- `GET /api/dashboard`
- `GET /api/dashboard/live` — live snapshot (overview + latest temps + open alerts + revision) for polling / Echo
- `GET /api/refrigerators/{id}/risk-analysis`
- `GET /api/analytics/expiry/within-24h`
- `GET /api/analytics/expiry/expired`
- `GET /api/analytics/expiry/near-risk`
- `GET /api/alerts`
- `POST /api/alerts/{id}/resolve`

### Example login

```bash
curl -X POST http://127.0.0.1:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"admin@bloodbank.test\",\"password\":\"password\",\"device_name\":\"curl\"}"
```

Use the returned token:

```bash
curl http://127.0.0.1:8000/api/dashboard \
  -H "Authorization: Bearer YOUR_TOKEN"
```

## Documentation

| Artifact | Location |
|----------|----------|
| Architecture | [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) |
| Scaling discussion | [docs/SCALING.md](docs/SCALING.md) |
| Submission checklist | [docs/SUBMISSION.md](docs/SUBMISSION.md) |
| Swagger UI | `http://127.0.0.1:8000/api/documentation` |
| OpenAPI JSON | `storage/api-docs/api-docs.json` |
| Postman collection | [postman/Smart-Blood-Inventory.postman_collection.json](postman/Smart-Blood-Inventory.postman_collection.json) |
| SQL dump | [database/dumps/demo.sql](database/dumps/demo.sql) |

Import Postman: **Import** → select the collection JSON → set `base_url` if needed → run **Login** (token auto-saved).

Regenerate Swagger:

```bash
php artisan l5-swagger:generate
```

## Temperature Rules

| Range | Status |
|-------|--------|
| 2°C – 6°C | Safe |
| 6°C – 8°C | Warning |
| Above 8°C | Critical |

**Risk %** = `(Unsafe Minutes / Total Minutes) × 100`  
Each temperature log represents one minute.

Critical alert fires when temperature stays **above 8°C for 10 continuous minutes**.

## Testing

PHPUnit uses in-memory SQLite (`phpunit.xml`).

```bash
php artisan test
```

Coverage includes:

- **Unit:** temperature bands, TOTP, risk %, expiry math, alert streak detection, bag mutators/accessors
- **Feature:** Sanctum login/2FA, role gates, blood-bag CRUD, temperature ingest → critical alert pipeline, dashboard/live, alert resolve

## Frontend (API Console UI)

A lightweight browser frontend ships with the backend — no separate Node app or SPA build step.

| Item | Detail |
|------|--------|
| URL | [http://127.0.0.1:8000](http://127.0.0.1:8000) (web route `/`) |
| Source | [`resources/views/console.blade.php`](resources/views/console.blade.php) |
| Stack | Blade + vanilla JavaScript (calls `/api/*` with Sanctum Bearer tokens) |
| Auth storage | Token in `localStorage` (`sbi_token`) |

### Start it

```bash
php artisan serve
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000) and log in with a demo user (e.g. `admin@bloodbank.test` / `password`).

### What you can do in the UI

| Tab | Features |
|-----|----------|
| **Dashboard** | Overview stats, stock by blood group, fridge health, **live mode** (polls `/api/dashboard/live` every 2.5s), live temperature feed, open alerts |
| **Blood Bags** | List inventory; Admin/Staff can create, update, delete |
| **Refrigerators** | List fridges; Admin/Staff can ingest temperature readings |
| **Analytics** | Expiry within 24h, expired bags, near-risk % |
| **Alerts** | Unresolved alerts; Admin/Staff can resolve |
| **Security / 2FA** | Device tokens, enable/confirm/disable TOTP |

### Role-aware UI

- **Admin / Staff** — full write actions (bags, temperatures, resolve alerts)
- **Monitoring** — read-only; write panels are locked with a permissions banner

This console is a **demo / assessment UI** for exercising the API end-to-end. Production clients can use the same REST endpoints via Postman, Swagger, or a dedicated SPA.

## Two-Factor Authentication (TOTP)

Production-style RFC 6238 TOTP (Google Authenticator / Authy compatible):

1. `POST /api/auth/2fa/enable` — returns Base32 `secret`, `otpauth_uri`, and `qr_code_url`
2. Scan QR (or enter secret) in an authenticator app
3. `POST /api/auth/2fa/confirm` with `{ "code": "123456" }` — enables 2FA
4. Subsequent logins require `two_factor_code` alongside email/password
5. `POST /api/auth/2fa/disable` to turn off

2FA is **not** enforced until confirmed with a valid live TOTP code.

Success:

```json
{ "success": true, "message": "Success", "data": {} }
```

Error:

```json
{ "success": false, "message": "Validation failed.", "errors": {} }
```

## License

MIT

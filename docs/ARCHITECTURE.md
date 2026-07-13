# Architecture Explanation

## Overview

The Smart Blood Inventory & Temperature Monitoring System is a Laravel 11 API designed around clear domain boundaries: authentication, inventory, temperature monitoring, analytics, and alerting.

```mermaid
flowchart LR
  Client --> API[API Routes]
  API --> Auth[Sanctum + Role Middleware]
  Auth --> Ctrl[Controllers]
  Ctrl --> Req[Form Requests]
  Ctrl --> Svc[Services]
  Svc --> Eloquent[Eloquent Models]
  Svc --> Jobs[Queue Jobs]
  Jobs --> Events[Events]
  Events --> Notify[Notifications]
  Eloquent --> DB[(MySQL)]
```

## Layering

| Layer | Responsibility |
|-------|----------------|
| Controllers (`app/Http/Controllers/Api`) | HTTP input/output only |
| Form Requests | Validation + authorization gates |
| API Resources | Consistent JSON shaping |
| Services | Business logic and analytics |
| Policies | Model-level authorization |
| Models | Relationships, casts, accessors/mutators |
| Jobs / Events / Listeners / Notifications | Async alert pipeline |
| Observers | Auto-expire blood bags on save |

## Domain Model & Relationships

```mermaid
erDiagram
  User ||--o{ BloodBankUser : assigned
  BloodBank ||--o{ BloodBankUser : has
  BloodBank ||--o{ Refrigerator : hasMany
  Refrigerator ||--o{ BloodBag : hasMany
  Refrigerator ||--o{ TemperatureLog : hasMany
  Refrigerator ||--o{ Alert : hasMany
```

Eloquent usage demonstrated:

- `with(['refrigerator.bloodBank'])` nested eager loading
- `withCount(['bloodBags', 'temperatureLogs', 'alerts'])`
- `whereHas('bloodBags', ...)` relationship filtering
- Accessors: `BloodBag::is_expired`, `Refrigerator::current_status`
- Mutators: uppercase `bag_number` / `blood_group`

## Authentication & Authorization

- **Sanctum** personal access tokens
- Roles stored as enum on `users.role`: `admin`, `staff`, `monitoring`
- Middleware `role:admin,staff` protects write routes
- Policies enforce blood-bank scoping for staff/monitoring users
- Device token listing/revocation via Sanctum
- Real RFC 6238 TOTP 2FA (`TotpService` + enable/confirm/disable)
- Login rate limited (`throttle:5,1`)

## Real-time dashboard

- API: `GET /api/dashboard/live` returns overview + latest temperatures + unresolved alerts + `revision`
- Cache invalidation bumps `dashboard:revision` and broadcasts `dashboard.updated`
- Critical alerts broadcast as `critical.temperature` on channels `dashboard`, `alerts`, `blood-banks.{id}`
- Console UI auto-polls every 2.5s when Live is on (works with Sanctum bearer tokens; production can swap to Laravel Echo + Reverb/Pusher)

## Mathematical Logic

### Temperature risk (`TemperatureRiskService`)

For each refrigerator/day:

- Daily average / highest / lowest temperature
- Unsafe minutes = logs outside 2–6°C
- Risk % = unsafe_minutes / total_minutes × 100
- Health score = 100 − risk %

### Expiry prediction (`BloodExpiryService`)

- Bags expiring within N hours (default 24)
- Already expired inventory
- Near-risk percentage of non-dispatched inventory

### Dashboard (`DashboardService`)

Aggregates stock, health scores, critical alerts, today’s average temperature, and expiry risk. Results are cached for 60 seconds.

## Critical Alert Pipeline

When temperature remains **> 8°C for 10 continuous minutes**:

1. `AlertDetectionService` inspects recent logs
2. Dispatches `ProcessCriticalAlertJob`
3. Job stores `alerts` history
4. Fires `CriticalTemperatureDetected` event
5. Listener queues `CriticalTemperatureNotification` (database + mail)

## Advanced Laravel Concepts Implemented

1. Form Requests
2. API Resources
3. Service Classes
4. Policies
5. Jobs + Queues
6. Events & Listeners
7. Notifications
8. Observer Pattern
9. Caching
10. Custom Helper Functions (`api_success` / `api_error`)

## Error Handling

All API errors use a standard envelope:

```json
{ "success": false, "message": "...", "errors": {} }
```

Validation exceptions and HTTP exceptions are normalized in `bootstrap/app.php`.

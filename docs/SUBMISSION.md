# Submission Checklist

Assessment deliverables for **Smart Blood Inventory & Temperature Monitoring System**.

| Requirement | Location | Status |
|-------------|----------|--------|
| GitHub Repository | Push this project to GitHub (see below) | Prepare locally, then push |
| Database SQL Dump | [`database/dumps/demo.sql`](../database/dumps/demo.sql) | Included |
| Postman Collection | [`postman/Smart-Blood-Inventory.postman_collection.json`](../postman/Smart-Blood-Inventory.postman_collection.json) | Included |
| Swagger / OpenAPI Docs | UI: `/api/documentation` · Spec: `storage/api-docs/api-docs.json` · Source: `app/OpenApi/OpenApiSpec.php` | Included |
| README (setup) | [`README.md`](../README.md) | Included |
| Architecture explanation | [`docs/ARCHITECTURE.md`](ARCHITECTURE.md) | Included |

Also included (recommended):

- Scaling notes: [`docs/SCALING.md`](SCALING.md)
- Unit & feature tests: `tests/` (`php artisan test`)
- Minimal API console UI: `http://127.0.0.1:8000` (see README **Frontend** section)

## Import SQL dump

```bash
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS bloodbank CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p bloodbank < database/dumps/demo.sql
```

Or recreate from migrations + seed:

```bash
php artisan migrate:fresh --seed
```

## Publish to GitHub

```bash
git init
git add .
git commit -m "Initial submission: Smart Blood Inventory API"
gh repo create Smart-Blood-Inventory-Temperature-Monitoring-System --public --source=. --remote=origin --push
```

Share the repository URL with the assessment submission form.

# Performance & Scaling Discussion

This document explains how the system can scale to high-volume temperature ingestion while remaining queryable and resilient.

## Target Load: 10 Million Temperature Logs / Day

Assumptions:

- ~7,000 refrigerators reporting once per minute ≈ 10M rows/day
- Writes are append-only; reads are analytics/dashboard focused

## 1. Database Indexing Strategy

Already applied in migrations:

- `temperature_logs (refrigerator_id, recorded_at)` composite index for fridge-scoped time scans
- `blood_bags (status)`, `(expiry_date)`, `(blood_group, status)`
- `alerts (refrigerator_id, severity, created_at)`

Additional production indexes:

- Covering index for dashboard aggregates: `(refrigerator_id, recorded_at, temperature)`
- Partial/filtered indexes (PostgreSQL) for unresolved alerts

## 2. Query Optimization

- Prefer aggregate SQL (`AVG`, `MAX`, `MIN`, `COUNT`) over loading millions of Eloquent models
- Keep analytics windowed (today / last 24h) instead of full-table scans
- Use eager loading (`with`, `withCount`) to eliminate N+1 on inventory endpoints
- Paginate list endpoints; never return unbounded log collections

## 3. Partitioning Strategy

Partition `temperature_logs` by month (RANGE on `recorded_at`):

| Partition | Range |
|-----------|-------|
| `temperature_logs_2026_07` | July 2026 |
| `temperature_logs_2026_08` | August 2026 |

Benefits:

- Faster prune/archive of old months
- Smaller indexes per partition
- Parallel scans for multi-month reports

MySQL 8 supports native partitioning; alternatively use separate monthly tables + union views.

## 4. Queue Optimization

Critical alerts must not block ingest:

- Keep temperature ingest endpoint thin: insert log + dispatch detection job
- Use Redis queues with dedicated workers for `alerts` and `notifications`
- Horizontally scale workers (`queue:work --queue=alerts,default`)
- Configure retries + `failed_jobs` monitoring
- Use unique/idempotent job keys to avoid duplicate critical alerts

## 5. Read/Write Separation

```mermaid
flowchart LR
  API[API Nodes] -->|writes| Primary[(MySQL Primary)]
  API -->|reads analytics| Replica[(Read Replica)]
  Primary -->|replication| Replica
```

- Route ingest writes to primary
- Route dashboard/risk queries to replicas
- Laravel `read` / `write` DB config hosts

## 6. Redis Caching

Cache expensive dashboard payloads and per-fridge daily risk summaries:

- Key example: `dashboard:overview:user:{id}` (TTL 60s)
- Key example: `risk:fridge:{id}:{date}` (TTL 60s; SQL-aggregated risk stats)
- Targeted invalidation via `CacheInvalidationService` (never `Cache::flush()`):
  - blood bag changes → dashboards for that blood bank’s users + admins
  - temperature ingest / alerts → risk key for fridge + related dashboards
- Risk math uses SQL `AVG`/`MAX`/`MIN`/`SUM(CASE…)` instead of loading all logs into PHP

Redis is also preferred for:

- Queue backend
- Rate limiting counters
- Hot “latest temperature” values

## 7. Storage Optimization

- Keep hot data (last 30–90 days) on primary SSD storage
- Archive older logs to cold object storage (S3/Parquet) for compliance reports
- Store only necessary columns in hot table; avoid wide unused attributes
- Compress historical partitions

## 8. Failover Handling

- Primary/replica automatic failover (Managed MySQL / ProxySQL / Orchestrator)
- Multi-AZ API deployment behind load balancer
- Queue durability via Redis Sentinel / managed Redis
- Health endpoint (`/up`) for orchestration probes
- Circuit-break notifications if mail provider is down (still persist DB notifications)

## 9. Ingest Architecture at Scale

For 10M+/day, evolve from synchronous HTTP inserts to:

1. IoT gateways → message bus (Kafka/SQS)
2. Batch consumers insert in chunks (1000–5000 rows)
3. Streaming aggregators maintain minute-level rollups
4. Alert detector consumes rollups, not raw row-by-row HTTP

Rollup table example:

`temperature_minute_stats (refrigerator_id, minute, avg_temp, max_temp, min_temp, unsafe_flag)`

Dashboard then queries millions fewer rows.

## 10. Practical Next Steps for This Codebase

1. Move queue/cache drivers to Redis in production
2. Add monthly partitions for `temperature_logs`
3. Introduce minute rollup job
4. Separate read connection for analytics endpoints
5. Add observability (slow query log, Horizon, metrics on ingest lag)

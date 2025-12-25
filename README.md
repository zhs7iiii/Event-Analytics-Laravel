# Event Analytics Platform (Laravel)
A backend-first analytics system built with Laravel that ingests high volume event data, processes it asynchronously, and exposes fast, read-optimized metrics APIs. 

## This project explores how real analytics systems work:
* High throughput event ingestion
* Append-only dta modeling
* Asynchronous batch processing
* Pre-aggregated metrics
* Correct handling of late arriving events

## High-level architecture

Client Apps  
    ↓  
POST /events  
    ↓  
raw_events (append-only)  
    ↓  
Batch workers (queues + schedules)  
    ↓  
Aggregated Tables  
    ↓  
Metrics API (fast reads)  

> Key idea: 
> Write fast, process later, read from precompiled data.

## Event Ingestion
Endpoint
```Http
POST /api/events
```
Example Payload
```Json
{
    "event": "purchase",
    "user_id": "u_123",
    "properties": {
        "price": "49.99",
        "currency": "USD"
    },
    "timestamp": "2025-01-01"
}
```
## Design Decisions
* Minimal validation for speed
* Append-only storage
* Idempotency via event hashing
* No aggregation in HTTP requests

## Data Model
Raw events  
events_raw
* Source of truth
* Never updated or deleted
* Supports late-arriving events

Aggregates  
* events_daily_agg - event counts per day
* daily_active_users - unique users per day (DAU)
* funnels_result - conversion metrics
* dirty_dates - tracks days needing re-aggregation

## Asynchronous Processing
All heavy work happens outside HTTP requests:
* Scheduled batch jobs
* Queue workers
* Transactional locking to avoid double processing
* Safe reprocessing via raw data
This keeps ingestion fast nd predictable under load.

## Metrics Supported
* DAU
* WAU
* MAU
* Pre-aggregated for fast queries

### Funnels
```
user_signup -> purchase
```
* Order-aware
* Time-window constrained
* Computed in daily batches
  
### Late-Arriving Events
* Aggregates are recomputable
* Affected dates ar marked "dirty"
* Periodic rebuilds ensure correctness

## Metrics API

### DAU
```Http
GET /api/metrics/?from=2025-01-01&to=2025-01-31
```
### WAU / MAU
```Http
GET /api/metrics/wau
GET /api/metrics/mau
```
### Funnels
```Http
GET /api/metrics/funnels/signup_to_purchase
```
All endpoints
* Read from aggregated tables only
* Are cacheable
* Avoid raw event scans

## Syntethic Data Generation
The project includes an event simulation command:
```bash
php artisan events:simulate --users=5000 --days=30
```
This simulates:
* Realistic user behaviour
* FUnnel drop-offs
* TIme-of-day activity
* High-volume ingestion

This allows local testing at production-like scale

## Design Principles
* Append-only data
* Asynchronous by default
* Recomputable aggregates
* Read-optimized APIs


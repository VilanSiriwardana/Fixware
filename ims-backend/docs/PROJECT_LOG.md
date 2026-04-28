# 📘 Project Log — Inventory Management System

## 1. Project Overview

- Purpose: Centralized Inventory Management for tracking items, locations (cupboards/places), and borrow/return lifecycle.
- Tech stack: Laravel (PHP), PostgreSQL, Sanctum (API auth), Eloquent ORM.

## 2. Database Design

### Tables (migrations implemented)

- users
- roles
- cupboards
- places
- items
- borrow_records
- audit_logs
- password_reset_tokens
- sessions
- personal_access_tokens (Sanctum migration published)

### Key relationships

- `users.role_id` → `roles.id`
- `places.cupboard_id` → `cupboards.id`
- `items.place_id` → `places.id`
- `items.created_by` → `users.id`
- `borrow_records.item_id` → `items.id`
- `borrow_records.created_by` → `users.id`
- `audit_logs.user_id` → `users.id`

### Constraints & design decisions

- PostgreSQL CHECK constraints for numeric fields (e.g., `items.quantity >= 0`, `borrow_records.quantity > 0`).
- JSONB columns for `audit_logs.old_value` and `audit_logs.new_value` to store structured snapshots.
- Use of `foreignId(...)->constrained()` and cascade/null rules where appropriate.

## 3. Backend Architecture

- Clean architecture: business logic lives in services under `app/Services`.
- Controllers are thin and only handle HTTP concerns and request/response mapping.
- Request validation is implemented via Form Requests in `app/Http/Requests`.
- Audit logging is centralized in `app/Services/AuditLogService.php` and invoked by observers and services.

## 4. Core Features Implemented

### 4.1 Inventory Management

- Item lifecycle: create/update/delete via Eloquent models and observers.
- Model: `App\Models\Item` with relationships to `Place` and `User`.

### 4.2 Borrowing System

- Borrow flow: `InventoryService::borrowItem()`
    - Validates requested quantity
    - Uses `DB::transaction()` and `lockForUpdate()` on `items` row
    - Decrements `items.quantity` and updates `items.status` when empty
    - Creates a `borrow_records` row
- Return flow: `InventoryService::returnItem()`
    - Locks borrow record and item
    - Prevents double returns
    - Restores `items.quantity` and sets `items.status` back to `IN_STORE`
- Concurrency: pessimistic locking via `lockForUpdate()` to avoid race conditions.

### 4.3 Audit Logging System

- Central service: `app/Services/AuditLogService.php`
    - `log(string $action, string $entityType, int $entityId, ?array $oldValue, ?array $newValue)`
    - Encapsulates user attribution via `auth()->id()` and IP via `request()->ip()`.
    - Safe: wrapped in try/catch—logging failures do not abort core transactions.
- Model observers:
    - `ItemObserver`, `UserObserver`, `PlaceObserver`, `CupboardObserver`, `BorrowRecordObserver`
    - Observe created/updated/deleted lifecycle events and produce structured `old_value`/`new_value` payloads.
- Business-level logs:
    - `InventoryService` emits `ITEM_BORROWED` and `ITEM_RETURNED` (old/new item states).
    - Borrow create/update logs are produced by `BorrowRecordObserver`.
- Action constants standardized in `AuditLogService` (e.g., `ITEM_CREATED`, `BORROW_CREATED`).

### 4.4 API Layer

- Endpoints implemented:
    - POST `/api/items/{id}/borrow` -> `ItemController@borrow`
    - POST `/api/borrows/{id}/return` -> `BorrowController@returnItem`
    - GET `/api/audit-logs` -> `AuditLogController@index` (filters + pagination)
- Auth: `auth` middleware for borrow/return; `auth:sanctum` for audit logs.

## 5. Key Engineering Decisions

- Transactions: All inventory mutations run inside `DB::transaction()` to guarantee atomicity.
- Pessimistic locking: `lockForUpdate()` used to prevent concurrent updates leading to inconsistent stock; chosen because borrow operations are high-contention for the same inventory rows.
- Centralized audit logging: Keeps controllers/services clean and provides a single place to manage formatting, attribution, and error handling.
- Observers: Model-level events ensure entity lifecycle changes (create/update/delete) are always logged, even if triggered outside service flows.
- Quiet logging in critical flows: `Item::withoutEvents()` used inside `InventoryService` to avoid duplicate observer logs when the service already emits domain-specific audit events.

## 6. Issues Encountered & Fixes

- Missing Sanctum dependency when protecting audit endpoint with `auth:sanctum`.
    - Fix: installed `laravel/sanctum`, published migration, and added `HasApiTokens` trait to `User`.
- Duplicate borrow logs initially (service + observer both emitted borrow logs).
    - Fix: moved `BORROW_CREATED`/`BORROW_UPDATED` logging responsibility solely to `BorrowRecordObserver` and kept item-level logs in the service.
- Factory/seeder mismatch with custom `users` schema.
    - Fix: updated `UserFactory` and `DatabaseSeeder` to create `role_id`, `is_active`, and avoid `email_verified_at` assumptions.

## 7. Current System Status

- Completed:
    - Migrations for schema (users, roles, cupboards, places, items, borrow_records, audit_logs)
    - Models and relationships
    - Inventory service (borrow/return) with transactional locking
    - Centralized audit logging service and observers
    - Audit log API with filtering and pagination
    - Sanctum installed and configured for token auth
- Partially completed / Pending:
    - Role-based access enforcement for audit API (optional admin restriction)
    - Integration/feature tests for audit log generation (recommended next step)

## 8. Next Steps

- Add automated tests asserting audit log rows for borrow/return and observer-triggered events.
- Implement admin-only policy for `/api/audit-logs` (e.g., `role: ADMIN` gate).
- Add retention policy and periodic cleanup/archival for `audit_logs` (e.g., older than X years).
- Consider indexing `audit_logs` on `(entity_type, entity_id)` and `created_at` for query performance.

## 🔄 Change Log

### [2026-04-27] — Initial implementation and audit system completion

- What was implemented:
    - Service layer `InventoryService` with borrow/return transactions and `lockForUpdate`.
    - Centralized `AuditLogService` and action constants.
    - Observers for `Item`, `User`, `Place`, `Cupboard`, and `BorrowRecord`.
    - Audit log API endpoint with pagination and filtering.
    - Sanctum installation and `User` model updated with `HasApiTokens`.
- Files affected (not exhaustive):
    - `app/Services/InventoryService.php`
    - `app/Services/AuditLogService.php`
    - `app/Observers/ItemObserver.php`
    - `app/Observers/BorrowRecordObserver.php`
    - `app/Observers/UserObserver.php`
    - `app/Observers/PlaceObserver.php`
    - `app/Observers/CupboardObserver.php`
    - `app/Http/Controllers/AuditLogController.php`
    - `app/Http/Resources/AuditLogResource.php`
    - `app/Http/Requests/AuditLogIndexRequest.php`
    - `routes/api.php`
    - `app/Providers/AppServiceProvider.php`
- Why:
    - Provide robust, auditable inventory transactions and a centralized place for compliance and debugging.
- Notes:
    - All changes were implemented with failure-safety in mind—audit writing never aborts the main transaction.

---

### How to append future changes

1. Open `docs/PROJECT_LOG.md` and append a new section under `## 🔄 Change Log` following the template:

```
### [YYYY-MM-DD] — Feature/Change Title
* What was implemented
* Files affected
* Why it was done
* Any issues or decisions
```

2. Keep entries concise and technical.

---

(Generated automatically on 2026-04-27)

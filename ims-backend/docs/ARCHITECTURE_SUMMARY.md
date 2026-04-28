# Architecture Summary — Inventory Management System

Short summary for quick review.

- Purpose: Track inventory items, locations, and borrow lifecycle with full auditability.
- Stack: Laravel, PostgreSQL, Sanctum, Eloquent ORM.

Key Layers:

- Models: Eloquent models under `app/Models` (Item, Place, Cupboard, User, Role, BorrowRecord, AuditLog).
- Service Layer: `app/Services/InventoryService.php` handles borrow/return business logic with transactions and pessimistic locking.
- Audit Logging: `app/Services/AuditLogService.php` centralizes audit writes; observers log model lifecycle events.
- HTTP/API: Thin controllers delegating to services; routes in `routes/api.php`.

Audit API:

- `GET /api/audit-logs` — filters: `entity_type`, `action`, `user_id`, `created_at_from`, `created_at_to`.

Security:

- API protected with `auth` and `auth:sanctum` where applicable.
- Recommended: add role-based gate for audit logs (`ADMIN` role).

Operational notes:

- Use `DB::transaction()` and `lockForUpdate()` for inventory operations.
- Observers ensure entity lifecycle auditing across the application.

(Generated 2026-04-27)

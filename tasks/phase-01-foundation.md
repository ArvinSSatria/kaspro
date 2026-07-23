# Phase 1: Foundation

## 1. Scope
- **Environment Setup**: Docker, PostgreSQL, Redis, Laravel, Next.js.
- **Authentication**: Login, Logout, Profile, using Laravel Sanctum.
- **Multi-tenant Foundation**: `companies` table, scoping all subsequent data.
- **User Management**: `users`, `roles`, `permissions`, role assignment.
- **Master Data Dasar**: `outlets`, `warehouses`.
- **System**: Audit logs, Basic settings.

## 2. Acceptance Criteria
- [x] Docker Compose successfully starts Laravel, Next.js, PostgreSQL, and Redis.
  Evidence: Verified via `docker compose ps` (all running and healthy).
- [x] PostgreSQL migrations run successfully from a clean database.
  Evidence: Verified via `php artisan migrate:fresh --seed`.
- [x] Redis connectivity is verified.
  Evidence: Verified via `php artisan test` and `queue:work`.
- [x] User can log in and receive an API token (or Sanctum cookie).
  Evidence: Verified via automated test suite `Phase1Test`.
- [x] Super Admin can create a new Company and assign an Owner user.
  Evidence: Verified via automated test suite.
- [x] Users can only access data belonging to their `company_id`.
  Evidence: Verified via automated test suite.
- [x] Roles and Permissions are enforced on API endpoints.
  Evidence: Verified via automated test suite.
- [x] CRUD operations work for Outlets and Warehouses.
  Evidence: Verified via automated test suite.
- [x] Audit log automatically records create/update/delete actions on tracked models.
  Evidence: Verified via automated test suite.

## 3. Database Schema (Phase 1)
- `companies`: id, name, code, is_active, created_at, updated_at
- `outlets`: id, company_id, code, name, address, phone, is_active, created_at, updated_at
- `warehouses`: id, company_id, code, name, address, is_active, created_at, updated_at
- `users`: id, company_id, name, email, password, is_active, created_at, updated_at
- `roles`: id, company_id, name, created_at, updated_at
- `permissions`: id, name, module
- `role_permissions`: role_id, permission_id
- `user_roles`: user_id, role_id
- `audit_logs`: id, company_id, user_id, module, action, record_id, old_data, new_data, ip_address, user_agent, created_at
- `settings`: id, company_id, key, value, type

# Phase 1: Foundation

## 1. Scope
- **Environment Setup**: Docker, PostgreSQL, Redis, Laravel, Next.js.
- **Authentication**: Login, Logout, Profile, using Laravel Sanctum.
- **Multi-tenant Foundation**: `companies` table, scoping all subsequent data.
- **User Management**: `users`, `roles`, `permissions`, role assignment.
- **Master Data Dasar**: `outlets`, `warehouses`.
- **System**: Audit logs, Basic settings.

## 2. Acceptance Criteria
- [x] Docker Compose can start the entire stack (Laravel, Next.js, Postgres, Redis) - *Replaced with SQLite due to missing Docker.*
- [x] User can log in and receive an API token (or Sanctum cookie).
- [x] Super Admin can create a new Company and assign an Owner user.
- [x] Users can only access data belonging to their `company_id`.
- [x] Roles and Permissions are enforced on API endpoints.
- [x] CRUD operations work for Outlets and Warehouses.
- [x] Audit log automatically records create/update/delete actions on tracked models.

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

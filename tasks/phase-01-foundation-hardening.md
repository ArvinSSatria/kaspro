# PROMPT PERBAIKAN PHASE 1 — FOUNDATION HARDENING

Baca dan pahami terlebih dahulu:

- `AGENTS.md`
- seluruh dokumen di folder `/docs`
- `/tasks/phase-01-foundation.md`
- seluruh implementasi backend dan frontend yang sudah dibuat pada Phase 1

Tugas Anda adalah melakukan **audit, perbaikan, penguatan, dan verifikasi ulang Phase 1 Foundation**.

Jangan lanjut ke Phase 2.

Jangan membuat modul produk, inventory, POS, pembelian, keuangan, akuntansi, reporting, subscription, atau billing.

Fokus hanya memperbaiki fondasi Phase 1 agar benar-benar siap menjadi dasar aplikasi POS berbasis web dan future SaaS.

---

## 1. Tujuan Perbaikan

Phase 1 saat ini telah memiliki:

- Laravel backend
- Next.js frontend
- Laravel Sanctum authentication
- Companies
- Users
- Roles
- Permissions
- Outlets
- Warehouses
- Settings
- Audit Logs
- Multi-tenant company scope
- Basic frontend pages
- Basic automated tests

Namun implementasi belum boleh dianggap selesai karena:

- Docker belum diverifikasi
- PostgreSQL belum digunakan untuk testing
- Redis belum diverifikasi
- Acceptance criteria masih ditandai selesai walaupun belum terbukti
- Automated tests masih sangat terbatas
- Struktur Super Admin dan tenant user belum jelas
- Database constraints belum lengkap
- Audit log belum cukup kuat
- Role dan permission belum sepenuhnya diverifikasi
- CRUD outlet dan warehouse belum memiliki test lengkap
- Tenant isolation perlu diperkuat
- Error response API perlu distandarkan

Lakukan perbaikan sampai Phase 1 benar-benar tervalidasi.

---

# 2. Aturan Utama

## 1. Infrastructure & Environment
* [x] **Docker Stack**: `docker-compose.yml` terkonfigurasi dengan service `backend`, `frontend`, `postgres`, dan `redis`.
* [x] **Database Production Ready**: Tidak ada SQLite. Semua env (termasuk testing) harus menggunakan PostgreSQL (`DB_CONNECTION=pgsql`).
* [x] **Queue & Cache**: Semua handler (termasuk `QUEUE_CONNECTION` dan `CACHE_STORE`) wajib menggunakan `redis`.ular monolith.
- Jangan menambahkan fitur di luar scope.
- Jangan mengubah business rule tanpa mendokumentasikannya.
- Jangan menandai checklist selesai tanpa bukti implementasi dan test.
- Jangan menyatakan Phase 1 selesai jika masih ada test, migration, lint, type-check, build, atau infrastructure verification yang gagal.
- Jangan menggunakan mock sebagai pengganti implementasi aktual.
- Jangan menyimpan secret di source code.
- Gunakan environment variables.
- Seluruh data tenant wajib terisolasi berdasarkan `company_id`.

---

# 3. Perbaiki Status Acceptance Criteria

Perbarui `/tasks/phase-01-foundation.md`.

Jangan tandai Docker sebagai selesai jika Docker Compose belum berhasil dijalankan.

Ubah checklist menjadi berbasis bukti.

Gunakan format seperti:

```text
- [ ] Docker Compose successfully starts Laravel, Next.js, PostgreSQL, and Redis.
  Evidence:
  - Command:
  - Result:
  - Date verified:

- [ ] PostgreSQL migrations run successfully from a clean database.
  Evidence:
  - Command:
  - Result:

- [ ] Redis connectivity is verified.
  Evidence:
  - Cache:
  - Queue:
  - Result:
```

Setiap acceptance criterion harus memiliki:

- Status
- Bukti implementasi
- Command yang dijalankan
- Hasil
- Catatan jika masih blocked

---

# 4. Infrastruktur yang Harus Diperbaiki

Pastikan tersedia dan dapat digunakan:

```text
Docker Compose
Laravel
Next.js
PostgreSQL
Redis
Nginx optional for local development
```

Docker Compose minimal harus memiliki service:

```text
backend
frontend
postgres
redis
```

Jika diperlukan tambahkan:

```text
queue-worker
scheduler
```

Buat atau perbaiki:

```text
docker-compose.yml
backend/Dockerfile
frontend/Dockerfile
backend/.env.example
frontend/.env.example
```

Pastikan tidak ada password production atau secret nyata dalam repository.

Gunakan health check untuk PostgreSQL dan Redis.

Container backend hanya boleh start setelah PostgreSQL siap.

---

# 5. Hapus Ketergantungan Development terhadap SQLite

Periksa seluruh konfigurasi backend.

Pastikan default development menggunakan:

```text
DB_CONNECTION=pgsql
```

Gunakan PostgreSQL untuk:

- Migration
- Seeder
- Feature test
- Integration test
- Tenant isolation test
- Authentication test

Jika file test environment memakai SQLite, ubah integration test agar menggunakan PostgreSQL.

Jangan menggunakan fitur database yang hanya berjalan di SQLite.

Pastikan migration kompatibel dengan PostgreSQL.

Jalankan migration dari database kosong:

```bash
php artisan migrate:fresh --seed
```

Pastikan berhasil tanpa modifikasi manual.

---

# 6. Redis Verification

Konfigurasikan Redis untuk:

- Cache
- Queue
- Rate limiting
- Optional session storage

Minimal lakukan verifikasi:

1. Laravel dapat menyimpan dan membaca cache Redis.
2. Queue worker dapat memproses satu test job.
3. Redis connection gagal dengan error yang jelas jika konfigurasi salah.

Buat automated test atau integration command untuk membuktikan Redis berjalan.

Jangan hanya mengandalkan konfigurasi `.env`.

---

# 7. Super Admin dan Tenant User

Perjelas perbedaan antara:

```text
Platform Super Admin
Tenant Owner
Tenant User
```

Gunakan desain berikut kecuali ada alasan teknis kuat untuk memilih desain lain:

```text
Platform Super Admin:
users.company_id = null

Tenant Owner:
users.company_id = company.id

Tenant User:
users.company_id = company.id
```

Tambahkan atau perbaiki aturan:

- Platform Super Admin dapat membuat Company.
- Platform Super Admin dapat membuat Owner pertama untuk Company.
- Tenant Owner tidak dapat membuat atau mengakses Company lain.
- Tenant user tidak dapat melihat user dari Company lain.
- Tenant user tidak dapat mengubah `company_id` melalui request.
- `company_id` harus ditentukan backend berdasarkan authenticated user atau workflow platform admin.
- Frontend tidak boleh menjadi sumber kebenaran untuk `company_id`.

Tambahkan authorization policy dan test untuk seluruh aturan tersebut.

---

# 8. Perbaikan Database Schema

Audit seluruh migration Phase 1.

Gunakan struktur berikut sebagai target.

## Companies

```text
id
name
code
is_active
created_at
updated_at
deleted_at nullable
```

Constraint:

```text
UNIQUE(code)
```

## Users

```text
id
company_id nullable
name
email
email_verified_at nullable
password
is_active
last_login_at nullable
last_login_ip nullable
remember_token nullable
created_at
updated_at
deleted_at nullable
```

Constraint:

```text
UNIQUE(email)
FOREIGN KEY company_id → companies.id
```

## Outlets

```text
id
company_id
code
name
address nullable
phone nullable
is_active
created_at
updated_at
deleted_at nullable
```

Constraint:

```text
UNIQUE(company_id, code)
FOREIGN KEY company_id → companies.id
```

## Warehouses

```text
id
company_id
outlet_id nullable
code
name
address nullable
is_active
created_at
updated_at
deleted_at nullable
```

Constraint:

```text
UNIQUE(company_id, code)
FOREIGN KEY company_id → companies.id
FOREIGN KEY outlet_id → outlets.id
```

Warehouse boleh:

- Terhubung ke outlet
- Menjadi gudang pusat dengan `outlet_id = null`

Pastikan outlet yang dipilih berasal dari company yang sama.

## Roles

```text
id
company_id nullable
name
created_at
updated_at
```

Constraint:

```text
UNIQUE(company_id, name)
```

Aturan:

- Global platform role dapat memiliki `company_id = null`
- Tenant role harus memiliki `company_id`
- User tidak boleh diberikan role dari company lain

## Permissions

```text
id
name
module
description nullable
created_at
updated_at
```

Constraint:

```text
UNIQUE(name)
```

Contoh:

```text
company.create
company.view
user.view
user.create
role.manage
outlet.view
outlet.create
outlet.update
outlet.delete
warehouse.view
warehouse.create
warehouse.update
warehouse.delete
settings.view
settings.update
audit.view
```

## Role Permissions

```text
role_id
permission_id
```

Constraint:

```text
UNIQUE(role_id, permission_id)
```

## User Roles

```text
user_id
role_id
```

Constraint:

```text
UNIQUE(user_id, role_id)
```

Pastikan role yang diberikan compatible dengan company user.

## Audit Logs

Ubah menjadi:

```text
id
company_id nullable
user_id nullable
action
subject_type
subject_id
old_data json nullable
new_data json nullable
ip_address nullable
user_agent nullable
created_at
```

Gunakan polymorphic subject reference:

```text
subject_type
subject_id
```

Audit log harus mencatat:

- create
- update
- delete
- login
- logout
- role assignment
- permission change
- settings update

Audit log tidak boleh menyebabkan transaksi utama gagal jika pencatatan audit mengalami masalah nonkritis, kecuali kebijakan proyek menyatakan sebaliknya.

Hindari audit log mencatat password, token, secret, atau data sensitif.

## Settings

```text
id
company_id
key
value nullable
type
created_at
updated_at
```

Constraint:

```text
UNIQUE(company_id, key)
```

Pastikan user hanya dapat membaca dan mengubah settings company sendiri.

---

# 9. Company Scope dan Tenant Isolation

Audit:

```text
app/Traits/BelongsToCompany.php
app/Models/Scopes/CompanyScope.php
```

Pastikan global scope tidak menimbulkan masalah untuk Platform Super Admin.

Gunakan aturan eksplisit:

- Tenant user selalu scoped ke company sendiri.
- Platform Super Admin dapat melakukan cross-company access hanya pada endpoint yang memang diizinkan.
- Endpoint tenant tidak boleh menerima `company_id` bebas.
- Route model binding tidak boleh membocorkan data tenant lain.
- `findOrFail()` harus tetap tenant-scoped.
- Export, search, count, pagination, relationship, dan eager loading harus tetap tenant-scoped.
- `withoutGlobalScope()` hanya boleh digunakan secara eksplisit dalam service atau policy yang aman.

Tambahkan test untuk:

- ID enumeration
- Route model binding
- Cross-company update
- Cross-company delete
- Cross-company nested relation
- Cross-company role assignment
- Cross-company warehouse outlet assignment

---

# 10. Role dan Permission Enforcement

Pastikan role dan permission bukan sekadar tersimpan di database.

Implementasikan enforcement pada:

- Company creation
- User management
- Role management
- Outlet CRUD
- Warehouse CRUD
- Settings access
- Audit log access

Gunakan Laravel Policies, Gates, atau middleware.

Jangan menaruh seluruh authorization hanya di frontend.

Frontend boleh menyembunyikan menu, tetapi backend harus tetap menolak request unauthorized.

Standard error:

```json
{
  "success": false,
  "message": "You are not authorized to perform this action.",
  "errors": null
}
```

Gunakan HTTP status `403`.

---

# 11. Standardisasi API Response

Buat format response konsisten.

## Success

```json
{
  "success": true,
  "message": "Operation completed successfully.",
  "data": {},
  "meta": {}
}
```

## Validation Error

```json
{
  "success": false,
  "message": "Validation failed.",
  "errors": {
    "field": ["Validation message"]
  }
}
```

## Unauthorized

```json
{
  "success": false,
  "message": "Unauthenticated.",
  "errors": null
}
```

## Forbidden

```json
{
  "success": false,
  "message": "You are not authorized to perform this action.",
  "errors": null
}
```

## Not Found

```json
{
  "success": false,
  "message": "Resource not found.",
  "errors": null
}
```

Perbaiki global exception handler agar response API konsisten.

Jangan mengembalikan stack trace pada production.

---

# 12. Authentication Hardening

Perbaiki dan verifikasi:

- Login
- Logout
- `/api/me`
- Invalid credentials
- Inactive user
- Inactive company
- Revoked token
- Rate limiting
- Login audit log
- Logout audit log
- Last login timestamp
- Last login IP

Pastikan password selalu di-hash.

Jangan mengirim password hash dalam API resource.

Pastikan response user tidak membocorkan internal fields.

---

# 13. CRUD Outlets dan Warehouses

Pastikan CRUD lengkap:

```text
GET collection
GET detail
POST create
PUT/PATCH update
DELETE deactivate or soft delete
```

Gunakan:

- Form Request validation
- Policy authorization
- Tenant scope
- API Resource
- Service class jika ada business logic
- Pagination
- Search
- Active filter

Validasi outlet:

- Code wajib unik dalam company yang sama
- Name wajib
- Phone nullable
- company_id tidak boleh diisi bebas oleh tenant user

Validasi warehouse:

- Code wajib unik dalam company yang sama
- outlet_id harus berasal dari company yang sama
- company_id tidak boleh diisi bebas oleh tenant user

Jangan hard delete outlet atau warehouse yang nanti dapat terkait transaksi.

Untuk Phase 1, gunakan:

- `is_active = false`, atau
- soft delete

Dokumentasikan keputusan yang dipilih.

---

# 14. Audit Log Verification

Buat automated test untuk memastikan audit log mencatat:

- Outlet created
- Outlet updated
- Outlet deleted or deactivated
- Warehouse created
- Warehouse updated
- Warehouse deleted or deactivated
- Settings changed
- Role assigned
- Login
- Logout

Verifikasi:

- `old_data` benar
- `new_data` benar
- user benar
- company benar
- subject type benar
- subject ID benar
- password dan token tidak tercatat

---

# 15. Automated Tests yang Wajib Ditambahkan

Minimal buat test berikut:

```text
test_user_can_login
test_invalid_credentials_are_rejected
test_inactive_user_cannot_login
test_user_can_logout
test_authenticated_user_can_access_profile

test_platform_super_admin_can_create_company
test_platform_super_admin_can_assign_owner
test_tenant_owner_cannot_create_another_company
test_regular_user_cannot_create_company

test_tenant_user_cannot_access_other_company_outlet
test_tenant_user_cannot_update_other_company_outlet
test_tenant_user_cannot_delete_other_company_outlet

test_tenant_user_cannot_access_other_company_warehouse
test_tenant_user_cannot_assign_foreign_company_outlet_to_warehouse

test_user_without_permission_cannot_create_outlet
test_user_with_permission_can_create_outlet
test_user_without_permission_cannot_update_warehouse

test_outlet_crud
test_warehouse_crud
test_outlet_code_is_unique_per_company
test_same_outlet_code_is_allowed_for_different_companies
test_warehouse_code_is_unique_per_company

test_role_cannot_be_assigned_across_company
test_permission_is_enforced_on_api_endpoint

test_audit_log_created_on_create
test_audit_log_created_on_update
test_audit_log_created_on_delete
test_sensitive_data_is_not_stored_in_audit_log

test_setting_key_is_unique_per_company
test_user_cannot_access_other_company_setting

test_postgresql_migrations_run_from_clean_database
test_redis_cache_connection
test_queue_job_can_be_processed
```

Gunakan factories agar test mudah dipelihara.

Jangan hanya menghitung assertion. Pastikan test benar-benar memverifikasi business rule.

---

# 16. Frontend Review

Audit halaman:

```text
/login
/dashboard
/outlets
/warehouses
```

Pastikan:

- Authentication state aman
- Token atau cookie ditangani dengan benar
- Unauthorized user diarahkan ke login
- Forbidden action menampilkan pesan yang benar
- Form memiliki validation
- Loading state
- Empty state
- Error state
- Success notification
- Pagination
- Search
- Create
- Edit
- Delete atau deactivate confirmation
- Permission-based button visibility

Jangan percaya permission frontend sebagai security utama.

Pastikan seluruh request tetap diverifikasi backend.

---

# 17. Health Check

Tambahkan endpoint:

```text
GET /api/health
```

Response minimal:

```json
{
  "success": true,
  "data": {
    "application": "ok",
    "database": "ok",
    "redis": "ok"
  }
}
```

Jangan tampilkan credential, host internal, atau secret.

Jika database atau Redis gagal, gunakan status code yang sesuai.

Tambahkan test endpoint health check.

---

# 18. Logging

Konfigurasikan application logging untuk:

- Error
- Authentication failure
- Authorization failure
- Infrastructure failure
- Queue failure

Jangan log:

- Password
- Access token
- Secret
- Full sensitive request body

Pastikan production tidak menggunakan debug mode.

---

# 19. Dokumentasi

Perbarui:

```text
README.md
AGENTS.md jika diperlukan
/tasks/phase-01-foundation.md
/docs terkait architecture dan security
```

README minimal menjelaskan:

- Prerequisites
- Cara copy `.env`
- Cara menjalankan Docker Compose
- Cara menjalankan migration
- Cara menjalankan seeder
- Akun demo
- Cara menjalankan backend test
- Cara menjalankan frontend test
- Cara build production
- Cara menjalankan queue worker
- Cara memeriksa health endpoint

Dokumentasikan keterbatasan yang masih ada.

---

# 20. Verification Commands

Jalankan dan laporkan hasil command berikut atau padanan yang sesuai:

```bash
docker compose build
docker compose up -d
docker compose ps

## Kriteria Penyelesaian Hardening
1. [x] Script `php artisan migrate:fresh --seed` berjalan sempurna.
2. [x] Script `php artisan test` (jika tersedia) berhasil koneksi ke Postgres (bukan memori).
3. [x] Tidak ada SQLite artifact yang tersisa.
4. [x] Frontend `npm run build` sukses tanpa warning TypeScript / ESLint kritikal.end npm run type-check
docker compose exec frontend npm run test
docker compose exec frontend npm run build
```

Verifikasi juga:

```text
PostgreSQL healthy
Redis healthy
Backend healthy
Frontend accessible
API login works
API health works
Tenant isolation tests pass
Permission tests pass
Audit log tests pass
```

Jika Docker tetap tidak tersedia di host:

- Jangan menandai Docker acceptance criterion selesai.
- Jangan mengganti statusnya dengan SQLite.
- Tandai sebagai blocked.
- Tetap siapkan seluruh Docker configuration.
- Jalankan semua test lain yang memang dapat dijalankan.
- Laporkan dengan jujur bagian yang belum diverifikasi.

---

# 21. Definition of Done Phase 1

Phase 1 hanya boleh dianggap selesai jika:

- Docker Compose configuration tersedia.
- Docker Compose berhasil menjalankan seluruh stack, atau secara jujur ditandai blocked jika host tidak mendukung.
- PostgreSQL digunakan dan migration berjalan dari database kosong.
- Redis terhubung.
- Authentication lengkap dan diuji.
- Super Admin dan tenant user memiliki batas kewenangan jelas.
- Tenant isolation diuji lengkap.
- Role dan permission benar-benar enforced.
- Outlet dan Warehouse CRUD lengkap.
- Database constraints tersedia.
- Audit log lengkap dan diuji.
- API response konsisten.
- Health check tersedia.
- Backend test lulus.
- Frontend lint lulus.
- Frontend type checking lulus.
- Frontend test lulus jika tersedia.
- Frontend production build lulus.
- Dokumentasi diperbarui.
- Acceptance checklist sesuai bukti aktual.
- Tidak ada fitur Phase 2 yang dikerjakan.

---

# 22. Output yang Harus Diberikan

Setelah perbaikan selesai, berikan laporan:

## A. Audit Findings

- Masalah yang ditemukan
- Risiko
- Keputusan perbaikan

## B. Files Created or Modified

Kelompokkan:

- Backend
- Frontend
- Docker
- Tests
- Documentation

## C. Database Changes

- Migration baru
- Migration diubah
- Constraints
- Index
- Foreign keys
- Data migration jika ada

## D. API Changes

- Endpoint
- Authorization
- Response format
- Validation

## E. Security Changes

- Tenant isolation
- Roles
- Permissions
- Authentication
- Audit log
- Rate limiting

## F. Tests Executed

Untuk setiap test command, laporkan:

- Command
- Passed
- Failed
- Skipped
- Alasan skip

## G. Infrastructure Verification

Laporkan:

- Docker
- PostgreSQL
- Redis
- Queue
- Backend
- Frontend
- Health check

## H. Remaining Limitations

Jangan menyembunyikan bagian yang belum diverifikasi.

## I. Final Phase 1 Status

Gunakan salah satu:

```text
COMPLETED AND VERIFIED
COMPLETED WITH BLOCKERS
PARTIALLY COMPLETED
FAILED VERIFICATION
```

Jangan menggunakan status `COMPLETED AND VERIFIED` jika Docker, PostgreSQL, Redis, tests, lint, type-check, atau build belum diverifikasi.

---

# 23. Instruksi Eksekusi

Mulai dengan:

1. Audit repository dan implementasi Phase 1.
2. Tampilkan daftar temuan.
3. Buat rencana perbaikan.
4. Implementasikan seluruh perbaikan Phase 1.
5. Jalankan migration dan seeder.
6. Jalankan seluruh automated tests.
7. Jalankan lint, type-check, dan production build.
8. Perbarui dokumentasi dan checklist.
9. Berikan laporan akhir.

Jangan meminta persetujuan tambahan di tengah proses kecuali terdapat risiko destruktif yang nyata.

Jangan lanjut ke Phase 2 setelah tugas ini selesai.

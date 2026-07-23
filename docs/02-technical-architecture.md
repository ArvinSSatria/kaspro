# 3. TEKNOLOGI YANG DIGUNAKAN

Gunakan teknologi berikut:

## Backend

- Laravel versi stabil terbaru
- PHP versi stabil terbaru
- REST API
- Laravel Sanctum untuk autentikasi
- Laravel Queue
- Laravel Scheduler
- Laravel Policies dan Gates
- Laravel Form Request Validation
- Laravel Events dan Listeners
- Laravel Database Transactions
- Laravel Notifications
- Laravel Activity Log

## Frontend

- Next.js versi stabil terbaru
- TypeScript
- Tailwind CSS
- React Query atau TanStack Query
- React Hook Form
- Zod validation
- Komponen UI modern dan konsisten
- Responsive desktop, tablet, dan mobile

## Database

- PostgreSQL
- Redis untuk cache, session, queue, dan rate limiting

## Deployment

- Docker
- Docker Compose
- Ubuntu VPS
- Nginx
- HTTPS/SSL
- Backup database otomatis
- Environment development, staging, dan production

## Penyimpanan file

Gunakan penyimpanan lokal pada tahap development dan siapkan kompatibilitas dengan S3-compatible storage untuk tahap production.

---

# 5. MULTI-TENANT

Gunakan pendekatan multi-tenant satu database untuk versi awal.

Setiap data bisnis harus memiliki:

```text
company_id
```

Jika relevan, tambahkan:

```text
outlet_id
warehouse_id
created_by
updated_by
```

Pastikan seluruh query hanya dapat mengakses data milik perusahaan pengguna yang sedang login.

Gunakan global scope, middleware, policy, atau service layer untuk mencegah kebocoran data antarperusahaan.

Tidak boleh ada pengguna dari Company A yang dapat melihat data Company B.

---

# 6. SISTEM AUTENTIKASI

Buat fitur:

- Login
- Logout
- Lupa password
- Reset password
- Ganti password
- Profil pengguna
- Session management
- Pembatasan percobaan login
- Aktivasi dan nonaktif pengguna
- Riwayat login
- Opsional two-factor authentication

Role awal:

- Super Admin
- Owner
- Manager
- Accounting
- Warehouse
- Purchasing
- Cashier
- Viewer

Gunakan permission granular, contohnya:

```text
product.view
product.create
product.update
product.delete

sale.view
sale.create
sale.cancel
sale.return

purchase.view
purchase.create
purchase.approve
purchase.return

inventory.view
inventory.adjust
inventory.opname
inventory.transfer

accounting.view
accounting.create_journal
accounting.close_period

report.view
user.manage
settings.manage
```

---

# 26. DATABASE INTI

Minimal buat tabel:

```text
companies
outlets
warehouses

users
roles
permissions
role_permissions
user_roles

products
product_categories
product_brands
product_units
product_unit_conversions
product_barcodes
product_prices

stock_balances
stock_movements
stock_adjustments
stock_adjustment_items
stock_opnames
stock_opname_items
stock_transfers
stock_transfer_items

customers
customer_groups
suppliers

sales
sale_items
sale_payments
sales_returns
sales_return_items

purchase_orders
purchase_order_items
goods_receipts
goods_receipt_items
purchases
purchase_items
purchase_payments
purchase_returns
purchase_return_items

cash_accounts
bank_accounts
cash_transactions
expenses
expense_categories

receivables
receivable_payments
payables
payable_payments

accounts
journal_entries
journal_entry_lines
fiscal_periods
opening_balances

cash_registers
cashier_shifts
cashier_shift_transactions

settings
number_sequences
attachments
activity_logs
notifications
```

Gunakan:

- Primary key
- Foreign key
- Index
- Unique constraint
- Check constraint
- Timestamp
- Soft delete jika relevan

Tambahkan index untuk:

```text
company_id
outlet_id
warehouse_id
product_id
customer_id
supplier_id
transaction_date
status
invoice_number
barcode
sku
```

---

# 28. KEAMANAN

Terapkan:

- Password hashing
- HTTPS
- CSRF protection
- XSS protection
- SQL injection protection
- Rate limiting
- Secure cookie
- Role-based access control
- Tenant isolation
- Input validation
- File upload validation
- MIME type validation
- Maximum file size
- Database backup
- Audit logging
- Session timeout
- Brute-force protection
- API authentication
- API authorization
- Idempotency key untuk transaksi penting

Jangan mempercayai harga, total, diskon, HPP, atau pajak yang dikirim frontend.

Seluruh nilai keuangan harus dihitung ulang di backend.

---

# 29. BACKUP DAN RESTORE

Siapkan:

- Backup database harian
- Retensi backup
- Backup file
- Backup terenkripsi
- Restore database
- Log backup
- Notifikasi jika backup gagal
- Export data perusahaan
- Import data awal

Untuk tahap awal:

- Backup harian
- Retensi 7 harian
- Retensi 4 mingguan
- Retensi 6 bulanan

---

# 30. API

Buat REST API yang konsisten.

Contoh endpoint:

```text
POST   /api/login
POST   /api/logout
GET    /api/me

GET    /api/products
POST   /api/products
GET    /api/products/{id}
PUT    /api/products/{id}
DELETE /api/products/{id}

POST   /api/pos/checkout
POST   /api/pos/hold
POST   /api/pos/resume

GET    /api/sales
POST   /api/sales
POST   /api/sales/{id}/cancel
POST   /api/sales/{id}/return

GET    /api/purchases
POST   /api/purchases

GET    /api/stocks
GET    /api/stock-movements
POST   /api/stock-adjustments
POST   /api/stock-transfers

GET    /api/reports/sales
GET    /api/reports/stocks
GET    /api/reports/profit-loss
GET    /api/reports/balance-sheet
```

Gunakan response format konsisten:

```json
{
  "success": true,
  "message": "Transaction completed successfully",
  "data": {},
  "meta": {}
}
```

Gunakan error format:

```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {}
}
```

---

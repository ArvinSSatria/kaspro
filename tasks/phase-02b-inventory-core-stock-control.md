# Phase 2B — Inventory Core & Stock Control

## 1. Objective

Membangun mesin inventory yang:

- Multi-tenant
- Multi-warehouse
- Akurat
- Transaction-safe
- Audit-friendly
- Concurrent-safe
- Tidak menyimpan stok langsung pada tabel products
- Siap digunakan oleh Purchasing, Sales, dan POS

Phase ini mencakup:

- Inventory balance
- Stock movement
- Opening stock
- Stock adjustment
- Stock transfer
- Stock ledger
- Moving average valuation

Phase ini belum mencakup:

- Purchase order
- Goods receipt dari purchasing
- Sales order
- POS checkout
- Sales return
- Purchase return
- Accounting journal

---

## 2. Scope

### 2.1 Inventory Balances

Menyimpan saldo stok terkini per:

```text
company
warehouse
product atau variant
```

Suggested schema:

```text
inventory_balances
- id
- company_id
- warehouse_id
- product_id nullable
- product_variant_id nullable
- quantity decimal(20,4)
- average_cost decimal(20,4)
- inventory_value decimal(20,4)
- last_movement_at nullable
- created_at
- updated_at
```

Constraints:

```text
UNIQUE(
    company_id,
    warehouse_id,
    product_id,
    product_variant_id
)
```

Business rules:

- Product atau variant harus berasal dari company yang sama
- Warehouse harus berasal dari company yang sama
- Hanya salah satu `product_id` atau `product_variant_id` yang diisi
- Balance tidak boleh diubah langsung dari controller
- Balance hanya berubah melalui InventoryService
- Gunakan row-level locking saat update balance
- Service product tidak boleh memiliki inventory balance

### 2.2 Stock Movements

Stock movement menjadi sumber kebenaran utama inventory.

Suggested schema:

```text
stock_movements
- id
- company_id
- warehouse_id
- product_id nullable
- product_variant_id nullable
- movement_type
- reference_type nullable
- reference_id nullable
- reference_number nullable
- quantity_in decimal(20,4) default 0
- quantity_out decimal(20,4) default 0
- unit_cost decimal(20,4) default 0
- total_cost decimal(20,4) default 0
- balance_after decimal(20,4)
- average_cost_after decimal(20,4)
- occurred_at
- notes nullable
- created_by
- created_at
```

Allowed movement types:

```text
opening_stock
adjustment_in
adjustment_out
transfer_in
transfer_out
purchase_in
purchase_return_out
sale_out
sale_return_in
```

Implementasikan pada Phase 2B hanya:

```text
opening_stock
adjustment_in
adjustment_out
transfer_in
transfer_out
```

Business rules:

- Stock movement bersifat immutable
- Posted movement tidak boleh di-update
- Posted movement tidak boleh di-delete
- Koreksi dilakukan melalui reversal atau adjustment baru
- `quantity_in` dan `quantity_out` tidak boleh keduanya lebih dari nol
- Satu movement hanya boleh memiliki salah satu quantity direction
- Semua movement wajib memiliki audit trail
- Reference menghubungkan movement dengan transaksi sumber
- Product, variant, warehouse, dan user harus tenant-consistent

### 2.3 Opening Stock

Fitur:

- Input opening stock per warehouse
- Input quantity
- Input unit cost
- Bulk opening stock
- Preview before posting
- Post once
- Prevent duplicate posting
- Opening stock history

Business rules:

- Hanya product dengan `track_inventory = true`
- Service product ditolak
- Warehouse dan product harus berasal dari company yang sama
- Posted opening stock immutable
- Posting menghasilkan stock movement
- Posting memperbarui inventory balance
- Gunakan database transaction dan row lock
- Duplicate request harus dicegah
- Quantity harus lebih dari nol
- Unit cost tidak boleh negatif

Suggested schema:

```text
opening_stock_documents
- id
- company_id
- warehouse_id
- document_number
- status
- posting_date
- notes nullable
- created_by
- posted_by nullable
- posted_at nullable
- created_at
- updated_at
```

```text
opening_stock_items
- id
- company_id
- opening_stock_document_id
- product_id nullable
- product_variant_id nullable
- quantity decimal(20,4)
- unit_cost decimal(20,4)
- total_cost decimal(20,4)
- created_at
- updated_at
```

Status:

```text
draft
posted
cancelled
```

### 2.4 Stock Adjustments

Fitur:

- Adjustment in
- Adjustment out
- Reason
- Notes
- Draft
- Post
- Adjustment history
- Reversal support

Contoh alasan:

```text
Damaged
Lost
Expired
Found stock
Manual correction
```

Suggested schema:

```text
stock_adjustments
- id
- company_id
- warehouse_id
- document_number
- adjustment_type
- status
- adjustment_date
- reason
- notes nullable
- created_by
- posted_by nullable
- posted_at nullable
- created_at
- updated_at
```

```text
stock_adjustment_items
- id
- company_id
- stock_adjustment_id
- product_id nullable
- product_variant_id nullable
- quantity decimal(20,4)
- unit_cost decimal(20,4) nullable
- notes nullable
- created_at
- updated_at
```

Business rules:

- Posted adjustment immutable
- Adjustment out tidak boleh menyebabkan stok negatif jika product melarang negative stock
- Adjustment in menggunakan unit cost yang valid
- Semua posting menggunakan `DB::transaction()`
- Gunakan idempotency protection
- Adjustment draft boleh diedit
- Cancel hanya diperbolehkan sebelum posting

### 2.5 Stock Transfers

Fitur:

- Transfer antar-warehouse
- Draft
- Ship
- Receive
- Cancel sebelum ship
- Transfer history

Suggested schema:

```text
stock_transfers
- id
- company_id
- transfer_number
- source_warehouse_id
- destination_warehouse_id
- status
- transfer_date
- shipped_at nullable
- received_at nullable
- notes nullable
- created_by
- shipped_by nullable
- received_by nullable
- created_at
- updated_at
```

```text
stock_transfer_items
- id
- company_id
- stock_transfer_id
- product_id nullable
- product_variant_id nullable
- quantity decimal(20,4)
- unit_cost decimal(20,4)
- created_at
- updated_at
```

Status:

```text
draft
in_transit
received
cancelled
```

Business rules:

- Source dan destination harus berbeda
- Source dan destination harus berasal dari company yang sama
- Pada ship:
  - Create `transfer_out`
  - Reduce source balance
- Pada receive:
  - Create `transfer_in`
  - Increase destination balance
- Posted movement immutable
- Transfer tidak boleh di-ship dua kali
- Transfer tidak boleh diterima dua kali
- Received transfer immutable
- Gunakan database transaction dan row locks
- Quantity transfer harus lebih dari nol

### 2.6 Stock Ledger

Fitur:

- View movement history
- Filter by warehouse
- Filter by product
- Filter by variant
- Filter by date
- Filter by movement type
- View running balance
- Pagination
- Prepared for future export

Data ledger berasal dari:

```text
stock_movements
```

Jangan membuat ledger dengan menghitung ulang dari tabel transaksi lain.

### 2.7 Inventory Valuation

Metode awal:

```text
Moving Average
```

Formula:

```text
New Average Cost =
(
    Old Quantity × Old Average Cost
    +
    Incoming Quantity × Incoming Unit Cost
)
/
(
    Old Quantity + Incoming Quantity
)
```

Business rules:

- Gunakan decimal precision tinggi
- Jangan menggunakan float
- Rounding rule wajib terdokumentasi
- Outgoing stock menggunakan average cost saat movement diposting
- Average cost tidak berubah untuk movement out
- Penanganan stok nol harus terdokumentasi
- Semua perhitungan wajib memiliki automated tests
- Inventory value harus konsisten dengan quantity × average cost

---

## 3. Architecture Rules

Gunakan:

```text
Controller
→ Form Request
→ Policy
→ Service
→ Domain Logic
→ Model
→ API Resource
```

Service minimal:

```text
InventoryService
StockMovementService
OpeningStockService
StockAdjustmentService
StockTransferService
InventoryValuationService
```

Rules:

- Tidak boleh update balance langsung
- Tidak boleh create movement dari controller
- Semua posting menggunakan `DB::transaction()`
- Gunakan `lockForUpdate()` pada inventory balance
- Posted document immutable
- Gunakan idempotency protection
- Semua tenant relation wajib divalidasi
- Semua numeric inventory menggunakan decimal
- Semua index endpoint menggunakan pagination
- Authorization wajib melalui Policy
- Validation wajib melalui Form Request
- Response wajib melalui API Resource
- Jangan implementasikan purchasing, sales, POS, atau accounting

---

## 4. API Endpoints

### Inventory Balances

```text
GET /api/inventory/balances
GET /api/inventory/balances/{balance}
```

### Stock Ledger

```text
GET /api/inventory/stock-ledger
```

### Opening Stock

```text
GET    /api/opening-stocks
POST   /api/opening-stocks
GET    /api/opening-stocks/{openingStock}
PUT    /api/opening-stocks/{openingStock}
POST   /api/opening-stocks/{openingStock}/post
POST   /api/opening-stocks/{openingStock}/cancel
```

### Stock Adjustments

```text
GET    /api/stock-adjustments
POST   /api/stock-adjustments
GET    /api/stock-adjustments/{adjustment}
PUT    /api/stock-adjustments/{adjustment}
POST   /api/stock-adjustments/{adjustment}/post
POST   /api/stock-adjustments/{adjustment}/cancel
```

### Stock Transfers

```text
GET    /api/stock-transfers
POST   /api/stock-transfers
GET    /api/stock-transfers/{transfer}
PUT    /api/stock-transfers/{transfer}
POST   /api/stock-transfers/{transfer}/ship
POST   /api/stock-transfers/{transfer}/receive
POST   /api/stock-transfers/{transfer}/cancel
```

---

## 5. Frontend Pages

```text
/inventory
/inventory/stock-ledger
/opening-stocks
/opening-stocks/create
/opening-stocks/[id]
/stock-adjustments
/stock-adjustments/create
/stock-adjustments/[id]
/stock-transfers
/stock-transfers/create
/stock-transfers/[id]
```

Wajib memiliki:

- Pagination
- Search
- Filters
- Status badge
- Confirmation before posting
- Confirmation before shipping
- Confirmation before receiving
- Error state
- Loading state
- Empty state
- Permission-based actions
- Immutable posted document UI
- Validation message yang jelas

---

## 6. Required Tests

### Inventory Balance

- Balance dibuat ketika opening stock diposting
- Balance bertambah saat adjustment in
- Balance berkurang saat adjustment out
- Balance tenant lain tidak dapat diakses
- Warehouse berbeda memiliki saldo terpisah
- Product dan variant disimpan terpisah
- Concurrent update tidak menyebabkan lost update
- Service product ditolak

### Stock Movement

- Movement tercatat untuk setiap posting
- Movement immutable
- Quantity in dan out tervalidasi
- Balance after benar
- Average cost after benar
- Cross-company relation ditolak
- Tenant-provided company_id diabaikan atau ditolak

### Opening Stock

- Draft dapat dibuat
- Draft dapat diedit
- Draft dapat diposting
- Posted document tidak dapat diedit
- Duplicate post ditolak
- Service product ditolak
- Nilai persediaan dihitung benar
- Cross-company product atau warehouse ditolak

### Adjustment

- Adjustment in berhasil
- Adjustment out berhasil
- Negative stock ditolak ketika tidak diizinkan
- Duplicate posting ditolak
- Posted adjustment immutable
- Audit log tercatat
- Existing balance tetap konsisten ketika posting gagal

### Transfer

- Transfer draft berhasil dibuat
- Source dan destination berbeda
- Cross-company warehouse ditolak
- Ship mengurangi source stock
- Receive menambah destination stock
- Duplicate ship ditolak
- Duplicate receive ditolak
- Transfer received immutable
- Source stock tidak berubah bila ship gagal

### Valuation

- Moving average calculation benar
- Decimal precision benar
- Outgoing movement menggunakan average cost
- Stok nol ditangani sesuai rule
- Concurrent posting aman
- Inventory value konsisten

### Security and Authorization

- User tanpa permission menerima 403
- User tenant lain tidak dapat melihat dokumen
- User tenant lain tidak dapat post, ship, receive, atau cancel
- Route model binding tidak membocorkan data antar-company
- Direct ID enumeration tidak membuka data

---

## 7. Acceptance Criteria

- [ ] Inventory balance selesai
- [ ] Stock movement selesai
- [ ] Opening stock selesai
- [ ] Stock adjustment selesai
- [ ] Stock transfer selesai
- [ ] Stock ledger selesai
- [ ] Moving average valuation selesai
- [ ] Semua posting menggunakan DB transaction
- [ ] Row-level locking diterapkan
- [ ] Idempotency protection diterapkan
- [ ] Posted documents immutable
- [ ] Tenant isolation teruji
- [ ] Negative stock rule teruji
- [ ] Cross-company relationship teruji
- [ ] Semua backend tests lulus
- [ ] Frontend lint lulus
- [ ] Frontend type-check lulus
- [ ] Frontend build lulus
- [ ] Tidak ada purchasing transaction
- [ ] Tidak ada sales transaction
- [ ] Tidak ada accounting journal

---

## 8. Definition of Done

Phase 2B hanya selesai jika:

- Seluruh migration berhasil di PostgreSQL
- Seeder berhasil
- Semua stock calculations lulus test
- Concurrency test tersedia dan lulus
- Tenant isolation tervalidasi
- Cross-company relations ditolak
- Posted documents immutable
- Stock ledger akurat
- Moving average akurat
- Negative stock rule konsisten
- Backend tests lulus
- Frontend lint lulus
- Frontend type-check lulus
- Frontend build lulus
- Dokumentasi diperbarui
- Tidak ada fitur Phase 3 yang dikerjakan
- Final status menggunakan salah satu:
  - `COMPLETED AND VERIFIED`
  - `COMPLETED WITH BLOCKERS`
  - `FAILED VERIFICATION`

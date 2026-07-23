# Phase 2A — Product Master & Pricing Foundation

## 1. Objective

Membangun fondasi master data produk dan struktur harga yang:

- Multi-tenant
- Konsisten
- Mudah dikembangkan
- Siap digunakan oleh Inventory, Purchasing, Sales, dan POS
- Tidak mencampurkan transaksi stok

Phase ini belum mencakup:

- Opening stock
- Stock movement
- Stock adjustment
- Stock transfer
- Purchasing transaction
- Sales transaction
- POS checkout
- Inventory valuation
- Accounting journal

---

## 2. Scope

### 2.1 Product Categories

Fitur:

- Create category
- View category list
- View category detail
- Update category
- Deactivate atau soft delete category
- Optional parent category
- Category hierarchy
- Search
- Pagination
- Active status filter

Business rules:

- Category wajib memiliki `company_id`
- Category hanya dapat diakses company pemiliknya
- `code` unik per company
- Parent category harus berasal dari company yang sama
- Category tidak boleh menjadi parent untuk dirinya sendiri
- Circular hierarchy tidak diperbolehkan
- Category yang digunakan product tidak boleh hard delete

Suggested schema:

```text
product_categories
- id
- company_id
- parent_id nullable
- code
- name
- description nullable
- is_active
- sort_order nullable
- created_at
- updated_at
- deleted_at nullable
```

Constraints:

```text
UNIQUE(company_id, code)
FOREIGN KEY company_id → companies.id
FOREIGN KEY parent_id → product_categories.id
```

### 2.2 Brands

Fitur:

- Create brand
- View list
- View detail
- Update
- Deactivate atau soft delete
- Search
- Pagination

Business rules:

- Brand wajib memiliki `company_id`
- `code` unik per company
- Nama boleh sama antar-company
- Brand yang digunakan product tidak boleh hard delete

Suggested schema:

```text
brands
- id
- company_id
- code
- name
- description nullable
- is_active
- created_at
- updated_at
- deleted_at nullable
```

Constraints:

```text
UNIQUE(company_id, code)
```

### 2.3 Units of Measure

Fitur:

- Create unit
- View list
- View detail
- Update
- Deactivate
- Search
- Pagination

Contoh:

```text
PCS
BOX
PACK
KG
GRAM
LITER
ML
```

Business rules:

- Unit wajib memiliki `company_id`
- `code` unik per company
- `precision` menentukan jumlah angka desimal yang diperbolehkan
- Unit yang digunakan product tidak boleh hard delete

Suggested schema:

```text
units
- id
- company_id
- code
- name
- symbol
- precision default 0
- is_active
- created_at
- updated_at
- deleted_at nullable
```

Constraints:

```text
UNIQUE(company_id, code)
```

### 2.4 Taxes

Fitur:

- Create tax
- View list
- View detail
- Update
- Deactivate
- Search
- Pagination

Business rules:

- Tax wajib memiliki `company_id`
- `rate` tidak boleh negatif
- Persentase disimpan menggunakan decimal, bukan float
- Mendukung inclusive atau exclusive
- Tax yang digunakan product tidak boleh hard delete

Suggested schema:

```text
taxes
- id
- company_id
- code
- name
- rate decimal(8,4)
- calculation_type
- is_inclusive
- is_active
- created_at
- updated_at
- deleted_at nullable
```

Allowed calculation type:

```text
percentage
fixed
```

Constraints:

```text
UNIQUE(company_id, code)
```

### 2.5 Products

Fitur:

- Create product
- View product list
- View detail
- Update
- Deactivate
- Search by name, code, SKU, atau barcode
- Filter by category, brand, status, dan product type
- Pagination

Product types:

```text
simple
variant
service
```

Business rules:

- Product wajib memiliki `company_id`
- Product code unik per company
- SKU unik per company jika diisi
- Category, brand, unit, dan tax harus berasal dari company yang sama
- Service product tidak memiliki stok
- Product tidak boleh hard delete jika sudah pernah digunakan transaksi
- Monetary values menggunakan decimal
- Product belum mengubah stok pada Phase 2A

Suggested schema:

```text
products
- id
- company_id
- category_id nullable
- brand_id nullable
- unit_id
- tax_id nullable
- code
- sku nullable
- name
- description nullable
- product_type
- track_inventory
- allow_negative_stock
- has_variants
- cost_price decimal(20,4) default 0
- selling_price decimal(20,4) default 0
- minimum_selling_price decimal(20,4) nullable
- is_active
- created_at
- updated_at
- deleted_at nullable
```

Constraints:

```text
UNIQUE(company_id, code)
UNIQUE(company_id, sku)
```

Important:

- `cost_price` pada Phase 2A hanya initial reference
- Nilai cost aktual dikelola oleh inventory valuation di Phase 2B
- Jangan menyimpan field stok langsung pada tabel `products`

### 2.6 Product Variants

Fitur:

- Add variant
- Update variant
- Deactivate variant
- View variant list
- Search SKU atau barcode
- Define variant attributes bila disetujui dalam scope

Business rules:

- Variant wajib terhubung ke product dari company yang sama
- SKU variant unik per company
- Product bertipe `variant` minimal memiliki satu variant aktif
- Product simple tidak boleh memiliki variant aktif
- Variant belum memiliki saldo stok di fase ini

Suggested schema:

```text
product_variants
- id
- company_id
- product_id
- sku
- name
- cost_price decimal(20,4) default 0
- selling_price decimal(20,4) default 0
- is_active
- created_at
- updated_at
- deleted_at nullable
```

Constraints:

```text
UNIQUE(company_id, sku)
FOREIGN KEY product_id → products.id
```

Optional attribute structure:

```text
attributes
- id
- company_id
- name

attribute_values
- id
- company_id
- attribute_id
- value

product_variant_values
- product_variant_id
- attribute_value_id
```

Jangan implementasikan attribute tables bila belum masuk scope yang disetujui.

### 2.7 Barcodes

Fitur:

- Add barcode
- Remove barcode
- Multiple barcodes per product atau variant
- Search product by barcode
- Mark primary barcode

Business rules:

- Barcode unik dalam satu company
- Barcode terhubung ke product atau variant
- Barcode tidak boleh terhubung ke keduanya sekaligus
- Satu product atau variant boleh memiliki beberapa barcode
- Hanya satu primary barcode per item

Suggested schema:

```text
product_barcodes
- id
- company_id
- product_id nullable
- product_variant_id nullable
- barcode
- is_primary
- created_at
- updated_at
```

Constraints:

```text
UNIQUE(company_id, barcode)

CHECK:
- product_id is not null XOR product_variant_id is not null
```

### 2.8 Price Lists

Fitur:

- Create price list
- Update price list
- Deactivate price list
- Assign prices to products atau variants
- Default price list
- Wholesale dan retail price list
- Effective date support
- Search
- Pagination

Business rules:

- Price list wajib memiliki `company_id`
- `code` unik per company
- Hanya satu default price list aktif per company
- Harga tidak boleh negatif
- Harga disimpan sebagai decimal
- Product dan variant harus berasal dari company yang sama
- Price list tidak mengubah stok

Suggested schema:

```text
price_lists
- id
- company_id
- code
- name
- description nullable
- is_default
- is_active
- valid_from nullable
- valid_until nullable
- created_at
- updated_at
- deleted_at nullable
```

```text
price_list_items
- id
- company_id
- price_list_id
- product_id nullable
- product_variant_id nullable
- price decimal(20,4)
- minimum_quantity decimal(20,4) default 1
- created_at
- updated_at
```

Constraints:

```text
UNIQUE(price_list_id, product_id, product_variant_id, minimum_quantity)
```

---

## 3. Architecture Rules

Wajib gunakan:

```text
Controller
→ Form Request
→ Policy
→ Service
→ Model
→ API Resource
```

Rules:

- Controller tidak boleh berisi business logic
- Validation hanya melalui Form Request
- Authorization melalui Policy
- Response melalui API Resource
- List endpoint wajib pagination
- Semua query wajib tenant-scoped
- Tenant tidak boleh mengirim atau mengubah `company_id`
- Cross-company relationship wajib ditolak
- Monetary values menggunakan decimal
- Gunakan `DB::transaction()` untuk proses multi-step
- Jangan menggunakan Repository Pattern kecuali ada kebutuhan yang jelas
- Jangan implementasikan fitur Phase 2B

---

## 4. API Endpoints

```text
GET    /api/categories
POST   /api/categories
GET    /api/categories/{category}
PUT    /api/categories/{category}
DELETE /api/categories/{category}

GET    /api/brands
POST   /api/brands
GET    /api/brands/{brand}
PUT    /api/brands/{brand}
DELETE /api/brands/{brand}

GET    /api/units
POST   /api/units
GET    /api/units/{unit}
PUT    /api/units/{unit}
DELETE /api/units/{unit}

GET    /api/taxes
POST   /api/taxes
GET    /api/taxes/{tax}
PUT    /api/taxes/{tax}
DELETE /api/taxes/{tax}

GET    /api/products
POST   /api/products
GET    /api/products/{product}
PUT    /api/products/{product}
DELETE /api/products/{product}

GET    /api/products/{product}/variants
POST   /api/products/{product}/variants
PUT    /api/product-variants/{variant}
DELETE /api/product-variants/{variant}

POST   /api/products/{product}/barcodes
DELETE /api/product-barcodes/{barcode}

GET    /api/price-lists
POST   /api/price-lists
GET    /api/price-lists/{priceList}
PUT    /api/price-lists/{priceList}
DELETE /api/price-lists/{priceList}

POST   /api/price-lists/{priceList}/items
PUT    /api/price-list-items/{item}
DELETE /api/price-list-items/{item}
```

---

## 5. Frontend Pages

```text
/categories
/brands
/units
/taxes
/products
/products/create
/products/[id]
/products/[id]/edit
/price-lists
/price-lists/[id]
```

Setiap halaman list wajib memiliki:

- Search
- Pagination
- Filter status
- Loading state
- Empty state
- Error state
- Permission-based action buttons
- Create
- Edit
- Deactivate confirmation

---

## 6. Required Tests

Setiap modul wajib memiliki:

- Happy path
- Validation failure
- Authorization failure
- Tenant isolation
- Cross-company relationship rejection
- Unique constraint verification
- Soft-delete atau deactivate behavior
- Pagination verification
- Search verification
- Audit log verification

Minimal test khusus Product:

- Product dapat dibuat dengan relasi company yang sama
- Product menolak category company lain
- Product menolak brand company lain
- Product menolak unit company lain
- Product menolak tax company lain
- Tenant tidak dapat mengubah `company_id`
- Product code unik per company
- SKU unik per company
- Product service otomatis tidak track inventory
- Product variant rules tervalidasi
- Barcode unik per company
- Price list item menolak product atau variant company lain

---

## 7. Acceptance Criteria

- [ ] Category CRUD selesai dan teruji
- [ ] Brand CRUD selesai dan teruji
- [ ] Unit CRUD selesai dan teruji
- [ ] Tax CRUD selesai dan teruji
- [ ] Product CRUD selesai dan teruji
- [ ] Variant management selesai dan teruji
- [ ] Barcode management selesai dan teruji
- [ ] Price list selesai dan teruji
- [ ] Semua endpoint menggunakan Form Request
- [ ] Semua endpoint menggunakan Policy
- [ ] Semua output menggunakan API Resource
- [ ] Semua index endpoint menggunakan pagination
- [ ] Semua relasi lintas-company ditolak
- [ ] Semua automated tests lulus di PostgreSQL
- [ ] Frontend lint lulus
- [ ] Frontend type-check lulus
- [ ] Frontend build lulus
- [ ] Tidak ada transaksi stok yang dibuat
- [ ] Tidak ada fitur Phase 2B yang dikerjakan

---

## 8. Definition of Done

Phase 2A hanya selesai jika:

- Seluruh migration berhasil
- Seeder berhasil
- Backend tests lulus
- Frontend lint lulus
- Frontend type-check lulus
- Frontend build lulus
- Tenant isolation tervalidasi
- Cross-company relations tervalidasi
- API contract terdokumentasi
- Dokumentasi dan checklist diperbarui
- Tidak ada fitur inventory transaction
- Final status menggunakan salah satu:
  - `COMPLETED AND VERIFIED`
  - `COMPLETED WITH BLOCKERS`
  - `FAILED VERIFICATION`

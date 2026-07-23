# 27. AUDIT LOG

Catat aktivitas:

- Login
- Logout
- Membuat data
- Mengubah data
- Menghapus data
- Membatalkan transaksi
- Void transaksi
- Retur
- Penyesuaian stok
- Perubahan harga
- Perubahan role
- Perubahan pengaturan
- Posting jurnal
- Tutup periode

Data audit:

- User
- Company
- IP address
- User agent
- Module
- Action
- Record ID
- Data sebelum
- Data sesudah
- Waktu aktivitas

---

# 31. TESTING

Buat:

- Unit test
- Feature test
- Integration test
- API test
- Authorization test
- Tenant isolation test
- Inventory test
- Accounting journal test
- POS transaction test
- Purchase test
- Return test
- Concurrent transaction test

Skenario penting:

1. Penjualan mengurangi stok.
2. Penjualan membuat jurnal.
3. Retur mengembalikan stok.
4. Retur membalik jurnal.
5. Pembelian menambah stok.
6. Pembelian memperbarui moving average cost.
7. Pembayaran utang mengurangi saldo bank.
8. Pembayaran piutang menambah saldo kas.
9. Pengguna tidak dapat melihat perusahaan lain.
10. Stok tidak boleh berkurang dua kali.
11. Transaksi gagal harus rollback.
12. Jurnal debit harus sama dengan kredit.

---

# 32. TAHAP PENGEMBANGAN

Bangun sistem secara bertahap.

## Phase 1 — Foundation

- Setup Laravel
- Setup Next.js
- PostgreSQL
- Redis
- Docker
- Authentication
- Company
- User
- Role
- Permission
- Outlet
- Warehouse
- Basic settings
- Audit log

## Phase 2 — Product and Inventory

- Produk
- Kategori
- Satuan
- Barcode
- Harga
- Stok awal
- Stock movement
- Stock balance
- Stok adjustment
- Stok opname

## Phase 3 — POS and Sales

- Halaman kasir
- Checkout
- Pembayaran
- Struk
- Shift kasir
- Penjualan
- Retur penjualan
- Laporan penjualan

## Phase 4 — Purchase

- Supplier
- Purchase order
- Penerimaan barang
- Invoice pembelian
- Pembayaran
- Utang
- Retur pembelian

## Phase 5 — Finance

- Kas dan bank
- Biaya
- Pendapatan lain
- Piutang
- Utang
- Transfer rekening

## Phase 6 — Accounting

- Chart of accounts
- Jurnal otomatis
- Jurnal manual
- Buku besar
- Neraca saldo
- Laba rugi
- Neraca
- Arus kas

## Phase 7 — Reporting and Optimization

- Dashboard
- Export Excel
- Export PDF
- Performance optimization
- Security review
- Backup
- Monitoring
- Deployment

## Phase 8 — SaaS Preparation

- Tenant registration
- Subscription package
- Trial
- Feature limit
- User limit
- Outlet limit
- Billing integration
- Super admin dashboard

---

# 33. PRIORITAS MVP

Untuk versi pertama, fokuskan MVP pada:

1. Login
2. Company
3. User dan role
4. Outlet
5. Gudang
6. Produk
7. Kategori produk
8. Satuan produk
9. Harga produk
10. Stok awal
11. Kasir
12. Pembayaran
13. Struk
14. Penjualan
15. Pergerakan stok
16. Shift kasir
17. Supplier
18. Pembelian
19. Stok masuk
20. Laporan penjualan
21. Laporan stok
22. Kas dan bank sederhana
23. Jurnal otomatis dasar
24. Laba rugi sederhana

Jangan langsung membangun seluruh fitur lanjutan jika MVP belum stabil.

---

# 34. HASIL YANG HARUS DIBERIKAN

Sebelum menulis kode, berikan:

1. Ringkasan kebutuhan.
2. Asumsi bisnis.
3. Arsitektur sistem.
4. Diagram modul.
5. Diagram alur transaksi.
6. Struktur folder frontend.
7. Struktur folder backend.
8. Entity Relationship Diagram.
9. Daftar tabel database.
10. Penjelasan relasi tabel.
11. Daftar endpoint API.
12. Daftar halaman frontend.
13. Role dan permission.
14. Roadmap pengembangan.
15. Risiko teknis.
16. Strategi testing.
17. Strategi deployment.
18. Strategi backup.
19. Strategi keamanan.
20. Prioritas pengerjaan.

Setelah itu, implementasikan sistem secara bertahap.

Jangan memberikan seluruh kode dalam satu respons besar.

Kerjakan modul demi modul dengan urutan:

```text
Foundation
→ Product
→ Inventory
→ POS
→ Sales
→ Purchase
→ Finance
→ Accounting
→ Reporting
→ SaaS
```

Untuk setiap modul, berikan:

1. Tujuan modul.
2. Alur bisnis.
3. Database migration.
4. Model dan relasi.
5. Service layer.
6. Request validation.
7. Controller.
8. API route.
9. Authorization policy.
10. Frontend page.
11. Form.
12. Table.
13. API integration.
14. Error handling.
15. Test.
16. Cara menjalankan.
17. Checklist validasi.

---

# 35. ATURAN PENGERJAAN

- Jangan menggunakan data dummy sebagai pengganti implementasi inti.
- Jangan menaruh logika bisnis kompleks di controller.
- Gunakan service class.
- Gunakan repository hanya jika memang dibutuhkan.
- Gunakan database transaction.
- Gunakan decimal untuk nilai uang.
- Jangan menggunakan float untuk uang.
- Gunakan timezone perusahaan.
- Simpan waktu database dalam UTC jika arsitektur memerlukannya.
- Tampilkan waktu sesuai timezone pengguna.
- Gunakan UUID atau ULID jika sesuai.
- Nomor invoice harus menggunakan sequence terkontrol.
- Jangan mengubah transaksi yang sudah diposting.
- Gunakan reversal untuk pembatalan transaksi akuntansi.
- Pastikan stok dan jurnal selalu konsisten.
- Pastikan semua endpoint memiliki authorization.
- Pastikan semua data memiliki company scope.
- Tambahkan komentar pada logika yang kompleks.
- Gunakan naming convention yang konsisten.
- Buat dokumentasi instalasi.
- Buat file `.env.example`.
- Buat seed default role, permission, akun, dan pengaturan.
- Buat akun demo untuk development.
- Jangan menyimpan secret di source code.
- Gunakan environment variable.

---

# 36. KRITERIA KEBERHASILAN

Sistem dianggap berhasil apabila:

- Pengguna dapat login.
- Pengguna dapat membuat produk.
- Pengguna dapat memasukkan stok awal.
- Kasir dapat melakukan transaksi.
- Stok otomatis berkurang.
- Pembayaran tercatat.
- Struk dapat dicetak.
- Penjualan dapat dilihat kembali.
- Retur dapat dilakukan.
- Stok kembali setelah retur.
- Pembelian dapat dicatat.
- Stok bertambah setelah penerimaan barang.
- HPP moving average diperbarui.
- Jurnal debit dan kredit seimbang.
- Laporan penjualan dapat ditampilkan.
- Laporan stok dapat ditampilkan.
- Laba rugi dapat dihitung.
- Data antarperusahaan tidak tercampur.
- Sistem dapat dijalankan dengan Docker.
- Sistem dapat di-deploy ke VPS.
- Backup dapat dilakukan.
- Sistem responsif di desktop dan tablet.

---

# 37. INSTRUKSI PERTAMA

Mulailah dengan membuat:

1. Analisis kebutuhan sistem.
2. Daftar asumsi bisnis.
3. Arsitektur sistem.
4. Struktur modul.
5. Entity Relationship Diagram.
6. Struktur database awal.
7. Struktur folder Laravel.
8. Struktur folder Next.js.
9. Daftar halaman aplikasi.
10. Daftar endpoint API.
11. Roadmap MVP.
12. Rencana pengerjaan Phase 1.

Setelah seluruh rancangan disampaikan, lanjutkan dengan implementasi **Phase 1: Foundation**.

Jangan melewati tahap perancangan database dan arsitektur.

Pastikan fondasi sistem sudah mendukung pengembangan menjadi SaaS tanpa perlu membangun ulang seluruh aplikasi.

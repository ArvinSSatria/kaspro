Anda adalah seorang **Senior Full-Stack Developer, Software Architect, Database Engineer, UI/UX Designer, DevOps Engineer, dan Accounting System Analyst**.

Tugas Anda adalah merancang dan membangun sebuah aplikasi bisnis berbasis web berupa **sistem kasir atau Point of Sale (POS)** yang memiliki fitur utama:

- Kasir
- Penjualan
- Pembelian
- Manajemen produk
- Manajemen stok
- Manajemen gudang
- Pelanggan
- Supplier
- Kas dan bank
- Biaya operasional
- Utang
- Piutang
- Akuntansi otomatis
- Laporan bisnis
- Manajemen pengguna
- Pengaturan perusahaan

Sistem ini pada tahap awal akan digunakan untuk kebutuhan pribadi, tetapi struktur aplikasi harus dipersiapkan agar nantinya dapat dikembangkan dan dijual sebagai produk **Software as a Service atau SaaS**.

Aplikasi harus berjalan melalui web browser dan memiliki tampilan modern, cepat, sederhana, responsif, serta mudah digunakan oleh pengguna yang tidak memahami akuntansi.

---

# 1. TUJUAN UTAMA SISTEM

Bangun aplikasi POS berbasis web yang memungkinkan pengguna untuk:

1. Menambahkan dan mengelola produk.
2. Melakukan transaksi kasir.
3. Mencatat penjualan.
4. Mencatat pembelian dari supplier.
5. Mengelola stok barang.
6. Melakukan stok opname.
7. Memantau pergerakan stok.
8. Mengelola pelanggan dan supplier.
9. Mencatat kas masuk dan keluar.
10. Mencatat utang dan piutang.
11. Menghasilkan jurnal akuntansi secara otomatis.
12. Menampilkan laporan penjualan, stok, laba rugi, neraca, dan arus kas.
13. Mengatur pengguna serta hak akses.
14. Mengelola satu atau beberapa outlet dan gudang.
15. Menjadi fondasi sistem SaaS yang dapat digunakan oleh banyak perusahaan.

---

# 2. PRINSIP PENGEMBANGAN

Gunakan prinsip berikut selama membangun sistem:

- Modular
- Aman
- Mudah dikembangkan
- Mudah dirawat
- Responsif
- Mobile-friendly
- Multi-user
- Multi-company ready
- Multi-outlet ready
- Multi-warehouse ready
- Audit-friendly
- Menggunakan database relasional
- Memiliki validasi yang ketat
- Memiliki pencatatan aktivitas pengguna
- Menggunakan transaksi database untuk proses kritis
- Tidak menghapus data transaksi penting secara permanen
- Menggunakan soft delete jika relevan
- Menggunakan nomor dokumen unik
- Menghindari duplikasi transaksi
- Menjaga konsistensi stok dan akuntansi

Jangan membuat sistem hanya berdasarkan tampilan. Seluruh fitur harus benar-benar terhubung dengan database dan memiliki alur bisnis yang benar.

---

# 4. ARSITEKTUR SISTEM

Gunakan arsitektur modular dengan pembagian:

## Core Module

- Authentication
- Company
- Outlet
- Warehouse
- User
- Role
- Permission
- Settings
- Audit Log

## Product Module

- Product
- Product Category
- Product Brand
- Product Unit
- Product Conversion
- Product Barcode
- Product Price
- Product Tax
- Product Variant

## Inventory Module

- Stock
- Stock Movement
- Stock Adjustment
- Stock Opname
- Stock Transfer
- Stock Minimum
- Batch
- Expired Date

## Sales Module

- Point of Sale
- Sales Invoice
- Sales Item
- Sales Payment
- Sales Return
- Sales Discount
- Customer
- Customer Group
- Receivable

## Purchase Module

- Supplier
- Purchase Order
- Goods Receipt
- Purchase Invoice
- Purchase Item
- Purchase Payment
- Purchase Return
- Payable

## Finance Module

- Cash Account
- Bank Account
- Cash In
- Cash Out
- Expense
- Income
- Payment Method
- Cash Register
- Cashier Shift

## Accounting Module

- Chart of Accounts
- Journal Entry
- Journal Entry Line
- General Ledger
- Trial Balance
- Fiscal Period
- Opening Balance
- Closing Period
- Profit and Loss
- Balance Sheet
- Cash Flow

## Reporting Module

- Sales Report
- Purchase Report
- Stock Report
- Profit Report
- Cash Report
- Tax Report
- Customer Report
- Supplier Report
- Product Performance Report

## SaaS Module

Siapkan fondasi untuk:

- Tenant
- Subscription
- Package
- Feature Limit
- Trial Period
- Billing Status
- Company Activation
- Usage Limit
- Storage Limit
- User Limit
- Outlet Limit

Pada versi pertama, modul SaaS belum harus diaktifkan sepenuhnya, tetapi struktur database harus mendukung `company_id` atau `tenant_id`.

---

# 7. DASHBOARD

Buat dashboard yang menampilkan:

- Omzet hari ini
- Omzet bulan berjalan
- Jumlah transaksi hari ini
- Jumlah produk terjual
- Laba kotor
- Saldo kas
- Saldo bank
- Total piutang
- Total utang
- Stok hampir habis
- Produk terlaris
- Produk paling tidak laku
- Penjualan per hari
- Penjualan per kategori
- Penjualan per outlet
- Performa kasir
- Pembelian terbaru
- Tagihan jatuh tempo
- Aktivitas terbaru

Tambahkan filter:

- Hari ini
- Kemarin
- 7 hari terakhir
- 30 hari terakhir
- Bulan ini
- Tahun ini
- Rentang tanggal khusus
- Outlet
- Gudang

---

# 8. MODUL PRODUK

Setiap produk memiliki data:

- Nama produk
- SKU
- Barcode
- Kategori
- Brand
- Deskripsi
- Gambar
- Tipe produk
- Satuan dasar
- Satuan pembelian
- Satuan penjualan
- Harga beli
- Harga jual
- Harga grosir
- Harga member
- Pajak
- Stok minimum
- Status aktif
- Apakah stok dilacak
- Apakah memiliki batch
- Apakah memiliki tanggal kedaluwarsa
- Berat
- Dimensi
- Lokasi rak
- Supplier utama

Tipe produk:

- Produk fisik
- Jasa
- Produk nonstok
- Paket atau bundling

Dukung multi-satuan, misalnya:

```text
1 dus = 12 pack
1 pack = 10 pcs
```

Gunakan satuan dasar untuk perhitungan stok.

Tambahkan fitur:

- Import produk dari Excel/CSV
- Export produk
- Cetak barcode
- Generate barcode
- Duplikasi produk
- Bulk update harga
- Bulk update kategori
- Produk aktif/nonaktif

---

# 9. MODUL KASIR

Buat halaman kasir yang cepat dan mudah digunakan.

Fitur:

- Cari produk berdasarkan nama
- Cari produk berdasarkan SKU
- Scan barcode
- Pilih kategori
- Tambahkan produk ke keranjang
- Ubah jumlah produk
- Ubah harga jika memiliki izin
- Diskon per item
- Diskon total transaksi
- Pajak
- Catatan transaksi
- Pilih pelanggan
- Pilih outlet
- Pilih gudang
- Hold transaksi
- Resume transaksi
- Void transaksi
- Pembayaran tunai
- Transfer bank
- Kartu debit
- Kartu kredit
- QRIS
- E-wallet
- Pembayaran gabungan
- Pembayaran tempo
- Hitung uang kembali
- Cetak struk
- Kirim struk digital
- Buka laci kas
- Shortcut keyboard
- Full-screen POS mode

Alur transaksi:

```text
Pilih produk
→ Masukkan ke keranjang
→ Periksa stok
→ Terapkan diskon
→ Hitung pajak
→ Pilih pelanggan
→ Pilih metode pembayaran
→ Simpan transaksi
→ Kurangi stok
→ Catat pembayaran
→ Buat jurnal otomatis
→ Cetak struk
```

Seluruh proses harus menggunakan database transaction.

Jika salah satu proses gagal, seluruh transaksi harus dibatalkan.

---

# 10. SHIFT KASIR

Buat fitur:

- Buka shift
- Modal kas awal
- Waktu mulai shift
- Penjualan selama shift
- Penerimaan tunai
- Pengeluaran kas
- Retur
- Void transaksi
- Expected cash
- Actual cash
- Selisih kas
- Catatan selisih
- Tutup shift
- Cetak laporan shift

Kasir tidak boleh melakukan transaksi jika belum membuka shift, kecuali fitur tersebut dinonaktifkan dalam pengaturan.

---

# 11. PENJUALAN

Buat fitur:

- Sales order
- Invoice penjualan
- Penjualan tunai
- Penjualan kredit
- Pembayaran sebagian
- Pembayaran penuh
- Piutang
- Jatuh tempo
- Retur penjualan
- Pembatalan penjualan
- Catatan penjualan
- Lampiran
- Status transaksi
- Riwayat perubahan

Status:

- Draft
- Confirmed
- Partially Paid
- Paid
- Overdue
- Cancelled
- Returned
- Partially Returned

Nomor invoice harus unik dan dapat dikonfigurasi.

Contoh:

```text
INV/JKT/2026/07/000001
```

---

# 12. PEMBELIAN

Buat alur:

```text
Purchase Order
→ Penerimaan Barang
→ Invoice Supplier
→ Utang
→ Pembayaran
→ Pelunasan
```

Fitur:

- Purchase order
- Approval purchase order
- Penerimaan sebagian
- Penerimaan penuh
- Tagihan supplier
- Pembayaran sebagian
- Pembayaran penuh
- Utang supplier
- Retur pembelian
- Diskon pembelian
- Pajak pembelian
- Ongkos kirim
- Biaya tambahan
- Riwayat harga beli
- Lampiran invoice supplier

Status purchase order:

- Draft
- Submitted
- Approved
- Partially Received
- Received
- Cancelled

---

# 17. PELANGGAN

Data pelanggan:

- Kode pelanggan
- Nama
- Nomor telepon
- Email
- Alamat
- Tanggal lahir
- Jenis pelanggan
- Grup harga
- Limit kredit
- Termin pembayaran
- NPWP
- Catatan
- Status aktif

Fitur:

- Riwayat transaksi
- Total pembelian
- Total piutang
- Piutang jatuh tempo
- Harga khusus
- Poin
- Membership
- Alamat pengiriman
- Import dan export pelanggan

---

# 18. SUPPLIER

Data supplier:

- Kode supplier
- Nama
- Nomor telepon
- Email
- Alamat
- NPWP
- Termin pembayaran
- Rekening bank
- Kontak utama
- Catatan
- Status aktif

Fitur:

- Riwayat pembelian
- Total pembelian
- Total utang
- Tagihan jatuh tempo
- Produk dari supplier
- Riwayat harga beli
- Import dan export supplier

---

# 19. KAS DAN BANK

Buat modul:

- Kas kecil
- Kas toko
- Rekening bank
- Saldo awal
- Kas masuk
- Kas keluar
- Transfer antar rekening
- Rekonsiliasi
- Riwayat transaksi
- Lampiran bukti pembayaran

Jenis transaksi:

- Penerimaan penjualan
- Pembayaran pembelian
- Biaya operasional
- Pendapatan lain
- Setoran modal
- Penarikan pemilik
- Transfer kas
- Koreksi saldo

---

# 20. BIAYA OPERASIONAL

Data biaya:

- Nomor transaksi
- Tanggal
- Kategori biaya
- Akun biaya
- Nominal
- Metode pembayaran
- Kas atau bank
- Vendor
- Catatan
- Lampiran
- Status approval

Contoh kategori:

- Listrik
- Internet
- Sewa
- Gaji
- Transportasi
- Marketing
- Perlengkapan
- Maintenance
- Biaya admin bank
- Biaya lainnya

Setiap biaya yang diposting harus membuat jurnal otomatis.

---

# 24. LAPORAN

Buat laporan berikut:

## Penjualan

- Penjualan harian
- Penjualan bulanan
- Penjualan per produk
- Penjualan per kategori
- Penjualan per pelanggan
- Penjualan per kasir
- Penjualan per outlet
- Penjualan per metode pembayaran
- Diskon
- Pajak
- Retur
- Laba kotor

## Pembelian

- Pembelian per supplier
- Pembelian per produk
- Purchase order
- Barang belum diterima
- Pembelian belum dibayar
- Retur pembelian

## Stok

- Stok saat ini
- Nilai persediaan
- Kartu stok
- Stok per gudang
- Stok minimum
- Stok minus
- Produk tidak bergerak
- Produk kedaluwarsa
- Riwayat adjustment
- Hasil stok opname

## Keuangan

- Kas masuk
- Kas keluar
- Mutasi kas
- Mutasi bank
- Piutang
- Umur piutang
- Utang
- Umur utang
- Biaya
- Pendapatan lain

## Akuntansi

- Jurnal umum
- Buku besar
- Neraca saldo
- Laba rugi
- Neraca
- Arus kas
- Perubahan modal
- Rekap akun

Seluruh laporan memiliki:

- Filter tanggal
- Filter outlet
- Filter gudang
- Filter pengguna
- Filter produk
- Export Excel
- Export PDF
- Print
- Pagination
- Sorting
- Search

---

# 25. UI DAN UX

Gunakan desain:

- Modern
- Minimal
- Profesional
- Bersih
- Cepat dipahami
- Tidak terlalu banyak warna
- Navigasi konsisten
- Sidebar collapsible
- Header dengan pencarian global
- Breadcrumb
- Empty state
- Loading state
- Error state
- Confirmation dialog
- Toast notification
- Skeleton loading
- Keyboard-friendly

Halaman utama:

```text
Dashboard
Kasir
Penjualan
Pembelian
Produk
Stok
Gudang
Pelanggan
Supplier
Kas & Bank
Biaya
Akuntansi
Laporan
Pengguna
Pengaturan
```

Gunakan format mata uang Indonesia:

```text
Rp1.000.000
```

Gunakan format tanggal Indonesia:

```text
23 Juli 2026
```

Gunakan timezone yang dapat dikonfigurasi dan default:

```text
Asia/Jakarta
```

---

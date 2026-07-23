# 13. STOK DAN INVENTORY

Jangan hanya menyimpan jumlah stok terakhir.

Gunakan tabel `stock_movements` sebagai sumber pencatatan seluruh perubahan stok.

Jenis pergerakan stok:

```text
OPENING_BALANCE
PURCHASE_RECEIPT
PURCHASE_RETURN
SALE
SALES_RETURN
TRANSFER_IN
TRANSFER_OUT
ADJUSTMENT_IN
ADJUSTMENT_OUT
STOCK_OPNAME
PRODUCTION_IN
PRODUCTION_OUT
VOID
```

Data stock movement minimal:

- Company
- Outlet
- Warehouse
- Product
- Quantity in
- Quantity out
- Unit
- Base quantity
- Cost
- Reference type
- Reference ID
- Transaction date
- Notes
- Created by

Stok saat ini dapat dihitung dari:

```text
total stock in - total stock out
```

Untuk performa, boleh menggunakan tabel stock balance yang selalu diperbarui bersama stock movement.

Gunakan row locking atau mekanisme aman untuk mencegah stok minus akibat transaksi bersamaan.

Buat pengaturan:

- Izinkan stok minus
- Tolak stok minus
- Berikan peringatan stok minus

---

# 14. STOK OPNAME

Fitur:

- Buat sesi stok opname
- Pilih gudang
- Pilih kategori produk
- Ambil stok sistem
- Masukkan stok fisik
- Hitung selisih
- Tambahkan catatan
- Approval
- Posting adjustment
- Cetak hasil stok opname
- Import hasil hitung dari Excel

Status:

- Draft
- Counting
- Submitted
- Approved
- Posted
- Cancelled

---

# 15. TRANSFER STOK

Fitur:

- Gudang asal
- Gudang tujuan
- Tanggal transfer
- Produk
- Jumlah
- Catatan
- Pengiriman
- Penerimaan
- Selisih penerimaan
- Approval
- Riwayat transfer

Status:

- Draft
- Submitted
- Approved
- In Transit
- Received
- Cancelled

Saat barang dikirim:

```text
Stok gudang asal berkurang
```

Saat barang diterima:

```text
Stok gudang tujuan bertambah
```

---

# 16. HPP DAN PENILAIAN STOK

Gunakan metode **moving average** untuk versi pertama.

Rumus:

```text
Nilai stok lama + nilai pembelian baru
dibagi
jumlah stok lama + jumlah pembelian baru
```

Contoh:

```text
Stok lama:
10 unit × Rp10.000 = Rp100.000

Pembelian baru:
10 unit × Rp12.000 = Rp120.000

Total nilai:
Rp220.000

Total stok:
20 unit

HPP rata-rata:
Rp11.000 per unit
```

Saat penjualan, simpan HPP transaksi pada masing-masing item penjualan agar laporan laba historis tidak berubah ketika harga beli berikutnya berubah.

Field penting pada sale item:

```text
quantity
unit_price
discount
tax
subtotal
cost_per_unit
total_cost
gross_profit
```

---

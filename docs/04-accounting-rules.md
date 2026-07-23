# 21. AKUNTANSI

Gunakan sistem double-entry accounting.

Setiap jurnal harus memiliki total debit sama dengan total kredit.

Struktur jurnal:

## Journal Entry

- Nomor jurnal
- Tanggal
- Company
- Outlet
- Sumber transaksi
- Reference ID
- Deskripsi
- Status
- Posted by
- Posted at

## Journal Entry Line

- Account
- Debit
- Credit
- Description
- Customer
- Supplier
- Outlet
- Cost center

Status jurnal:

- Draft
- Posted
- Reversed

Jurnal yang sudah diposting tidak boleh diedit langsung.

Jika terdapat koreksi, gunakan jurnal reversal.

---

# 22. CHART OF ACCOUNTS

Buat chart of accounts standar:

## Aset

- Kas
- Bank
- Piutang Usaha
- Persediaan
- Uang Muka
- Aset Tetap
- Akumulasi Penyusutan

## Liabilitas

- Utang Usaha
- Utang Pajak
- Utang Gaji
- Pendapatan Diterima Dimuka

## Ekuitas

- Modal
- Prive
- Laba Ditahan
- Laba Tahun Berjalan

## Pendapatan

- Penjualan
- Pendapatan Jasa
- Pendapatan Lain-lain
- Retur Penjualan
- Diskon Penjualan

## Harga Pokok Penjualan

- Harga Pokok Penjualan
- Selisih Stok
- Biaya Angkut Pembelian

## Beban

- Beban Gaji
- Beban Sewa
- Beban Listrik
- Beban Internet
- Beban Marketing
- Beban Transportasi
- Beban Administrasi
- Beban Penyusutan
- Beban Lain-lain

Akun default harus dapat dikonfigurasi per perusahaan.

---

# 23. JURNAL OTOMATIS

Saat penjualan tunai:

```text
Debit Kas atau Bank
Kredit Penjualan
```

Untuk HPP:

```text
Debit Harga Pokok Penjualan
Kredit Persediaan
```

Saat penjualan kredit:

```text
Debit Piutang Usaha
Kredit Penjualan
```

Saat pembelian barang tunai:

```text
Debit Persediaan
Kredit Kas atau Bank
```

Saat pembelian kredit:

```text
Debit Persediaan
Kredit Utang Usaha
```

Saat pembayaran utang:

```text
Debit Utang Usaha
Kredit Kas atau Bank
```

Saat menerima pembayaran piutang:

```text
Debit Kas atau Bank
Kredit Piutang Usaha
```

Saat mencatat biaya:

```text
Debit Beban
Kredit Kas atau Bank
```

Saat retur penjualan:

```text
Debit Retur Penjualan
Kredit Kas, Bank, atau Piutang
```

Pengembalian persediaan:

```text
Debit Persediaan
Kredit Harga Pokok Penjualan
```

Seluruh mapping akun harus dapat dikonfigurasi.

---

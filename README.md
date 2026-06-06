# Cacam Furniture — Input Penjualan

Aplikasi web untuk mencatat penjualan perusahaan mebel **Cacam Furniture**. Dibangun dengan Laravel 8.

## Fitur

1. **Dashboard** — Total penjualan bulan ini, total invoice, grafik harian & bulanan
2. **Input Penjualan** — Form input + riwayat transaksi, nomor invoice otomatis, cetak PDF, upload bukti transfer (opsional)
3. **Administrasi Keuangan** — Rekap cash/transfer, kelola bukti transfer
4. **Membuat Nota** — Nota penjualan sederhana + cetak PDF
5. **Laporan** — Laporan periode + export PDF

## Instalasi

```bash
composer install --ignore-platform-reqs
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka http://localhost:8000 — tanpa login.

## Menu

| Halaman | URL |
|---------|-----|
| Dashboard | `/dashboard` |
| Input Penjualan | `/penjualan` |
| Administrasi Keuangan | `/admin-keuangan` |
| Membuat Nota | `/nota` |
| Laporan | `/laporan` |

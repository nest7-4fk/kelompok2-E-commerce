# BanuaCraft Backend

## Catatan Perubahan (28 Desember 2026)

- **Integrasi Midtrans Snap (`ce1690b`):** Menambahkan `CheckoutController`, konfigurasi `config/services.php`, penyesuaian CSRF di `VerifyCsrfToken.php`, routing di `routes/api.php` dan `routes/web.php`, serta penanganan redirect/error JSON di `resources/views/banuacraft.blade.php`.
- **Konfigurasi lokal:** Kredensial Midtrans Sandbox (`MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_IS_PRODUCTION`) dikelola via `.env` lokal (tidak di-commit) dan memerlukan `php artisan config:clear` setelah perubahan.
- **Skema database:** Pastikan kolom `order_code`, `user_id`, `gross_amount`, dan `customer_email` tersedia pada tabel `orders` di `db_ecommerce_app`.

## Dikerjakan Oleh

- **M. JULIANSYAH NUR** (NIM: 2410010502) — Integrasi Midtrans Snap, penyesuaian `CheckoutController`, routing, CSRF, dan penanganan redirect/error JSON checkout.

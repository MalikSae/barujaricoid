# Barujari.co.id

Landing page dinamis + blog untuk SEO — Barujari, air mineral alami dari Gunung Rinjani, Lombok.

## Stack
- Laravel (Blade, server-rendered untuk SEO)
- MySQL
- Filament v5 (admin panel blog)
- Alpine.js (interaksi ringan landing page)

## Struktur
- Landing page: resources/views/home.blade.php
- Blog publik: resources/views/blog/
- Admin panel: /admin (Filament — kelola artikel, kategori, tag)

## Setup lokal
1. composer install
2. Copy .env.example ke .env, sesuaikan koneksi database (barujaricoid_db)
3. php artisan migrate --seed
4. php artisan filament:install --panels (kalau belum)

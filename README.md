
# Emyu E-Commerce API



## Setup & Instalasi
1. `composer install`
2. Copy `.env.example` ke `.env` dan atur koneksi database
3. `php artisan key:generate`
4. `php artisan migrate --seed`
5. `php artisan serve`

## Autentikasi & Role
- Register: `POST /api/register`
- Login: `POST /api/login` (dapatkan Bearer Token)
- Logout: `POST /api/logout` (wajib Bearer Token)
- Endpoint admin: hanya bisa diakses user dengan role `admin`

## Endpoint Utama
Lihat detail lengkap di [docs/API.md](docs/API.md) atau file OpenAPI di [docs/openapi.json](docs/openapi.json).

Contoh endpoint:
- **Produk**: `/api/products` (GET/POST/PUT/DELETE)
- **Kategori**: `/api/categories` (GET/POST/PUT/DELETE)
- **Cart**: `/api/carts`, `/api/cart-items`
- **Order**: `/api/orders`, `/api/order-items`
- **Pembayaran**: `/api/payments`
- **Review**: `/api/reviews`
- **Alamat**: `/api/shipping-addresses`
- **User**: `/api/users` (admin only)

## Dokumentasi API
- [docs/API.md](docs/API.md) — penjelasan endpoint & role
- [docs/openapi.json](docs/openapi.json) — bisa diimpor ke Postman

---

Framework: Laravel 12.x | License: MIT

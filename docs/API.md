# Emyu E-Commerce API Documentation

## Overview
RESTful API untuk platform e-commerce Emyu. Semua endpoint menggunakan autentikasi Bearer Token (Laravel Sanctum).

## Authentication
- Register: `POST /api/register`
- Login: `POST /api/login`
- Logout: `POST /api/logout` (wajib Bearer Token)
- Semua endpoint (kecuali register/login, produk/kategori index/show) membutuhkan Bearer Token.

### Role-based Access
- `admin`: Bisa CRUD produk, kategori, user, dsb.
- `user`: Bisa akses cart, order, review, dsb.

## Endpoints

### Auth
- **POST /api/register**
  - Request: `{ "name": "string", "email": "string", "password": "string", "phone": "string" }`
  - Response: `201 Created`
- **POST /api/login**
  - Request: `{ "email": "string", "password": "string" }`
  - Response: `200 OK` + token
- **POST /api/logout**
  - Header: `Authorization: Bearer <token>`
  - Response: `200 OK`

### Products
- **GET /api/products** — List produk (public)
- **GET /api/products/{id}** — Detail produk (public)
- **POST /api/products** — Tambah produk (admin only)
- **PUT /api/products/{id}** — Update produk (admin only)
- **DELETE /api/products/{id}** — Hapus produk (admin only)

### Categories
- **GET /api/categories** — List kategori (public)
- **GET /api/categories/{id}** — Detail kategori (public)
- **POST /api/categories** — Tambah kategori (admin only)
- **PUT /api/categories/{id}** — Update kategori (admin only)
- **DELETE /api/categories/{id}** — Hapus kategori (admin only)

### Cart & Cart Items
- **GET /api/carts** — List cart user (auth)
- **POST /api/carts** — Buat cart (auth)
- **GET /api/cart-items** — List item cart (auth)
- **POST /api/cart-items** — Tambah item ke cart (auth)

### Orders & Order Items
- **GET /api/orders** — List order user (auth)
- **POST /api/orders** — Buat order (auth)
- **GET /api/order-items** — List item order (auth)
- **POST /api/order-items** — Tambah item ke order (auth)

### Payments
- **GET /api/payments** — List pembayaran (auth)
- **POST /api/payments** — Buat pembayaran (auth)

### Reviews
- **GET /api/reviews** — List review (auth)
- **POST /api/reviews** — Buat review (auth)

### Shipping Addresses
- **GET /api/shipping-addresses** — List alamat (auth)
- **POST /api/shipping-addresses** — Tambah alamat (auth)

### Users (admin only)
- **GET /api/users** — List user
- **POST /api/users** — Tambah user
- **PUT /api/users/{id}** — Update user
- **DELETE /api/users/{id}** — Hapus user


## OpenAPI/Postman Collection
- File: [`docs/openapi.json`](openapi.json)
- Import ke Postman untuk eksplorasi otomatis.

---

Untuk detail schema request/response, cek file OpenAPI di atas. Jika ingin contoh lebih detail, silakan request!
# TR Kelompok 06 - Pemrograman Web E
## 🛍️ Tomorrow Parfum — Toko Online Parfum

> **Tugas Rekayasa (TR)** | Mata Kuliah: Pemrograman Web E  
> **Kelompok 06** | Semester 3 — Teknik Informatika

---

## 👥 Anggota Kelompok

| No | Nama | NIM |
|----|------|-----|
| 1  | Imanuel Valen Linggi | _(NIM)_ |
| 2  | _(Nama Teman)_ | _(NIM)_ |

---

## 🚀 Tentang Project

**Tomorrow Parfum** adalah aplikasi web toko online penjualan parfum yang dibangun menggunakan framework **Laravel**. Aplikasi ini memiliki fitur:

- 🏠 Halaman utama dengan katalog produk
- 🔍 Pencarian produk (by nama / merk)
- 👤 Registrasi, login, logout, dan pengelolaan profil member
- 🛒 Keranjang belanja (session-based), khusus member
- 💳 Checkout, pembaruan stok, dan struk dengan rincian produk
- 🔐 Panel admin (CRUD produk)
- 📄 Halaman penawaran & informasi

Pengunjung yang belum login tetap dapat melihat katalog dan detail produk. Untuk menambahkan produk ke keranjang dan checkout, pengunjung wajib mendaftar atau login sebagai member.

---

## 🛠️ Tech Stack

| Layer       | Teknologi              |
|-------------|------------------------|
| Backend     | PHP 8.3 + Laravel 11   |
| Frontend    | Blade + Bootstrap 5.3  |
| Database    | MySQL                  |
| Auth Admin  | Session-based          |
| Assets      | Vite (Laravel Mix)     |

---

## ⚙️ Cara Instalasi & Menjalankan

### 1. Clone Repository
```bash
git clone https://github.com/Imanuel26-IT/TR_KELOMPOK-06_PW_E.git
cd TR_KELOMPOK-06_PW_E
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Konfigurasi Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_toko_parfum
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Import Database
```bash
# Import SQL ke MySQL (via phpMyAdmin atau terminal):
mysql -u root -p db_toko_parfum < database/db_toko_parfum.sql
```

Atau jalankan migration Laravel:
```bash
php artisan migrate
```

### 5. Jalankan Server
```bash
php artisan serve
```

Akses di browser: **http://localhost:8000**

---

## 📁 Struktur Project (Laravel)

```
TR_KELOMPOK_06_PW_E/
├── app/
│   └── Http/
│       ├── Controllers/
│       │   ├── ProductController.php      # Halaman publik
│       │   ├── CartController.php         # Keranjang belanja
│       │   ├── CheckoutController.php     # Checkout & struk
│       │   ├── Admin/
│       │   │   ├── AdminController.php    # Dashboard admin
│       │   │   └── ProductAdminController.php  # CRUD produk
│       │   └── Auth/
│       │       └── AdminAuthController.php     # Login admin
│       └── Middleware/
│           └── AdminAuthMiddleware.php    # Proteksi halaman admin
├── database/
│   ├── migrations/                        # Schema tabel Laravel
│   └── db_toko_parfum.sql                 # SQL legacy/referensi
├── public/
│   ├── assets/                            # CSS, JS, gambar statis
│   └── uploads/                           # Gambar produk
├── resources/
│   ├── views/
│   │   ├── admin/                         # View panel admin (Blade)
│   │   ├── pages/                         # View halaman toko & info (Blade)
│   │   ├── partials/                      # Navbar & footer (Blade)
│   │   └── index.blade.php                # Halaman utama
│   └── legacy/                            # File PHP asli (referensi)
└── routes/
    └── web.php                            # Semua route aplikasi
```

---

## 🔐 Login Admin

| Field    | Value        |
|----------|--------------|
| URL      | `/admin/login` |
| Username | `admintp`    |
| Password | `HMNS Alpha` |

> ⚠️ **Ganti password admin** sebelum deploy ke production!

---

## 📝 Catatan Pengembangan

- File PHP original tersimpan di `resources/legacy/` sebagai referensi
- Database SQL asli ada di `database/db_toko_parfum.sql`
- Gambar produk disimpan dan diakses langsung melalui `public/uploads/`

---

*© 2024 Kelompok 06 — Pemrograman Web E — Teknik Informatika*

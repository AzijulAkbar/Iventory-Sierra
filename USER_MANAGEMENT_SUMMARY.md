# Sistem User Management - Sierra Inventory

## 📋 Ringkasan Sistem

Sistem inventory Sierra sekarang dilengkapi dengan **Role-Based Access Control (RBAC)** dengan 2 role:

### 👑 Superadmin
- ✅ Menambahkan user (admin & superadmin)
- ✅ Mengakses halaman user management
- ✅ Mengelola semua data inventory (aset galon, kemasan, galon masuk/keluar, kalkulator)
- ✅ Update & delete user

### 👤 Admin
- ❌ TIDAK bisa menambahkan user
- ❌ TIDAK bisa akses halaman user management
- ✅ Mengelola semua data inventory (aset galon, kemasan, galon masuk/keluar, kalkulator)

## 🗂️ File-file yang Sudah Dibuat

### Backend (Laravel)
1. **Model**: `app/Models/User.php` - Model user dengan role
2. **Controller**: `app/Http/Controllers/Api/UserController.php` - CRUD user management
3. **Middleware**: `app/Http/Middleware/SuperAdminMiddleware.php` - Proteksi endpoint superadmin
4. **Routes**: `routes/api.php` - API routes dengan middleware
5. **Migration**: `database/migrations/2024_01_10_000001_add_role_to_users_table.php` - Tambah kolom role
6. **Seeder**: `database/seeders/SuperAdminSeeder.php` - Buat superadmin default

### Dokumentasi
1. **API_DOCUMENTATION.md** - Dokumentasi lengkap API
2. **SETUP_USER_MANAGEMENT.md** - Panduan setup
3. **USER_MANAGEMENT_API_TEST.http** - File testing API
4. **USER_MANAGEMENT_SUMMARY.md** - File ini

## 🚀 Cara Setup

### 1. Jalankan Migrasi
```bash
php artisan migrate
```

### 2. Buat Superadmin Default
```bash
php artisan db:seed --class=SuperAdminSeeder
```

### 3. Login Credentials
```
Email: admin@sierra.com
Password: password
Role: superadmin
```

## 🔌 API Endpoints

### Authentication
- `POST /api/login` - Login
- `POST /api/logout` - Logout
- `GET /api/user` - Get current user info

### User Management (Superadmin Only)
- `GET /api/users` - Get all users
- `POST /api/users` - Create user
- `PUT /api/users/{id}` - Update user
- `DELETE /api/users/{id}` - Delete user

### Inventory (Superadmin & Admin)
- Asset Galon: `GET|POST|PUT|DELETE /api/asset-galon`
- Kemasan Masuk: `GET|POST|PUT|DELETE /api/kemasan-masuk`
- Kemasan Keluar: `GET|POST|PUT|DELETE /api/kemasan-keluar`
- Galon Masuk: `GET|POST|PUT|DELETE /api/galon-masuk`
- Galon Keluar: `GET|POST|PUT|DELETE /api/galon-keluar`

## 🧪 Testing

Gunakan file `USER_MANAGEMENT_API_TEST.http` untuk testing dengan REST Client di VS Code atau Postman.

## 🔒 Security

- Password di-hash menggunakan bcrypt
- API protected dengan Laravel Sanctum
- Middleware memastikan hanya superadmin yang bisa akses user management
- Superadmin utama (admin@sierra.com) tidak bisa dihapus

## 📝 Validasi

### Create User
- `name`: required, string, max 255 karakter
- `email`: required, email, unique
- `password`: required, min 6 karakter
- `role`: required, hanya 'superadmin' atau 'admin'

### Update User
- `name`: required, string, max 255 karakter
- `email`: required, email, unique (kecuali email sendiri)
- `password`: optional, min 6 karakter (jika tidak diisi, password tidak berubah)
- `role`: required, hanya 'superadmin' atau 'admin'

## 🎯 Flow Penggunaan

1. **Superadmin login** → Dapat akses semua endpoint
2. **Superadmin buat admin** → Admin baru bisa login
3. **Admin login** → Hanya bisa akses inventory, tidak bisa user management
4. **Admin coba akses `/api/users`** → Error 403 Forbidden

## ✅ Sistem Sudah Siap Digunakan!

Semua file sudah dibuat dan sistem siap digunakan. Tinggal jalankan migrasi dan seeder, lalu test API-nya.

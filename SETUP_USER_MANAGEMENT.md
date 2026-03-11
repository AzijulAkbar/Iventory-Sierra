# Setup User Management System

## Langkah-langkah Setup

### 1. Jalankan Migrasi
```bash
php artisan migrate
```

### 2. Jalankan Seeder untuk Membuat Superadmin
```bash
php artisan db:seed --class=SuperAdminSeeder
```

### 3. Login Credentials Default
```
Email: admin@sierra.com
Password: password
Role: superadmin
```

## Testing API

### 1. Login sebagai Superadmin
```bash
POST http://127.0.0.1:8000/api/login
Content-Type: application/json

{
  "email": "admin@sierra.com",
  "password": "password"
}
```

### 2. Tambah User Baru (Superadmin Only)
```bash
POST http://127.0.0.1:8000/api/users
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Admin Baru",
  "email": "admin2@sierra.com",
  "password": "password123",
  "role": "admin"
}
```

### 3. Get All Users (Superadmin Only)
```bash
GET http://127.0.0.1:8000/api/users
Authorization: Bearer {token}
```

### 4. Update User (Superadmin Only)
```bash
PUT http://127.0.0.1:8000/api/users/2
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Admin Updated",
  "email": "admin2@sierra.com",
  "password": "newpassword",
  "role": "superadmin"
}
```

### 5. Delete User (Superadmin Only)
```bash
DELETE http://127.0.0.1:8000/api/users/2
Authorization: Bearer {token}
```

## Perbedaan Role

### Superadmin
✅ Dapat mengakses `/api/users` (GET, POST, PUT, DELETE)
✅ Dapat menambahkan user baru (admin & superadmin)
✅ Dapat mengakses semua fitur inventory

### Admin
❌ TIDAK dapat mengakses `/api/users`
❌ TIDAK dapat menambahkan user
✅ Dapat mengakses semua fitur inventory (aset galon, kemasan, galon masuk/keluar)

## Error Handling

### Jika Admin mencoba akses User Management:
```json
{
  "message": "Unauthorized. Superadmin access required."
}
```
Status Code: 403 Forbidden

# Sierra Inventory System - Backend API

Backend API untuk sistem inventory management Air Sierra menggunakan Laravel 11 dengan Laravel Sanctum untuk autentikasi.

## Base URL
```
http://127.0.0.1:8000/api
```

## Role-Based Access Control

Sistem memiliki 2 role:

### Superadmin
- Dapat menambahkan user (admin & superadmin)
- Dapat mengakses halaman user management
- Dapat mengakses semua fitur (aset galon, kemasan masuk/keluar, galon masuk/keluar, kalkulator)

### Admin
- TIDAK dapat menambahkan user
- TIDAK dapat mengakses halaman user management
- Dapat mengakses semua fitur data (aset galon, kemasan masuk/keluar, galon masuk/keluar, kalkulator)

## Authentication

### Login
**POST** `/api/login`

Request Body:
```json
{
  "email": "admin@sierra.com",
  "password": "password"
}
```

Response:
```json
{
  "access_token": "1|xxxxxxxxxxxxx",
  "token_type": "Bearer",
  "user": {
    "id": 1,
    "name": "Admin",
    "email": "admin@sierra.com",
    "role": "superadmin"
  }
}
```

### Logout
**POST** `/api/logout`

Headers:
```
Authorization: Bearer {token}
```

### Get Current User
**GET** `/api/user`

Headers:
```
Authorization: Bearer {token}
```

Response:
```json
{
  "id": 1,
  "name": "Admin",
  "email": "admin@sierra.com",
  "role": "superadmin"
}
```

## Endpoints

### User Management (Superadmin Only)

#### Get All Users
**GET** `/api/users`

Headers:
```
Authorization: Bearer {token}
```

Response:
```json
{
  "data": [
    {
      "id": 1,
      "name": "Admin",
      "email": "admin@sierra.com",
      "role": "superadmin",
      "created_at": "2024-01-01T00:00:00.000000Z"
    }
  ]
}
```

#### Create User
**POST** `/api/users`

Headers:
```
Authorization: Bearer {token}
```

Request Body:
```json
{
  "name": "User Baru",
  "email": "user@sierra.com",
  "password": "password123",
  "role": "admin"
}
```

Response:
```json
{
  "message": "User berhasil ditambahkan",
  "data": {
    "id": 2,
    "name": "User Baru",
    "email": "user@sierra.com",
    "role": "admin"
  }
}
```

#### Update User
**PUT** `/api/users/{id}`

Headers:
```
Authorization: Bearer {token}
```

Request Body:
```json
{
  "name": "User Updated",
  "email": "user@sierra.com",
  "password": "newpassword123",
  "role": "superadmin"
}
```

Note: Password bersifat opsional. Jika tidak diisi, password tidak akan diubah.

Response:
```json
{
  "message": "User berhasil diupdate",
  "data": {
    "id": 2,
    "name": "User Updated",
    "email": "user@sierra.com",
    "role": "superadmin"
  }
}
```

#### Delete User
**DELETE** `/api/users/{id}`

Headers:
```
Authorization: Bearer {token}
```

Response:
```json
{
  "message": "User berhasil dihapus"
}
```

### Dashboard
**GET** `/api/dashboard` - Get dashboard statistics

### Asset Galon
- **GET** `/api/asset-galon` - Get all asset galon
- **POST** `/api/asset-galon` - Create new asset galon
- **PUT** `/api/asset-galon/{id}` - Update asset galon
- **DELETE** `/api/asset-galon/{id}` - Delete asset galon

### Kemasan Masuk
- **GET** `/api/kemasan-masuk` - Get all kemasan masuk
- **POST** `/api/kemasan-masuk` - Create new kemasan masuk
- **PUT** `/api/kemasan-masuk/{id}` - Update kemasan masuk
- **DELETE** `/api/kemasan-masuk/{id}` - Delete kemasan masuk

### Kemasan Keluar
- **GET** `/api/kemasan-keluar` - Get all kemasan keluar
- **POST** `/api/kemasan-keluar` - Create new kemasan keluar
- **PUT** `/api/kemasan-keluar/{id}` - Update kemasan keluar
- **DELETE** `/api/kemasan-keluar/{id}` - Delete kemasan keluar

### Galon Masuk
- **GET** `/api/galon-masuk` - Get all galon masuk
- **POST** `/api/galon-masuk` - Create new galon masuk
- **PUT** `/api/galon-masuk/{id}` - Update galon masuk
- **DELETE** `/api/galon-masuk/{id}` - Delete galon masuk

### Galon Keluar
- **GET** `/api/galon-keluar` - Get all galon keluar
- **POST** `/api/galon-keluar` - Create new galon keluar
- **PUT** `/api/galon-keluar/{id}` - Update galon keluar
- **DELETE** `/api/galon-keluar/{id}` - Delete galon keluar

### Contacts
- **POST** `/api/contacts` - Create new contact
- **DELETE** `/api/contacts/{name}/{type}/{category}` - Delete contact

## Authorization
Semua endpoint (kecuali login) memerlukan Bearer token di header:
```
Authorization: Bearer {your_token}
```

### Protected Endpoints
- **User Management** (`/api/users/*`) - Hanya Superadmin
- **Semua endpoint lainnya** - Superadmin & Admin

## Response Format
Semua response dalam format JSON dengan struktur:
```json
{
  "data": {},
  "message": "Success message"
}
```

Error response:
```json
{
  "message": "Error message"
}
```

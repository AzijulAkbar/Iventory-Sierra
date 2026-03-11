# 📚 API TESTING GUIDE - Inventory Sierra

Base URL: `http://127.0.0.1:8000/api`

## 🚀 SETUP AWAL

1. **Jalankan setup.bat** (double click file setup.bat)
2. **Start server:** `php artisan serve`
3. **Gunakan Postman/Thunder Client** untuk testing

---

## 🔐 1. LOGIN (Tidak perlu token)

**Endpoint:** `POST /api/login`

**Request:**
```json
{
  "email": "admin@sierra.com",
  "password": "password"
}
```

**Response Success:**
```json
{
  "access_token": "1|xxxxxxxxxxxxx",
  "token_type": "Bearer",
  "user": {
    "id": 1,
    "name": "Admin Sierra",
    "email": "admin@sierra.com"
  }
}
```

**PENTING:** Copy `access_token` untuk digunakan di request selanjutnya!

---

## 🔒 PROTECTED ENDPOINTS (Perlu Token)

**Header untuk semua request di bawah:**
```
Authorization: Bearer {your_token}
Content-Type: application/json
```

---

## 2. GET USER INFO

**Endpoint:** `GET /api/user`

---

## 3. LOGOUT

**Endpoint:** `POST /api/logout`

---

## 4. DASHBOARD

**Endpoint:** `GET /api/dashboard`

**Response:** Statistik lengkap inventory

---

## 5. ASSET GALON

### Get All
**Endpoint:** `GET /api/asset-galon`

### Create
**Endpoint:** `POST /api/asset-galon`
```json
{
  "tanggal": "2024-01-21",
  "pengirim": "PT ABC",
  "penerima": "Gudang",
  "deskripsi": "Galon baru",
  "quantity": 100
}
```

### Update
**Endpoint:** `PUT /api/asset-galon/1`
```json
{
  "tanggal": "2024-01-21",
  "pengirim": "PT ABC",
  "penerima": "Gudang",
  "deskripsi": "Galon update",
  "quantity": 150
}
```

### Delete
**Endpoint:** `DELETE /api/asset-galon/1`

---

## 6. KEMASAN MASUK

### Get All
**Endpoint:** `GET /api/kemasan-masuk`

### Create
**Endpoint:** `POST /api/kemasan-masuk`
```json
{
  "tanggal": "2024-01-21",
  "nama_pengirim": "Rifan Hidayat",
  "nama_penerima": "Indra",
  "kebutuhan_peruntukan": "Stock Gudang",
  "deskripsi_barang": "Classic Cup 220ml",
  "isi_pcs": 48,
  "satuan_dus": 10
}
```

**Pilihan deskripsi_barang:**
- Classic Cup 220ml
- Botol compact 220ml
- Botol premium 350ml
- Classic botol 600ml
- Classic botol 1500ml

### Update
**Endpoint:** `PUT /api/kemasan-masuk/1`

### Delete
**Endpoint:** `DELETE /api/kemasan-masuk/1`

---

## 7. KEMASAN KELUAR

### Get All
**Endpoint:** `GET /api/kemasan-keluar`

### Create
**Endpoint:** `POST /api/kemasan-keluar`
```json
{
  "tanggal": "2024-01-21",
  "nama_pengirim": "Indra",
  "nama_penerima": "Koperasi INTI",
  "kebutuhan_peruntukan": "Koperasi INTI",
  "deskripsi_barang": "Classic Cup 220ml",
  "isi_pcs": 48,
  "satuan_dus": 5
}
```

**Pilihan kebutuhan_peruntukan (PROFIT):**
- Koperasi INTI
- Corporate Secretary
- Grosir

**Pilihan kebutuhan_peruntukan (NON-PROFIT):**
- DKM Mesjid INTI
- MBIP
- ITERA
- Kegiatan seminar kampus UKRI

### Update
**Endpoint:** `PUT /api/kemasan-keluar/1`

### Delete
**Endpoint:** `DELETE /api/kemasan-keluar/1`

---

## 8. GALON MASUK

### Get All
**Endpoint:** `GET /api/galon-masuk`

### Create
**Endpoint:** `POST /api/galon-masuk`
```json
{
  "tanggal": "2024-01-21",
  "nama_pengirim": "Supplier",
  "nama_penerima": "Admin",
  "kebutuhan_peruntukan": "Stock Gudang",
  "deskripsi_barang": "Galon 19L",
  "satuan_galon": 50
}
```

**Harga otomatis:** Rp 18.000/galon + PPN 11%

### Update
**Endpoint:** `PUT /api/galon-masuk/1`

### Delete
**Endpoint:** `DELETE /api/galon-masuk/1`

---

## 9. GALON KELUAR

### Get All
**Endpoint:** `GET /api/galon-keluar`

### Create
**Endpoint:** `POST /api/galon-keluar`
```json
{
  "tanggal": "2024-01-21",
  "nama_pengirim": "Gudang",
  "nama_penerima": "Customer",
  "kebutuhan_peruntukan": "Lantai 4 IPMS",
  "deskripsi_barang": "Galon 19L",
  "satuan_galon": 20
}
```

**Harga per lokasi:**
- Lantai 4 IPMS: Rp 20.000
- Lantai 4 DAPEN: Rp 20.000
- Lantai 3 MGIU: Rp 20.000
- Lantai 2 INTENS: Rp 20.000
- Lantai 2 IBP: Rp 20.000
- WBI: Rp 20.000
- Palasari IPMS produksi: Rp 20.000
- Palasari INTI Produksi: Rp 19.000
- Palasari ME Produksi: Rp 19.000
- Lantai 10: Rp 19.000
- Lantai 9: Rp 19.000
- Lantai 1 Lobby: Rp 19.000
- ME: Rp 19.000
- GEDUNG GKL: Rp 19.000
- SEJATI: Rp 19.000
- DOKUMEN: Rp 19.000
- GUDANG: Rp 19.000
- Lantai 3 MBIP: Rp 9.910

### Update
**Endpoint:** `PUT /api/galon-keluar/1`

### Delete
**Endpoint:** `DELETE /api/galon-keluar/1`

---

## 10. CONTACTS

### Create Contact
**Endpoint:** `POST /api/contacts`
```json
{
  "name": "PT ABC",
  "type": "pengirim",
  "category": "masuk"
}
```

**type:** pengirim | penerima
**category:** masuk | keluar

### Delete Contact
**Endpoint:** `DELETE /api/contacts/PT%20ABC/pengirim/masuk`

---

## 📝 CATATAN TESTING

1. **Selalu gunakan POST method untuk login**
2. **Copy token setelah login berhasil**
3. **Tambahkan header Authorization di setiap request protected**
4. **Harga dihitung otomatis berdasarkan produk dan kategori**
5. **PPN 11% otomatis ditambahkan**

---

## 🐛 TROUBLESHOOTING

**Error 500:**
- Jalankan `setup.bat` lagi
- Pastikan SQLite extension aktif di PHP

**Error 401 Unauthenticated:**
- Token salah atau expired
- Login ulang untuk dapat token baru

**Error 404:**
- Cek URL sudah benar
- Pastikan server running: `php artisan serve`

**Error 422 Validation:**
- Cek semua field required sudah diisi
- Cek format data sudah benar

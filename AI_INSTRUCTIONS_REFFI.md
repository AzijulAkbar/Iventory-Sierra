# 🤖 INSTRUKSI UNTUK AI DI BRANCH REFFI

## 📍 LOKASI ANDA SEKARANG: Branch Reffi

## 🎯 TUJUAN:
**Memperbaiki dan melengkapi branch Reffi dengan mengambil fitur yang SUDAH BERFUNGSI dari branch Ijul**

### Konsep Sederhana:
- Branch **Ijul** = Punya modal input, contact API, custom categories yang **SUDAH JALAN**
- Branch **Reffi** = Punya login, kalkulator HPP, filter yang **SUDAH JALAN**
- **Goal**: Ambil yang bagus dari Ijul → Tambahkan ke Reffi → Reffi jadi lengkap tanpa error

---

## 📂 FILES YANG SUDAH DISIAPKAN DI ROOT PROJECT:

1. **README_MERGE.md** ← BACA INI DULU! (Quick start 5 menit)
2. **MERGE_GUIDE_FOR_REFFI.md** ← Panduan lengkap detail
3. **SNIPPETS_FOR_REFFI_Controller.php** ← Copy-paste untuk Controller
4. **SNIPPETS_FOR_REFFI_Routes.php** ← Copy-paste untuk Routes

---

## ⚡ QUICK ACTION (UNTUK AI):

### STEP 1: Baca File Panduan
```
Baca file: README_MERGE.md
```

### STEP 2: Identifikasi File yang Perlu Diupdate

**Files to UPDATE:**
1. `app/Http/Controllers/InventoryController.php`
   - Tambah method: storeContact()
   - Tambah method: deleteContact()

2. `routes/web.php`
   - Tambah route: POST /api/contacts
   - Tambah route: DELETE /api/contacts/{name}/{type}/{category}

3. `resources/views/inventory/kemasan-keluar.blade.php`
   - Update modal form
   - Update JavaScript functions

**Files to KEEP (JANGAN DIUBAH - Sudah Benar di Reffi):**
1. `app/Http/Controllers/AuthController.php` ← Login sudah berfungsi
2. Kalkulator HPP di kemasan-keluar.blade.php ← Sudah berfungsi
3. Filter system di semua halaman ← Sudah berfungsi
4. Layout & styling ← Sudah rapi

**PENTING:** Jangan ganti code yang sudah benar di Reffi dengan code dari Ijul!

### STEP 3: Apply Changes

**A. Update InventoryController.php:**
```php
// Buka file: app/Http/Controllers/InventoryController.php
// Copy code dari: SNIPPETS_FOR_REFFI_Controller.php
// Paste di akhir class (sebelum closing brace })
```

**B. Update web.php:**
```php
// Buka file: routes/web.php
// Copy code dari: SNIPPETS_FOR_REFFI_Routes.php
// Paste di dalam group middleware auth
```

**C. Update kemasan-keluar.blade.php:**
```
// Dari branch Ijul, copy:
// 1. Modal form section
// 2. JavaScript section
// 
// Paste ke branch Reffi
// JANGAN ganti: search bar, filter section, layout
```

---

## 🔍 FITUR YANG DIAMBIL DARI IJUL (Sudah Berfungsi) & DITAMBAHKAN KE REFFI:

### 1. Modal Input Profit/Non-Profit
- Tombol "Input Profit" → modal dengan kategori profit
- Tombol "Input Non-Profit" → modal dengan kategori non-profit
- Dynamic dropdown barang berdasarkan kategori
- Custom category management (localStorage)
- Price type selection (harga_inti, harga_grosir, harga_ecer)

### 2. Contact Management API
- POST /api/contacts → tambah contact baru
- DELETE /api/contacts/{name}/{type}/{category} → hapus contact
- Real-time update dropdown

### 3. Client-Side Filter
- Filter by kategori (dropdown)
- Filter by barang (dropdown)
- Update total bulan saat filter

---

## ✅ VALIDATION CHECKLIST:

Setelah merge, pastikan:

### A. Login System (HARUS TETAP BEKERJA)
- [ ] Login page accessible
- [ ] Login dengan credentials benar
- [ ] Session management OK
- [ ] Logout berfungsi
- [ ] Redirect ke dashboard setelah login

### B. Kemasan Keluar (FITUR BARU)
- [ ] Tombol "Input Profit" muncul
- [ ] Tombol "Input Non-Profit" muncul
- [ ] Modal muncul saat klik tombol
- [ ] Dropdown kategori berfungsi
- [ ] Tambah kategori custom berfungsi
- [ ] Hapus kategori custom berfungsi
- [ ] Dropdown barang dynamic
- [ ] Perhitungan harga otomatis
- [ ] Submit form berhasil
- [ ] Data tersimpan ke database

### C. Kalkulator HPP (HARUS TETAP BEKERJA)
- [ ] Kalkulator accessible
- [ ] Input barang berfungsi
- [ ] Perhitungan akurat
- [ ] Modal buka/tutup OK

### D. Filter System (HARUS TETAP BEKERJA)
- [ ] Filter tahun berfungsi
- [ ] Search bar berfungsi
- [ ] Pagination berfungsi
- [ ] Reset filter berfungsi

---

## 🚨 ERROR HANDLING:

### Error: "Route [api.contacts.store] not defined"
**Cause:** Route belum ditambahkan
**Fix:** Tambahkan route di web.php dari SNIPPETS_FOR_REFFI_Routes.php

### Error: "Method storeContact does not exist"
**Cause:** Method belum ditambahkan di controller
**Fix:** Tambahkan method dari SNIPPETS_FOR_REFFI_Controller.php

### Error: "Cannot read property 'value' of null"
**Cause:** Element HTML tidak ditemukan
**Fix:** Pastikan modal HTML sudah di-copy dengan lengkap

### Error: "CSRF token mismatch"
**Cause:** CSRF token tidak dikirim
**Fix:** Pastikan header 'X-CSRF-TOKEN' ada di fetch request

---

## 📝 IMPORTANT NOTES:

1. **LocalStorage** digunakan untuk custom categories
   - Data tersimpan di browser
   - Akan hilang jika clear browser data
   - Tidak sync antar device

2. **Contact Model** harus ada fields:
   - name (string)
   - type (enum: pengirim, penerima, Kebutuhan & Peruntukan, kebutuhan)
   - category (enum: masuk, keluar, galon_masuk, galon_keluar)
   - price_type (string, nullable)

3. **Price Data** di JavaScript:
   - hargaInti: untuk kategori dengan price_type = 'harga_inti'
   - hargaGrosir: untuk kategori dengan price_type = 'harga_grosir'
   - hargaEcer: untuk kategori dengan price_type = 'harga_ecer'
   - customPricesLessThan5: untuk custom category < 5 dus
   - customPricesMoreThan5: untuk custom category >= 5 dus

4. **Non-Profit Categories** (hardcoded):
   - DKM Mesjid INTI
   - MBIP
   - ITERA
   - Kegiatan seminar kampus UKRI

---

## 🎯 SUCCESS CRITERIA:

Merge dianggap berhasil jika:

✅ Semua fitur lama masih berfungsi (login, kalkulator, filter)
✅ Modal profit/non-profit berfungsi
✅ Custom category bisa ditambah/hapus
✅ Contact management berfungsi
✅ Tidak ada error di console browser
✅ Tidak ada error di Laravel log
✅ Data tersimpan dengan benar ke database

---

## 🔄 ROLLBACK PLAN:

Jika terjadi error yang tidak bisa diperbaiki:

```bash
# Kembali ke backup
git checkout Reffi-backup

# Atau reset ke commit sebelumnya
git reset --hard HEAD~1
```

---

## 📞 NEXT STEPS:

1. Baca **README_MERGE.md** untuk quick start
2. Baca **MERGE_GUIDE_FOR_REFFI.md** untuk detail lengkap
3. Copy code dari **SNIPPETS_FOR_REFFI_*.php**
4. Test semua fitur
5. Commit jika berhasil

---

## ✨ GOOD LUCK!

Semua file panduan sudah disiapkan.
Ikuti langkah-langkah dengan hati-hati.
Jangan lupa backup sebelum mulai!

**Happy Merging! 🚀**

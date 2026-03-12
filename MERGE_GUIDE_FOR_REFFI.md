# 🔄 PANDUAN LENGKAP: PERBAIKI REFFI DENGAN CODE IJUL

## ⚠️ PENTING - BACA INI DULU!

### Konsep Merge:
**Branch Ijul punya fitur yang SUDAH JALAN → Ambil → Tambahkan ke Reffi**

**JANGAN GANTI CODE YANG SUDAH BENAR DI REFFI:**
- ✅ Login system (sudah benar di Reffi) → **TETAP PAKAI CODE REFFI**
- ✅ Kalkulator HPP (sudah benar di Reffi) → **TETAP PAKAI CODE REFFI**
- ✅ Filter system (sudah benar di Reffi) → **TETAP PAKAI CODE REFFI**

**AMBIL DARI IJUL & TAMBAHKAN KE REFFI:**
- ✅ Modal input profit/non-profit (sudah jalan di Ijul) → **COPY DARI IJUL**
- ✅ Contact API (sudah jalan di Ijul) → **COPY DARI IJUL**
- ✅ Custom categories (sudah jalan di Ijul) → **COPY DARI IJUL**
- ✅ Dynamic dropdown (sudah jalan di Ijul) → **COPY DARI IJUL**

---

## 📋 FITUR YANG DIAMBIL DARI BRANCH IJUL

### 1. **Modal Input Profit/Non-Profit**

#### JavaScript Functions (Copy dari Ijul):

```javascript
// Custom Categories Management (LocalStorage)
let customCategories = JSON.parse(localStorage.getItem('customProfitCategories') || '[]');
let categoryPriceTypes = JSON.parse(localStorage.getItem('categoryPriceTypes') || '{}');

// Price Data
const hargaInti = {
    'Classic Cup 220ml': 16396,
    'Botol compact 220ml': 16216,
    'Botol premium 350ml': 32432,
    'Classic botol 600ml': 31532,
    'Classic botol 1500ml': 31982
};

const hargaGrosir = {
    'Classic Cup 220ml': 17117,
    'Botol compact 220ml': 17117,
    'Botol premium 350ml': 32432,
    'Classic botol 600ml': 31532,
    'Classic botol 1500ml': 31982
};

const hargaEcer = {
    'Classic Cup 220ml': 21621.62,
    'Botol compact 220ml': 18918.92,
    'Botol premium 350ml': 38738.74,
    'Classic botol 600ml': 37837.84,
    'Classic botol 1500ml': 37837.84
};

// Functions
function openModalProfit() { ... }
function openModalNonProfit() { ... }
function loadKategoriList() { ... }
function selectKategori(kategori) { ... }
function addNewKategori() { ... }
function deleteKategori(kategori) { ... }
function updateProductOptions() { ... }
function selectBarang(barang) { ... }
function calculatePrice() { ... }
function toggleDropdown(type) { ... }
function selectItem(type, value) { ... }
function addNewContact(type) { ... }
function deleteContact(nama, type) { ... }
```

---

### 2. **Contact Management API**

#### Routes (Tambahkan ke web.php):

```php
// API untuk contacts
Route::post('/api/contacts', [InventoryController::class, 'storeContact'])->name('api.contacts.store');
Route::delete('/api/contacts/{name}/{type}/{category}', [InventoryController::class, 'deleteContact'])->name('api.contacts.delete');
```

#### Controller Methods (Tambahkan ke InventoryController.php):

```php
public function storeContact(Request $request)
{
    try {
        $validated = $request->validate([
            'name' => 'required|string',
            'type' => 'required|in:pengirim,penerima,Kebutuhan & Peruntukan,kebutuhan',
            'category' => 'required|in:masuk,keluar,galon_masuk,galon_keluar',
            'price_type' => 'nullable|string'
        ]);

        $contact = \App\Models\Contact::firstOrCreate($validated);
        return response()->json(['success' => true, 'data' => $contact]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}

public function deleteContact($name, $type, $category)
{
    \App\Models\Contact::where('name', $name)
        ->where('type', $type)
        ->where('category', $category)
        ->delete();
    return response()->json(['success' => true]);
}
```

---

## 🔧 LANGKAH-LANGKAH MERGE

### STEP 1: Backup Branch Reffi
```bash
git checkout Reffi
git branch Reffi-backup
```

### STEP 2: Identifikasi File

**File yang PERLU DIUPDATE (Tambahkan code dari Ijul):**
1. `app/Http/Controllers/InventoryController.php` → Tambah 2 method
2. `routes/web.php` → Tambah 2 route
3. `resources/views/inventory/kemasan-keluar.blade.php` → Tambah modal & JS

**File yang JANGAN DIUBAH (Sudah benar di Reffi):**
1. `app/Http/Controllers/AuthController.php` → Login sudah benar
2. Kalkulator HPP di kemasan-keluar.blade.php → Sudah benar
3. Filter system → Sudah benar
4. Layout & styling → Sudah benar

### STEP 3: Update InventoryController.php

**TAMBAHKAN** method ini (JANGAN hapus yang sudah ada):

```php
public function storeContact(Request $request)
{
    try {
        $validated = $request->validate([
            'name' => 'required|string',
            'type' => 'required|in:pengirim,penerima,Kebutuhan & Peruntukan,kebutuhan',
            'category' => 'required|in:masuk,keluar,galon_masuk,galon_keluar',
            'price_type' => 'nullable|string'
        ]);

        $contact = \App\Models\Contact::firstOrCreate($validated);
        return response()->json(['success' => true, 'data' => $contact]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}

public function deleteContact($name, $type, $category)
{
    \App\Models\Contact::where('name', $name)
        ->where('type', $type)
        ->where('category', $category)
        ->delete();
    return response()->json(['success' => true]);
}
```

### STEP 4: Update web.php

**TAMBAHKAN** route ini (JANGAN hapus yang sudah ada):

```php
// API untuk contacts
Route::post('/api/contacts', [InventoryController::class, 'storeContact'])->name('api.contacts.store');
Route::delete('/api/contacts/{name}/{type}/{category}', [InventoryController::class, 'deleteContact'])->name('api.contacts.delete');
```

### STEP 5: Update kemasan-keluar.blade.php

**Dari branch Ijul, COPY:**
1. Modal form (dari `<div id="formModal">` sampai `</div>` penutup)
2. JavaScript functions (dari `<script>` sampai `</script>`)

**JANGAN GANTI di Reffi:**
- Layout atas (search bar & tombol)
- Filter section
- Kalkulator HPP (function calculateHpp, hppData, toggleHppMenu, dll)
- Table structure

---

## ✅ CHECKLIST TESTING

### 1. Test Login (HARUS Tetap Jalan)
- [ ] Login masih berfungsi
- [ ] Session management OK
- [ ] Logout berfungsi

### 2. Test Kemasan Keluar (Fitur Baru dari Ijul)
- [ ] Tombol "Input Profit" berfungsi
- [ ] Tombol "Input Non-Profit" berfungsi
- [ ] Modal muncul dengan benar
- [ ] Dropdown kategori berfungsi
- [ ] Tambah kategori custom berfungsi
- [ ] Hapus kategori custom berfungsi
- [ ] Dropdown barang dynamic
- [ ] Perhitungan harga otomatis
- [ ] Submit form berhasil
- [ ] Data tersimpan ke database

### 3. Test Filter (HARUS Tetap Jalan)
- [ ] Filter tahun berfungsi
- [ ] Search bar berfungsi
- [ ] Pagination berfungsi
- [ ] Reset filter berfungsi

### 4. Test Kalkulator HPP (HARUS Tetap Jalan)
- [ ] Kalkulator masih berfungsi
- [ ] Perhitungan akurat
- [ ] Modal buka/tutup OK

### 5. Test Contact Management (Fitur Baru dari Ijul)
- [ ] Tambah contact baru
- [ ] Hapus contact
- [ ] Contact tersimpan di database
- [ ] Dropdown update real-time

---

## 🚨 TROUBLESHOOTING

### Error: "Route not found /api/contacts"
**Solusi:** Pastikan route sudah ditambahkan di `web.php`

### Error: "Method storeContact not found"
**Solusi:** Pastikan method sudah ditambahkan di `InventoryController.php`

### Modal tidak muncul
**Solusi:** 
1. Cek console browser (F12)
2. Pastikan function `openModalProfit()` ada
3. Cek z-index modal

### Login tidak berfungsi setelah merge
**SOLUSI PENTING:** 
- Rollback ke backup: `git checkout Reffi-backup`
- Jangan ganti AuthController dari Reffi!

### Kalkulator HPP tidak berfungsi
**SOLUSI PENTING:**
- Rollback ke backup: `git checkout Reffi-backup`
- Jangan ganti kalkulator HPP dari Reffi!

---

## 🎯 SUMMARY

**YANG HARUS DILAKUKAN:**
1. ✅ TAMBAH 2 method di InventoryController (JANGAN hapus yang lama)
2. ✅ TAMBAH 2 route di web.php (JANGAN hapus yang lama)
3. ✅ TAMBAH modal & JS di kemasan-keluar.blade.php (JANGAN ganti filter & kalkulator)
4. ✅ Test semua fitur lama masih jalan
5. ✅ Test fitur baru dari Ijul jalan

**YANG TIDAK BOLEH DIUBAH:**
1. ❌ AuthController (login) → Tetap pakai Reffi
2. ❌ Kalkulator HPP → Tetap pakai Reffi
3. ❌ Filter system → Tetap pakai Reffi
4. ❌ Layout & styling → Tetap pakai Reffi

---

## 📞 JIKA ADA MASALAH

Rollback ke backup:
```bash
git checkout Reffi-backup
```

**GOOD LUCK! 🚀**

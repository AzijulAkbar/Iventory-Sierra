# 🧪 TESTING GUIDE - FILTER IMPROVEMENTS

## CARA TESTING PERUBAHAN FILTER

### 1. **Asset Galon** (`/asset-galon`)

#### Test Cases:
- [ ] Filter tahun berfungsi (pilih tahun tertentu)
- [ ] Pagination berfungsi (20, 50, 100, Semua)
- [ ] Search universal berfungsi:
  - [ ] Cari nama pengirim
  - [ ] Cari nama penerima
  - [ ] Cari deskripsi
  - [ ] Cari tanggal (format: YYYY-MM-DD)
- [ ] Tombol "Reset Filter" muncul saat ada filter aktif
- [ ] Tombol clear (×) di search bar berfungsi
- [ ] Responsive di mobile

### 2. **Kemasan Masuk** (`/kemasan-masuk`)

#### Test Cases:
- [ ] Filter tahun berfungsi
- [ ] Pagination berfungsi
- [ ] Search universal berfungsi:
  - [ ] Cari nama pengirim
  - [ ] Cari nama penerima
  - [ ] Cari Kebutuhan & Peruntukan
  - [ ] Cari barang
  - [ ] Cari tanggal
- [ ] Tombol "Reset Filter" berfungsi
- [ ] Warna search bar biru (blue theme)
- [ ] Responsive di mobile

### 3. **Kemasan Keluar** (`/kemasan-keluar`)

#### Test Cases:
- [ ] Filter tahun berfungsi
- [ ] Pagination berfungsi
- [ ] Search universal berfungsi (semua field)
- [ ] Tombol "Reset Filter" berfungsi
- [ ] Warna search bar orange (orange theme)
- [ ] Filter kategori dropdown masih berfungsi (di atas tabel)
- [ ] Responsive di mobile

### 4. **Galon Masuk** (`/galon-masuk`)

#### Test Cases:
- [ ] Filter tahun berfungsi
- [ ] Pagination berfungsi
- [ ] Search universal berfungsi:
  - [ ] Cari nama pengirim
  - [ ] Cari nama penerima
  - [ ] Cari kebutuhan
  - [ ] Cari barang
  - [ ] Cari tanggal
- [ ] Tombol "Reset Filter" berfungsi
- [ ] Warna search bar biru (blue theme)
- [ ] Responsive di mobile

### 5. **Galon Keluar** (`/galon-keluar`)

#### Test Cases:
- [ ] Filter tahun berfungsi
- [ ] Pagination berfungsi
- [ ] Search universal berfungsi (semua field)
- [ ] Tombol "Reset Filter" berfungsi
- [ ] Warna search bar orange (orange theme)
- [ ] Responsive di mobile

## EXPECTED BEHAVIOR

### Filter Tahun:
```
1. Pilih tahun dari dropdown
2. Halaman auto-reload
3. Data terfilter sesuai tahun yang dipilih
4. URL berubah: ?year=2025
```

### Pagination:
```
1. Pilih jumlah data (20/50/100/Semua)
2. Halaman auto-reload
3. Data ditampilkan sesuai jumlah yang dipilih
4. URL berubah: ?per_page=50
```

### Universal Search:
```
1. Ketik keyword di search bar
2. Klik "Cari" atau tekan Enter
3. Data terfilter sesuai keyword
4. URL berubah: ?search=keyword
5. Tombol "Reset Filter" muncul
6. Tombol clear (×) muncul di search bar
```

### Reset Filter:
```
1. Klik tombol "Reset Filter"
2. Semua filter di-clear
3. Kembali ke halaman default
4. URL kembali ke base URL
```

## TESTING SCENARIOS

### Scenario 1: Filter Kombinasi
```
1. Pilih tahun: 2025
2. Pilih per_page: 50
3. Ketik search: "Sierra"
4. Klik Cari
5. ✅ Hasil: Data tahun 2025, 50 per page, yang mengandung "Sierra"
6. URL: ?year=2025&per_page=50&search=Sierra
```

### Scenario 2: Reset After Filter
```
1. Set filter tahun + search
2. Klik "Reset Filter"
3. ✅ Hasil: Semua filter clear, kembali ke default
```

### Scenario 3: Mobile Responsive
```
1. Buka di mobile browser
2. ✅ Filter tahun dan pagination stack vertical
3. ✅ Search bar full width
4. ✅ Tombol Cari dan Reset stack atau side-by-side
```

## BUGS TO WATCH

### Potential Issues:
- [ ] Pagination tidak preserve filter saat pindah halaman
- [ ] Search tidak case-insensitive
- [ ] Tombol reset tidak clear semua parameter
- [ ] Mobile layout broken
- [ ] Filter tahun tidak auto-submit
- [ ] Per_page tidak auto-submit

### Solutions:
```php
// Pagination harus append query params
{{ $data->appends(request()->query())->links() }}

// Search harus case-insensitive (sudah pakai LIKE)
->where('field', 'like', '%' . $search . '%')

// Reset harus ke base URL
href="{{ route('route-name') }}"
```

## BROWSER TESTING

Test di:
- [ ] Chrome (Desktop)
- [ ] Firefox (Desktop)
- [ ] Safari (Desktop)
- [ ] Edge (Desktop)
- [ ] Chrome Mobile (Android)
- [ ] Safari Mobile (iOS)

## PERFORMANCE TESTING

### Load Time:
- [ ] Filter tahun: < 1 detik
- [ ] Pagination: < 1 detik
- [ ] Search: < 2 detik
- [ ] Reset: < 1 detik

### Data Volume:
- [ ] Test dengan 100 records
- [ ] Test dengan 1000 records
- [ ] Test dengan 10000 records
- [ ] Pagination "Semua" tidak crash

## ACCESSIBILITY TESTING

- [ ] Keyboard navigation works
- [ ] Tab order logical
- [ ] Enter key submits form
- [ ] Screen reader friendly
- [ ] Focus indicators visible

## FINAL CHECKLIST

### Before Deploy:
- [ ] All test cases passed
- [ ] No console errors
- [ ] No PHP errors
- [ ] Mobile responsive works
- [ ] All browsers tested
- [ ] Performance acceptable
- [ ] User feedback positive

### After Deploy:
- [ ] Monitor error logs
- [ ] Check user feedback
- [ ] Monitor performance
- [ ] Fix any issues ASAP

## ROLLBACK PLAN

Jika ada masalah:
```bash
# Restore dari backup
git checkout HEAD~1 -- resources/views/inventory/
git checkout HEAD~1 -- app/Http/Controllers/InventoryController.php

# Atau revert commit
git revert <commit-hash>
```

## CONTACT

Jika ada bug atau issue:
1. Screenshot error
2. Browser & OS info
3. Steps to reproduce
4. Expected vs Actual result

**Happy Testing! 🚀**

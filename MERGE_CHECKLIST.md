# ✅ CHECKLIST MERGE IJUL KE REFFI

## 🎯 TUJUAN
**Memperbaiki Reffi dengan menambahkan fitur yang sudah jalan dari Ijul**

---

## 📋 PREPARATION

### 1. Backup Branch Reffi
- [ ] `git checkout Reffi`
- [ ] `git branch Reffi-backup`
- [ ] Konfirmasi backup berhasil: `git branch`

### 2. Baca Dokumentasi
- [ ] Baca README_MERGE.md (quick start)
- [ ] Baca MERGE_GUIDE_FOR_REFFI.md (detail lengkap)
- [ ] Pahami fitur yang akan ditambahkan

---

## 🔧 CODE CHANGES

### 3. Update InventoryController.php
- [ ] Buka file: `app/Http/Controllers/InventoryController.php`
- [ ] Copy code dari: `SNIPPETS_FOR_REFFI_Controller.php`
- [ ] Paste di akhir class (sebelum closing brace `}`)
- [ ] **JANGAN hapus method yang sudah ada!**
- [ ] Pastikan ada method: `storeContact()`
- [ ] Pastikan ada method: `deleteContact()`

### 4. Update web.php
- [ ] Buka file: `routes/web.php`
- [ ] Copy code dari: `SNIPPETS_FOR_REFFI_Routes.php`
- [ ] Paste di dalam group middleware auth
- [ ] **JANGAN hapus route yang sudah ada!**
- [ ] Pastikan ada route: `POST /api/contacts`
- [ ] Pastikan ada route: `DELETE /api/contacts/{name}/{type}/{category}`

### 5. Update kemasan-keluar.blade.php
- [ ] Buka file di branch Ijul: `resources/views/inventory/kemasan-keluar.blade.php`
- [ ] Copy bagian modal form (dari `<div id="formModal">` sampai penutup)
- [ ] Copy bagian JavaScript (dari `<script>` sampai `</script>`)
- [ ] Buka file yang sama di branch Reffi
- [ ] Paste modal & JavaScript
- [ ] **JANGAN ganti search bar yang sudah ada!**
- [ ] **JANGAN ganti filter yang sudah ada!**
- [ ] **JANGAN ganti kalkulator HPP yang sudah ada!**

---

## 🧪 TESTING

### 6. Test Login System (HARUS Tetap Jalan)
- [ ] Buka halaman login
- [ ] Login dengan credentials yang benar
- [ ] Pastikan redirect ke dashboard
- [ ] Pastikan session tersimpan
- [ ] Test logout
- [ ] **JIKA ERROR:** Rollback ke Reffi-backup!

### 7. Test Kemasan Keluar - Fitur Baru
- [ ] Buka halaman kemasan-keluar
- [ ] Klik tombol "Input Profit"
- [ ] Pastikan modal muncul
- [ ] Pilih kategori dari dropdown
- [ ] Klik "Tambah Kategori Baru"
- [ ] Input nama kategori custom
- [ ] Pilih price type (harga_inti/grosir/ecer)
- [ ] Klik simpan kategori
- [ ] Pastikan kategori muncul di dropdown
- [ ] Pilih kategori custom yang baru dibuat
- [ ] Pastikan dropdown barang muncul
- [ ] Pilih barang
- [ ] Input jumlah dus
- [ ] Pastikan harga otomatis terhitung
- [ ] Klik submit form
- [ ] Pastikan data tersimpan ke database
- [ ] Refresh halaman
- [ ] Pastikan data muncul di tabel

### 8. Test Kemasan Keluar - Non-Profit
- [ ] Klik tombol "Input Non-Profit"
- [ ] Pastikan modal muncul
- [ ] Pastikan kategori non-profit muncul (DKM, MBIP, ITERA, UKRI)
- [ ] Pilih kategori non-profit
- [ ] Pilih barang
- [ ] Input jumlah dus
- [ ] Pastikan harga otomatis terhitung
- [ ] Submit form
- [ ] Pastikan data tersimpan

### 9. Test Custom Category Management
- [ ] Buka modal profit
- [ ] Tambah kategori custom baru
- [ ] Pastikan tersimpan di localStorage
- [ ] Refresh halaman
- [ ] Buka modal profit lagi
- [ ] Pastikan kategori custom masih ada
- [ ] Klik tombol hapus kategori custom
- [ ] Pastikan kategori terhapus

### 10. Test Contact Management
- [ ] Buka modal input
- [ ] Klik dropdown pengirim
- [ ] Klik "Tambah Baru"
- [ ] Input nama pengirim baru
- [ ] Klik simpan
- [ ] Pastikan pengirim muncul di dropdown
- [ ] Klik tombol hapus (icon trash)
- [ ] Konfirmasi hapus
- [ ] Pastikan pengirim terhapus dari dropdown
- [ ] Ulangi untuk penerima

### 11. Test Filter System (HARUS Tetap Jalan)
- [ ] Test filter tahun
- [ ] Test search bar
- [ ] Test pagination
- [ ] Test reset filter
- [ ] **JIKA ERROR:** Rollback ke Reffi-backup!

### 12. Test Kalkulator HPP (HARUS Tetap Jalan)
- [ ] Klik tombol kalkulator HPP
- [ ] Pastikan modal muncul
- [ ] Pilih barang
- [ ] Input jumlah dus
- [ ] Input harga jual
- [ ] Klik hitung
- [ ] Pastikan hasil perhitungan benar
- [ ] Tutup modal
- [ ] **JIKA ERROR:** Rollback ke Reffi-backup!

---

## 🔍 ERROR CHECKS

### 13. Browser Console
- [ ] Buka browser console (F12)
- [ ] Refresh halaman
- [ ] Pastikan tidak ada error JavaScript
- [ ] Test semua fitur sambil monitor console
- [ ] Pastikan tidak ada error saat klik tombol

### 14. Laravel Log
- [ ] Buka file: `storage/logs/laravel.log`
- [ ] Cek apakah ada error
- [ ] Jika ada error, catat dan perbaiki

### 15. Network Tab
- [ ] Buka browser DevTools → Network tab
- [ ] Test tambah contact
- [ ] Pastikan request POST /api/contacts berhasil (status 200)
- [ ] Test hapus contact
- [ ] Pastikan request DELETE /api/contacts berhasil (status 200)

---

## ✅ FINAL VALIDATION

### 16. Semua Fitur Lama Masih Jalan
- [ ] Login ✅
- [ ] Logout ✅
- [ ] Dashboard ✅
- [ ] Asset Galon ✅
- [ ] Kemasan Masuk ✅
- [ ] Kemasan Keluar ✅
- [ ] Galon Masuk ✅
- [ ] Galon Keluar ✅
- [ ] Filter di semua halaman ✅
- [ ] Search bar di semua halaman ✅
- [ ] Pagination di semua halaman ✅
- [ ] Kalkulator HPP ✅

### 17. Semua Fitur Baru Jalan
- [ ] Modal input profit ✅
- [ ] Modal input non-profit ✅
- [ ] Custom category management ✅
- [ ] Contact management API ✅
- [ ] Dynamic dropdown barang ✅
- [ ] Perhitungan harga otomatis ✅

---

## 🎯 SUCCESS CRITERIA

Merge dianggap **BERHASIL** jika:
- ✅ Semua fitur lama masih berfungsi (login, filter, kalkulator)
- ✅ Semua fitur baru berfungsi (modal, custom category, contact API)
- ✅ Tidak ada error di console browser
- ✅ Tidak ada error di Laravel log
- ✅ Data tersimpan dengan benar ke database

---

## 🚨 ROLLBACK PLAN

Jika ada error yang tidak bisa diperbaiki:

```bash
# Kembali ke backup
git checkout Reffi-backup

# Atau reset ke commit sebelumnya
git reset --hard HEAD~1
```

---

## 📝 SIGN OFF

### Tested By:
- Name: ___________________________
- Date: ___________________________
- Time: ___________________________

### Results:
- [ ] All tests passed ✅
- [ ] Some tests failed (specify): ___________________________
- [ ] Rollback required ❌

### Notes:
_______________________________________________________________
_______________________________________________________________
_______________________________________________________________

---

## 🎉 DONE!

Jika semua checklist di atas sudah ✅, maka merge berhasil!

**Commit changes:**
```bash
git add .
git commit -m "Merge features from Ijul: modal input, contact API, custom categories"
git push origin Reffi
```

**CONGRATULATIONS! 🚀**

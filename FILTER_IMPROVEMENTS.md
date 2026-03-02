# Filter Improvements - Inventory Sierra

## Changes Made:
1. Menggabungkan semua filter menjadi satu section yang clean
2. Filter tahun + pagination di satu baris
3. Search bar universal yang prominent
4. Tombol Cari dan Reset yang jelas
5. UI/UX yang konsisten di semua halaman

## Filter Structure:
```
┌─────────────────────────────────────────────────────────┐
│  Filter & Pencarian          [Tahun ▼] [Per Page ▼]   │
├─────────────────────────────────────────────────────────┤
│  🔍 [Search bar universal - cari semua data...]         │
│  [Cari] [Reset]                                         │
└─────────────────────────────────────────────────────────┘
```

## Files Updated:
- InventoryController.php (added universal search)
- All inventory views (simplified filter UI)

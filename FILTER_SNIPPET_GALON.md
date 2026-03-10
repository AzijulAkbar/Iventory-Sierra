# Filter Snippet untuk Galon Masuk dan Galon Keluar

## 1. Tambahkan di bagian Filter Section (setelah h3 "🔧 Filter Lanjutan")

Ganti bagian filter yang ada dengan ini:

```html
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
    <h3 class="text-lg font-bold text-slate-800">🔧 Filter Lanjutan</h3>
    <div class="flex flex-wrap gap-3">
        <select id="filter_kategori" onchange="filterTable()" class="px-4 py-3 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-purple-500 outline-none text-sm font-bold shadow-sm">
            <option value="">Semua Lokasi</option>
        </select>
        <select id="filter_barang" onchange="filterTable()" class="px-4 py-3 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-purple-500 outline-none text-sm font-bold shadow-sm">
            <option value="">Semua Barang</option>
            <option value="Galon 19 Liter">Galon 19 Liter</option>
        </select>
        <div class="flex items-center gap-2">
            <label class="text-sm font-semibold text-slate-600">Tahun:</label>
            <select name="year" onchange="this.form.submit()" class="px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 text-sm font-medium">
                <option value="all" {{ $year == 'all' ? 'selected' : '' }}>Semua Tahun</option>
                @foreach($years as $yearOption)
                    <option value="{{ $yearOption }}" {{ $year == $yearOption ? 'selected' : '' }}>{{ $yearOption }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-2">
            <label class="text-sm font-semibold text-slate-600">Tampilkan:</label>
            <select name="per_page" onchange="this.form.submit()" class="px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 text-sm font-medium">
                <option value="20" {{ request('per_page', 20) == 20 ? 'selected' : '' }}>20</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                <option value="all" {{ request('per_page') == 'all' ? 'selected' : '' }}>Semua</option>
            </select>
        </div>
    </div>
</div>
```

## 2. Ubah baris <tr> di dalam @foreach($items as $item)

Dari:
```html
<tr class="hover:bg-slate-50 transition">
```

Menjadi:
```html
<tr class="data-row hover:bg-slate-50 transition" data-kategori="{{ $item->kebutuhan_peruntukan }}" data-barang="{{ $item->deskripsi_barang }}" data-total="{{ $item->harga_inc_ppn }}">
```

## 3. Ubah baris total bulan di dalam tbody

Dari:
```html
<tr class="bg-purple-50 font-bold text-purple-900">
    <td colspan="9" class="p-5 text-right">TOTAL BULAN {{ strtoupper($month) }}</td>
    <td class="p-5 font-mono">Rp {{ number_format($items->sum('harga_inc_ppn'), 0, ',', '.') }}</td>
```

Menjadi:
```html
<tr class="bg-purple-50 font-bold text-purple-900 total-row">
    <td colspan="9" class="p-5 text-right">TOTAL BULAN {{ strtoupper($month) }}</td>
    <td class="p-5 font-mono total-value" data-month="{{ $loop->index }}">Rp {{ number_format($items->sum('harga_inc_ppn'), 0, ',', '.') }}</td>
```

## 4. Ubah total di header bulan (di dalam button onclick="toggleMonth")

Dari:
```html
<p class="text-xl font-black text-purple-700">Rp {{ number_format($items->sum('harga_inc_ppn'), 0, ',', '.') }}</p>
```

Menjadi:
```html
<p class="text-xl font-black text-purple-700 month-total" data-month="{{ $loop->index }}">Rp {{ number_format($items->sum('harga_inc_ppn'), 0, ',', '.') }}</p>
```

## 5. Tambahkan fungsi JavaScript di bagian <script>

Ganti fungsi toggleMonth dan tambahkan fungsi baru:

```javascript
function toggleMonth(id) {
    document.querySelectorAll('[id^="month-"]').forEach(el => {
        if (el.id !== id) el.classList.add('hidden');
    });
    document.getElementById(id).classList.toggle('hidden');
    filterTable();
}

function filterTable() {
    const kategori = document.getElementById('filter_kategori').value.toLowerCase();
    const barang = document.getElementById('filter_barang').value.toLowerCase();
    const rows = document.querySelectorAll('.data-row');
    
    rows.forEach(row => {
        const rowKategori = row.getAttribute('data-kategori').toLowerCase();
        const rowBarang = row.getAttribute('data-barang').toLowerCase();
        
        const matchKategori = !kategori || rowKategori === kategori;
        const matchBarang = !barang || rowBarang === barang;
        
        row.style.display = (matchKategori && matchBarang) ? '' : 'none';
    });
    
    updateMonthTotals();
}

function updateMonthTotals() {
    const totalRows = document.querySelectorAll('.total-value');
    const monthTotals = document.querySelectorAll('.month-total');
    
    totalRows.forEach(totalCell => {
        const monthIndex = totalCell.getAttribute('data-month');
        const monthContainer = document.getElementById('month-' + monthIndex);
        const visibleRows = monthContainer.querySelectorAll('.data-row:not([style*="display: none"])');
        
        let total = 0;
        visibleRows.forEach(row => {
            total += parseFloat(row.getAttribute('data-total')) || 0;
        });
        
        totalCell.textContent = 'Rp ' + total.toLocaleString('id-ID');
        
        const headerTotal = document.querySelector('.month-total[data-month="' + monthIndex + '"]');
        if (headerTotal) {
            headerTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
    });
}

// Populate lokasi filter
document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('.data-row');
    const lokasi = new Set();
    rows.forEach(row => {
        lokasi.add(row.getAttribute('data-kategori'));
    });
    const filterKategori = document.getElementById('filter_kategori');
    lokasi.forEach(loc => {
        const option = document.createElement('option');
        option.value = loc;
        option.textContent = loc;
        filterKategori.appendChild(option);
    });
});
```

## Catatan:
- Untuk **Galon Masuk**: Ganti `purple` dengan warna yang sesuai (misalnya `purple`)
- Untuk **Galon Keluar**: Ganti `purple` dengan warna yang sesuai (misalnya `teal`)
- Pastikan colspan di baris total disesuaikan dengan jumlah kolom tabel

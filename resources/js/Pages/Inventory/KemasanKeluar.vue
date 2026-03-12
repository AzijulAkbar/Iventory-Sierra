<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';
import Swal from 'sweetalert2';
import axios from 'axios';

const props = defineProps({
    data: Object,
    totalProfit: Number,
    totalNonProfit: Number,
    years: Array,
    year: [String, Number],
    pengirimList: Array,
    penerimaList: Array
});

// Search and Filter State
const searchStr = ref(new URLSearchParams(window.location.search).get('search') || '');
const selectedYear = ref(props.year || 'all');
const perPage = ref(new URLSearchParams(window.location.search).get('per_page') || '20');
const filterKategori = ref('');
const filterBarang = ref('');

const applyFilters = () => {
    let query = {};
    if (searchStr.value) query.search = searchStr.value;
    if (selectedYear.value !== 'all') query.year = selectedYear.value;
    if (perPage.value !== '20') query.per_page = perPage.value;
    
    router.get('/kemasan-keluar', query, { preserveState: true, preserveScroll: true });
};

const clearSearch = () => {
    searchStr.value = '';
    applyFilters();
};

const resetFilter = () => {
    searchStr.value = '';
    selectedYear.value = 'all';
    perPage.value = '20';
    applyFilters();
};

// Grouping by Month Logic
const groupedData = computed(() => {
    const groups = {};
    const items = props.data.data || props.data;
    items.forEach(item => {
        const matchKategori = !filterKategori.value || item.kebutuhan_peruntukan.toLowerCase() === filterKategori.value.toLowerCase();
        const matchBarang = !filterBarang.value || item.deskripsi_barang.toLowerCase() === filterBarang.value.toLowerCase();
        
        if (matchKategori && matchBarang) {
            const date = new Date(item.tanggal);
            const monthYear = date.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
            if (!groups[monthYear]) groups[monthYear] = [];
            groups[monthYear].push(item);
        }
    });
    return groups;
});

const openMonths = ref({});
const toggleMonth = (month) => {
    Object.keys(openMonths.value).forEach(m => {
        if (m !== month) openMonths.value[m] = false;
    });
    openMonths.value[month] = !openMonths.value[month];
};

const getMonthTotal = (items) => items.reduce((sum, item) => sum + parseFloat(item.harga_inc_ppn || 0), 0);
const formatRupiah = (val) => 'Rp ' + (val || 0).toLocaleString('id-ID');
const formatDate = (dateString) => {
    if(!dateString) return '';
    const date = new Date(dateString);
    return `${String(date.getDate()).padStart(2, '0')}-${String(date.getMonth() + 1).padStart(2, '0')}-${date.getFullYear()}`;
};

// Data References
const defaultProfitCategories = ['Koperasi INTI', 'Corporate Secretary', 'Grosir'];
const nonProfitCategories = ['DKM Mesjid INTI', 'MBIP', 'ITERA', 'Kegiatan seminar kampus UKRI'];

const profitPrices = {
    'Koperasi INTI': {
        'Classic Cup 220ml': 16396,
        'Botol compact 220ml': 16216,
        'Botol premium 350ml': 32432,
        'Classic botol 600ml': 31532,
        'Classic botol 1500ml': 31982
    },
    'Corporate Secretary': {
        'Classic Cup 220ml': 17117,
        'Botol compact 220ml': 17117,
        'Botol premium 350ml': 32432,
        'Classic botol 600ml': 31532,
        'Classic botol 1500ml': 31982
    },
    'Grosir': {
        'Classic Cup 220ml': 17117,
        'Botol compact 220ml': 17117,
        'Botol premium 350ml': 32432,
        'Classic botol 600ml': 31532,
        'Classic botol 1500ml': 31982
    }
};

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

const customPricesLessThan5 = hargaEcer;
const customPricesMoreThan5 = hargaGrosir;

const nonProfitPrices = {
    'Classic Cup 220ml': 14807,
    'Botol compact 220ml': 13784,
    'Botol premium 350ml': 29099,
    'Classic botol 600ml': 28073,
    'Classic botol 1500ml': 28500
};

const defaultIsiPcsConfig = {
    'Classic Cup 220ml': 48,
    'Botol compact 220ml': 24,
    'Botol premium 350ml': 24,
    'Classic botol 600ml': 24,
    'Classic botol 1500ml': 12
};

const customKemasanItems = ref({});
const isiPcsConfig = computed(() => ({ ...defaultIsiPcsConfig, ...Object.fromEntries(Object.entries(customKemasanItems.value).map(([k, v]) => [k, v.isi_pcs])) }));

// Modal & Form State
const isModalOpen = ref(false);
const modalTitle = ref('');
const isEditing = ref(false);
const editingId = ref(null);
const currentMode = ref('profit'); // profit | nonprofit

const customCategories = ref([]);
const categoryPriceTypes = ref({});

const customPriceTypesMap = ref({});
const deletedDefaultPriceTypes = ref([]);

onMounted(() => {
    try {
        customCategories.value = JSON.parse(localStorage.getItem('customProfitCategories') || '[]');
        categoryPriceTypes.value = JSON.parse(localStorage.getItem('categoryPriceTypes') || '{}');
        customKemasanItems.value = JSON.parse(localStorage.getItem('customKemasanItems') || '{}');
        customPriceTypesMap.value = JSON.parse(localStorage.getItem('customPriceTypesMap') || '{}');
        deletedDefaultPriceTypes.value = JSON.parse(localStorage.getItem('deletedDefaultPriceTypes') || '[]');
    } catch (e) {}
    document.addEventListener('click', closeAllDropdowns);
});

const form = useForm({
    tanggal: '',
    nama_pengirim: '',
    nama_penerima: '',
    kebutuhan_peruntukan: '',
    deskripsi_barang: '',
    isi_pcs: '',
    satuan_dus: 1,
    is_profit: 1
});

// Calculate price dynamically
const calculatedPrices = computed(() => {
    const barang = form.deskripsi_barang;
    const satuan = parseInt(form.satuan_dus) || 0;
    const kategori = form.kebutuhan_peruntukan;
    
    if (barang && satuan > 0) {
        let basePrice = 0;
        
        if (customKemasanItems.value[barang]) {
            // Apply custom item base price regardless of profit/non-profit tiering for simplicity, user manually set this custom price
            basePrice = customKemasanItems.value[barang].harga;
        } else if (nonProfitCategories.includes(kategori)) {
            basePrice = nonProfitPrices[barang] || 0;
        } else if (profitPrices[kategori] && profitPrices[kategori][barang]) {
            basePrice = profitPrices[kategori][barang];
        } else if (customCategories.value.includes(kategori)) {
            const priceType = categoryPriceTypes.value[kategori];
            if (priceType === 'harga_inti') {
                basePrice = hargaInti[barang] || 0;
            } else if (priceType === 'harga_grosir') {
                basePrice = hargaGrosir[barang] || 0;
            } else if (priceType === 'harga_ecer') {
                basePrice = hargaEcer[barang] || 0;
            } else if (priceType && priceType.startsWith('custom_')) {
                // If it's a custom dynamic price type, fallback to 0 if not set for the specific barang
                if (customPriceTypesMap.value[priceType] && customPriceTypesMap.value[priceType][barang]) {
                    basePrice = customPriceTypesMap.value[priceType][barang];
                }
            } else {
                basePrice = satuan < 5 ? (customPricesLessThan5[barang] || 0) : (customPricesMoreThan5[barang] || 0);
            }
        }
        
        const totalExc = Math.round(basePrice * satuan);
        const ppn = Math.round(totalExc * 0.11);
        const totalInc = totalExc + ppn;
        return { totalExc, ppn, totalInc };
    }
    return { totalExc: 0, ppn: 0, totalInc: 0 };
});

watch(() => form.deskripsi_barang, (newVal) => {
    if (newVal) {
        form.isi_pcs = isiPcsConfig.value[newVal] || '';
    } else {
        form.isi_pcs = '';
    }
});

// Dropdowns State
const dropdowns = ref({ pengirim: false, penerima: false, kategori: false, barang: false });
const localDropdowns = ref({
    pengirim: [...(props.pengirimList || [])],
    penerima: [...(props.penerimaList || [])]
});

const newContactName = ref({ pengirim: '', penerima: '' });
const newKategoriName = ref('');
const newKategoriType = ref('');
const isCustomPriceMode = ref(false);
const newCustomPriceTypeName = ref('');
const newCustomPriceTypePrices = ref({});

const newBarang = ref({ nama: '', isi: '', harga: '' });

const toggleDrop = (type) => {
    const currentState = dropdowns.value[type];
    dropdowns.value = { pengirim: false, penerima: false, kategori: false, barang: false };
    dropdowns.value[type] = !currentState;
};

const selectContact = (type, val) => {
    form[`nama_${type}`] = val;
    dropdowns.value[type] = false;
};

const selectKategori = (val) => {
    form.kebutuhan_peruntukan = val;
    form.deskripsi_barang = ''; // Reset product because rules might change
    dropdowns.value.kategori = false;
};

const selectBarang = (val) => {
    form.deskripsi_barang = val;
    dropdowns.value.barang = false;
};

const availableProducts = computed(() => {
    const kat = form.kebutuhan_peruntukan;
    if (!kat) return [];
    if (nonProfitCategories.includes(kat)) return Object.keys(nonProfitPrices);
    if (profitPrices[kat]) return Object.keys(profitPrices[kat]);
    if (customCategories.value.includes(kat)) return Object.keys(customPricesLessThan5);
    return [];
});

const addContact = async (type) => {
    const name = newContactName.value[type].trim();
    if (!name) return alert('KOSONG');
    try {
        const response = await axios.post('/api/contacts', { name, type, category: 'keluar' });
        if (response.data.success) {
            localDropdowns.value[type].push(name);
            selectContact(type, name);
            newContactName.value[type] = '';
        }
    } catch (e) {
        alert('Error');
    }
};

const deleteContact = async (name, type) => {
    if (confirm(`Hapus ${name}?`)) {
        try {
            const t = await axios.delete(`/api/contacts/${encodeURIComponent(name)}/${type}/keluar`);
            if(t.data.success){
                localDropdowns.value[type] = localDropdowns.value[type].filter(i => i !== name);
                if(form[`nama_${type}`] === name) form[`nama_${type}`] = '';
            }
        } catch(e){}
    }
};

const addKategori = () => {
    const nama = newKategoriName.value.trim();
    let pType = isCustomPriceMode.value ? 'new_custom' : newKategoriType.value;
    
    if (!nama || !pType) return alert('Isi nama & tipe harga!');
    if (customCategories.value.includes(nama) || defaultProfitCategories.includes(nama)) return alert('Sudah ada!');
    
    // Validate if dynamic price type
    if (isCustomPriceMode.value && !newCustomPriceTypeName.value.trim()) {
        return alert('Nama Tipe Harga Baru harus diisi!');
    }
    
    // If it's a new custom type, generate a key and save the prices map
    if (pType === 'new_custom') {
        const typeKey = 'custom_' + newCustomPriceTypeName.value.trim().toLowerCase().replace(/\s+/g, '_');
        pType = typeKey;
        
        const pricesToSave = {};
        for(const prod of availableProducts.value) {
            pricesToSave[prod] = parseFloat(newCustomPriceTypePrices.value[prod]) || 0;
        }
        
        customPriceTypesMap.value[pType] = {
            name: newCustomPriceTypeName.value.trim(),
            prices: pricesToSave
        };
        localStorage.setItem('customPriceTypesMap', JSON.stringify(customPriceTypesMap.value));
    }
    
    customCategories.value.push(nama);
    categoryPriceTypes.value[nama] = pType;
    localStorage.setItem('customProfitCategories', JSON.stringify(customCategories.value));
    localStorage.setItem('categoryPriceTypes', JSON.stringify(categoryPriceTypes.value));
    
    selectKategori(nama);
    newKategoriName.value = '';
    newKategoriType.value = '';
    isCustomPriceMode.value = false;
    newCustomPriceTypeName.value = '';
    newCustomPriceTypePrices.value = {};
};

const deleteKategori = (kat) => {
    if (confirm(`Hapus kategori ${kat}?`)) {
        customCategories.value = customCategories.value.filter(c => c !== kat);
        delete categoryPriceTypes.value[kat];
        localStorage.setItem('customProfitCategories', JSON.stringify(customCategories.value));
        localStorage.setItem('categoryPriceTypes', JSON.stringify(categoryPriceTypes.value));
        if (form.kebutuhan_peruntukan === kat) form.kebutuhan_peruntukan = '';
    }
};

const deletePriceType = (typeKey) => {
    const isDefault = ['harga_inti', 'harga_grosir', 'harga_ecer'].includes(typeKey);
    const typeNames = {
        'harga_inti': 'Harga Inti',
        'harga_grosir': 'Harga Grosir',
        'harga_ecer': 'Harga Ecer'
    };
    
    const typeName = isDefault ? typeNames[typeKey] : (customPriceTypesMap.value[typeKey]?.name || 'Tipe Harga ini');
    
    if (confirm(`Hapus ${typeName}?`)) {
        if (isDefault) {
             deletedDefaultPriceTypes.value.push(typeKey);
             localStorage.setItem('deletedDefaultPriceTypes', JSON.stringify(deletedDefaultPriceTypes.value));
        } else {
             delete customPriceTypesMap.value[typeKey];
             localStorage.setItem('customPriceTypesMap', JSON.stringify(customPriceTypesMap.value));
        }
        
        if (newKategoriType.value === typeKey) {
            newKategoriType.value = '';
        }
    }
};

const openModalProfit = () => {
    currentMode.value = 'profit';
    form.reset();
    form.clearErrors();
    form.is_profit = 1;
    isEditing.value = false;
    modalTitle.value = 'Tambah Data Kemasan Keluar - PROFIT';
    isModalOpen.value = true;
};

const openModalNonProfit = () => {
    currentMode.value = 'nonprofit';
    form.reset();
    form.clearErrors();
    form.is_profit = 0;
    isEditing.value = false;
    modalTitle.value = 'Tambah Data Kemasan Keluar - NON-PROFIT';
    isModalOpen.value = true;
};

const editItem = (item) => {
    currentMode.value = item.is_profit ? 'profit' : 'nonprofit';
    form.reset();
    form.clearErrors();
    form.tanggal = item.tanggal.split('T')[0];
    form.nama_pengirim = item.nama_pengirim;
    form.nama_penerima = item.nama_penerima;
    form.kebutuhan_peruntukan = item.kebutuhan_peruntukan;
    // ensure product rules load by setting it on next tick after kat resolves
    setTimeout(() => {
        form.deskripsi_barang = item.deskripsi_barang;
        form.satuan_dus = item.satuan_dus;
    }, 100);
    
    form.is_profit = item.is_profit ? 1 : 0;
    isEditing.value = true;
    editingId.value = item.id;
    modalTitle.value = 'Edit Data Kemasan Keluar';
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    dropdowns.value = { pengirim: false, penerima: false, kategori: false, barang: false };
};

const submitForm = () => {
    if (isEditing.value) {
        form.put(`/kemasan-keluar/${editingId.value}`, { onSuccess: () => closeModal() });
    } else {
        form.post('/kemasan-keluar', { onSuccess: () => closeModal() });
    }
};

const destroyItem = (id) => {
    Swal.fire({
        title: 'Hapus Data?',
        text: 'Data yang dihapus tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Hapus'
    }).then((result) => {
        if (result.isConfirmed) router.delete(`/kemasan-keluar/${id}`);
    });
};

const closeAllDropdowns = (e) => {
    if (!e.target.closest('.relative')) {
        dropdowns.value = { pengirim: false, penerima: false, kategori: false, barang: false };
    }
};
onMounted(() => document.addEventListener('click', closeAllDropdowns));
onUnmounted(() => document.removeEventListener('click', closeAllDropdowns));
</script>

<template>
    <AppLayout>
        <Head title="Kemasan Keluar - Sierra 2025" />

        <div class="mb-6 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-black">Air Kemasan Keluar</h2>
                <p class="text-slate-500 italic">Log pengiriman produk kemasan ke Kebutuhan & Peruntukan</p>
            </div>
        </div>

        <!-- Balance Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="glass-card rounded-3xl p-6 border-l-4 border-green-500">
                <p class="text-xs text-slate-500 uppercase tracking-wider mb-2">Total Profit</p>
                <p class="text-2xl font-black text-green-600">{{ formatRupiah(totalProfit) }}</p>
            </div>
            <div class="glass-card rounded-3xl p-6 border-l-4 border-blue-500">
                <p class="text-xs text-slate-500 uppercase tracking-wider mb-2">Total Non-Profit</p>
                <p class="text-2xl font-black text-blue-600">{{ formatRupiah(totalNonProfit) }}</p>
            </div>
            <div class="glass-card rounded-3xl p-6 border-l-4 border-orange-500">
                <p class="text-xs text-slate-500 uppercase tracking-wider mb-2">Total Keseluruhan</p>
                <p class="text-2xl font-black text-orange-600">{{ formatRupiah(totalProfit + totalNonProfit) }}</p>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-3 mb-6">
            <div class="flex-1 relative">
                <form @submit.prevent="applyFilters" class="w-full relative">
                    <input type="text" v-model="searchStr" placeholder="Ketik untuk mencari... (pengirim, penerima, kebutuhan, barang, tanggal)" class="w-full px-4 lg:px-6 py-4 pl-12 lg:pl-14 text-sm lg:text-base border-2 border-orange-300 rounded-2xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-orange-50/50 shadow-lg transition font-medium">
                    <i class="fas fa-search absolute left-4 lg:left-5 top-1/2 transform -translate-y-1/2 text-orange-500 text-base lg:text-lg"></i>
                    <button v-if="searchStr" @click.prevent="clearSearch" type="button" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-orange-400 hover:text-orange-600 text-lg">
                        <i class="fas fa-times-circle"></i>
                    </button>
                    <button type="submit" class="hidden"></button>
                </form>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
                <button @click="openModalProfit" class="w-full sm:w-auto bg-green-600 text-white px-4 lg:px-6 py-4 rounded-2xl font-bold hover:bg-green-700 shadow-lg shadow-green-100 transition text-sm whitespace-nowrap">
                    <i class="fas fa-chart-line mr-2"></i> Input Profit
                </button>
                <button @click="openModalNonProfit" class="w-full sm:w-auto bg-blue-600 text-white px-4 lg:px-6 py-4 rounded-2xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-100 transition text-sm whitespace-nowrap">
                    <i class="fas fa-hand-holding-heart mr-2"></i> Input Non-Profit
                </button>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="glass-card rounded-3xl p-6 mb-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
                <h3 class="text-lg font-bold text-slate-800">🔧 Filter Lanjutan</h3>
                <div class="flex flex-wrap gap-3">
                    <select v-model="filterKategori" class="px-4 py-3 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-orange-500 outline-none text-sm font-bold shadow-sm">
                        <option value="">Semua Kebutuhan & Peruntukan</option>
                        <option value="Koperasi INTI">Koperasi INTI</option>
                        <option value="Corporate Secretary">Corporate Secretary</option>
                        <option value="Grosir">Grosir</option>
                        <option value="DKM Mesjid INTI">DKM Mesjid INTI</option>
                        <option value="MBIP">MBIP</option>
                        <option value="ITERA">ITERA</option>
                        <option value="Kegiatan seminar kampus UKRI">Kegiatan seminar kampus UKRI</option>
                    </select>
                    <select v-model="filterBarang" class="px-4 py-3 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-orange-500 outline-none text-sm font-bold shadow-sm">
                        <option value="">Semua Barang</option>
                        <option value="Classic Cup 220ml">Classic Cup 220ml</option>
                        <option value="Botol compact 220ml">Botol compact 220ml</option>
                        <option value="Botol premium 350ml">Botol premium 350ml</option>
                        <option value="Classic botol 600ml">Classic botol 600ml</option>
                        <option value="Classic botol 1500ml">Classic botol 1500ml</option>
                    </select>
                    <div class="flex items-center gap-2">
                        <label class="text-sm font-semibold text-slate-600">Tahun:</label>
                        <select v-model="selectedYear" @change="applyFilters" class="px-4 py-3 border border-slate-300 rounded-2xl focus:ring-2 focus:ring-orange-500 text-sm font-bold shadow-sm">
                            <option value="all">Semua Tahun</option>
                            <option v-for="y in years" :key="y" :value="y">{{ y }}</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-2">
                        <label class="text-sm font-semibold text-slate-600">Tampilkan:</label>
                        <select v-model="perPage" @change="applyFilters" class="px-4 py-3 border border-slate-300 rounded-2xl focus:ring-2 focus:ring-orange-500 text-sm font-bold shadow-sm">
                            <option value="20">20</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="all">Semua</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-2">
                <button @click="applyFilters" class="w-full sm:w-auto bg-orange-600 text-white px-4 lg:px-6 py-3 rounded-2xl font-bold hover:bg-orange-700 shadow-lg shadow-orange-100 transition text-sm">
                    <i class="fas fa-search mr-2"></i>Cari
                </button>
                <button v-if="searchStr || selectedYear !== 'all'" @click="resetFilter" class="w-full sm:w-auto bg-slate-200 text-slate-700 px-4 lg:px-6 py-3 rounded-2xl font-bold hover:bg-slate-300 shadow-sm transition text-sm text-center">
                    <i class="fas fa-redo mr-2"></i>Reset Filter
                </button>
            </div>
        </div>

        <div class="space-y-4">
            <template v-for="(items, month) in groupedData" :key="month">
                <div class="glass-card rounded-3xl overflow-hidden shadow-sm">
                    <button @click="toggleMonth(month)" class="w-full p-5 bg-gradient-to-r from-orange-50 to-slate-50 hover:from-orange-100 hover:to-slate-100 transition flex justify-between items-center">
                        <div class="text-left">
                            <h3 class="text-lg font-black text-slate-900">{{ String(month).toUpperCase() }}</h3>
                            <p class="text-sm text-slate-600">{{ items.length }} transaksi</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-slate-600">Total Bulan</p>
                            <p class="text-xl font-black text-orange-700">{{ formatRupiah(getMonthTotal(items)) }}</p>
                        </div>
                    </button>
                    
                    <div v-show="openMonths[month]">
                        <div class="overflow-x-auto">
                            <table class="w-full text-[11px] text-left">
                                <thead class="bg-slate-50 text-slate-500 border-b">
                                    <tr>
                                        <th class="p-5">TANGGAL</th>
                                        <th class="p-5">PENGIRIM</th>
                                        <th class="p-5">PENERIMA</th>
                                        <th class="p-5">KEBUTUHAN & PERUNTUKAN</th>
                                        <th class="p-5">DESKRIPSI BARANG</th>
                                        <th class="p-5 text-center">ISI (Pcs)</th>
                                        <th class="p-5 text-center">SATUAN (DUS)</th>
                                        <th class="p-5">Harga Exc PPN</th>
                                        <th class="p-5">PPN</th>
                                        <th class="p-5 font-bold text-slate-900">Harga Inc PPN</th>
                                        <th class="p-5 text-center">TYPE</th>
                                        <th class="p-5 text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <tr v-for="item in items" :key="item.id" :class="['hover:bg-slate-50 transition', !item.is_profit ? 'bg-blue-50/30' : '']">
                                        <td class="p-5">{{ formatDate(item.tanggal) }}</td>
                                        <td class="p-5 font-medium">{{ item.nama_pengirim }}</td>
                                        <td class="p-5">{{ item.nama_penerima }}</td>
                                        <td class="p-5">{{ item.kebutuhan_peruntukan }}</td>
                                        <td class="p-5 font-bold">{{ item.deskripsi_barang }}</td>
                                        <td class="p-5 text-center">{{ item.isi_pcs }}</td>
                                        <td class="p-5 text-center">{{ item.satuan_dus }}</td>
                                        <td class="p-5 font-mono">{{ formatRupiah(item.harga_exc_ppn) }}</td>
                                        <td class="p-5 font-mono">{{ formatRupiah(item.ppn) }}</td>
                                        <td class="p-5 font-bold text-orange-700">{{ formatRupiah(item.harga_inc_ppn) }}</td>
                                        <td class="p-5 text-center">
                                            <span v-if="item.is_profit" class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-[10px] font-bold">PROFIT</span>
                                            <span v-else class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-[10px] font-bold">NON-PROFIT</span>
                                        </td>
                                        <td class="p-5 text-center whitespace-nowrap">
                                            <button @click="editItem(item)" class="text-orange-600 hover:text-orange-800 mr-2">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button @click="destroyItem(item.id)" class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="bg-orange-50 font-bold text-orange-900 total-row">
                                        <td colspan="9" class="p-5 text-right">TOTAL BULAN {{ String(month).toUpperCase() }}</td>
                                        <td class="p-5 font-mono">{{ formatRupiah(getMonthTotal(items)) }}</td>
                                        <td class="p-5"></td>
                                        <td class="p-5"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </template>
            <div v-if="Object.keys(groupedData).length === 0" class="glass-card rounded-3xl p-8 text-center text-slate-500">
                Data tidak ditemukan
            </div>
        </div>

        <div v-if="data.links && data.links.length > 3" class="mt-6 flex flex-wrap justify-center gap-1">
            <template v-for="(link, key) in data.links" :key="key">
                <div v-if="link.url === null" class="px-3 py-1 bg-gray-100 text-gray-400 border rounded text-sm" v-html="link.label"></div>
                <Link v-else :href="link.url" :class="['px-3 py-1 border rounded text-sm', link.active ? 'bg-orange-600 text-white border-orange-600' : 'bg-white text-gray-700 hover:bg-gray-50']" v-html="link.label" preserve-state preserve-scroll />
            </template>
        </div>

        <!-- Modal Form -->
        <div v-if="isModalOpen" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl p-6 lg:p-8 max-w-2xl w-full mx-auto max-h-[90vh] overflow-y-auto" @click.stop>
                <h3 class="text-2xl font-black mb-6" :class="currentMode === 'profit' ? 'text-green-600' : 'text-blue-600'">{{ modalTitle }}</h3>
                <form @submit.prevent="submitForm">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Tanggal</label>
                            <input type="date" v-model="form.tanggal" required class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none">
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.tanggal">{{ form.errors.tanggal }}</p>
                        </div>
                        
                        <!-- Pengirim -->
                        <div class="relative">
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Nama Pengirim</label>
                            <div @click.stop="toggleDrop('pengirim')" :class="['w-full p-3 border border-slate-200 rounded-xl bg-white cursor-pointer flex justify-between items-center', !form.nama_pengirim ? 'text-slate-400' : 'text-slate-900']">
                                <span>{{ form.nama_pengirim || 'Pilih Pengirim' }}</span>
                                <i class="fas fa-chevron-down text-slate-400"></i>
                            </div>
                            <div v-if="dropdowns.pengirim" class="absolute z-10 w-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto" @click.stop>
                                <div v-for="c in localDropdowns.pengirim" :key="c" class="flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100">
                                    <span @click="selectContact('pengirim', c)" class="flex-1">{{ c }}</span>
                                    <button type="button" @click.stop="deleteContact(c, 'pengirim')" class="text-red-600 hover:text-red-800 ml-2"><i class="fas fa-trash text-xs"></i></button>
                                </div>
                                <div class="p-2 bg-slate-50 flex gap-2">
                                    <input type="text" v-model="newContactName.pengirim" placeholder="+ Tambah baru..." class="flex-1 p-2 text-sm border border-slate-200 rounded-lg" @keypress.enter.prevent="addContact('pengirim')">
                                    <button type="button" @click="addContact('pengirim')" class="px-3 bg-green-600 text-white rounded-lg hover:bg-green-700"><i class="fas fa-plus text-xs"></i></button>
                                </div>
                            </div>
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.nama_pengirim">{{ form.errors.nama_pengirim }}</p>
                        </div>

                        <!-- Penerima -->
                        <div class="relative">
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Nama Penerima</label>
                            <div @click.stop="toggleDrop('penerima')" :class="['w-full p-3 border border-slate-200 rounded-xl bg-white cursor-pointer flex justify-between items-center', !form.nama_penerima ? 'text-slate-400' : 'text-slate-900']">
                                <span>{{ form.nama_penerima || 'Pilih Penerima' }}</span>
                                <i class="fas fa-chevron-down text-slate-400"></i>
                            </div>
                            <div v-if="dropdowns.penerima" class="absolute z-10 w-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto" @click.stop>
                                <div v-for="c in localDropdowns.penerima" :key="c" class="flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100">
                                    <span @click="selectContact('penerima', c)" class="flex-1">{{ c }}</span>
                                    <button type="button" @click.stop="deleteContact(c, 'penerima')" class="text-red-600 hover:text-red-800 ml-2"><i class="fas fa-trash text-xs"></i></button>
                                </div>
                                <div class="p-2 bg-slate-50 flex gap-2">
                                    <input type="text" v-model="newContactName.penerima" placeholder="+ Tambah baru..." class="flex-1 p-2 text-sm border border-slate-200 rounded-lg" @keypress.enter.prevent="addContact('penerima')">
                                    <button type="button" @click="addContact('penerima')" class="px-3 bg-green-600 text-white rounded-lg hover:bg-green-700"><i class="fas fa-plus text-xs"></i></button>
                                </div>
                            </div>
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.nama_penerima">{{ form.errors.nama_penerima }}</p>
                        </div>

                        <!-- Kebutuhan & Peruntukan -->
                        <div class="relative">
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Kebutuhan & Peruntukan</label>
                            <div @click.stop="toggleDrop('kategori')" :class="['w-full p-3 border border-slate-200 rounded-xl bg-white cursor-pointer flex justify-between items-center', !form.kebutuhan_peruntukan ? 'text-slate-400' : 'text-slate-900']">
                                <span>{{ form.kebutuhan_peruntukan || 'Pilih Kebutuhan & Peruntukan' }}</span>
                                <i class="fas fa-chevron-down text-slate-400"></i>
                            </div>
                            <div v-if="dropdowns.kategori" class="absolute z-10 w-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto" @click.stop>
                                <template v-if="currentMode === 'profit'">
                                    <div v-for="c in defaultProfitCategories" :key="c" class="flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100">
                                        <span @click="selectKategori(c)" class="flex-1">{{ c }}</span>
                                    </div>
                                    <div v-for="c in customCategories" :key="c" class="flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100">
                                        <span @click="selectKategori(c)" class="flex-1">{{ c }}</span>
                                        <button type="button" @click.stop="deleteKategori(c)" class="text-red-600 hover:text-red-800 ml-2"><i class="fas fa-trash text-xs"></i></button>
                                    </div>
                                    <div class="p-3 bg-slate-50 border-t border-slate-100">
                                        <p class="text-xs font-bold text-slate-500 uppercase mb-2">Tambah Kebutuhan Baru</p>
                                        <input type="text" v-model="newKategoriName" placeholder="Nama Kebutuhan (mis. Toko A)" class="w-full p-2.5 text-sm border border-slate-200 rounded-xl mb-3 focus:ring-2 focus:ring-green-500 outline-none">
                                        
                                        <div class="flex items-center justify-between mb-3 text-sm">
                                            <span class="text-slate-600 font-medium">Tipe Harga</span>
                                            <button type="button" @click="isCustomPriceMode = !isCustomPriceMode" class="text-green-600 hover:text-green-800 font-bold text-xs">
                                                {{ isCustomPriceMode ? 'Pilih dari Default' : '+ Buat Tipe Harga Baru' }}
                                            </button>
                                        </div>
                                        
                                        <div class="flex gap-2 mb-3" v-if="!isCustomPriceMode">
                                            <select v-model="newKategoriType" class="flex-1 w-full p-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-green-500 outline-none">
                                                <option value="">-- Pilih Tipe Harga Dasar --</option>
                                                <option v-if="!deletedDefaultPriceTypes.includes('harga_inti')" value="harga_inti">Harga Inti</option>
                                                <option v-if="!deletedDefaultPriceTypes.includes('harga_grosir')" value="harga_grosir">Harga Grosir</option>
                                                <option v-if="!deletedDefaultPriceTypes.includes('harga_ecer')" value="harga_ecer">Harga Ecer</option>
                                                <option v-for="(v, k) in customPriceTypesMap" :key="k" :value="k">{{ v.name }}</option>
                                            </select>
                                            <button v-if="newKategoriType && (customPriceTypesMap[newKategoriType] || ['harga_inti', 'harga_grosir', 'harga_ecer'].includes(newKategoriType))" type="button" @click="deletePriceType(newKategoriType)" class="px-3 bg-red-100 text-red-600 rounded-xl hover:bg-red-200 transition" title="Hapus Tipe Harga" style="min-width: 44px;">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        
                                        <div v-else class="mb-4 p-3 bg-white border border-green-200 rounded-xl shadow-sm">
                                            <div class="mb-3">
                                                <label class="text-xs text-slate-500 block mb-1">Nama Tipe Harga Baru</label>
                                                <input type="text" v-model="newCustomPriceTypeName" placeholder="mis. Harga Khusus Agen" class="w-full p-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-green-500 outline-none">
                                            </div>
                                            <div>
                                                <p class="text-xs text-slate-500 block mb-2">Harga per Dus (Exc PPN)</p>
                                                <div class="max-h-48 overflow-y-auto pr-1 grid grid-cols-1 gap-2">
                                                    <div v-for="b in availableProducts" :key="b" class="flex items-center gap-2">
                                                        <span class="text-xs font-medium text-slate-700 truncate w-1/2 p-1.5 bg-slate-50 rounded" :title="b">{{ b }}</span>
                                                        <div class="relative w-1/2">
                                                            <span class="absolute left-2 top-1 text-xs text-slate-400">Rp</span>
                                                            <input type="number" v-model="newCustomPriceTypePrices[b]" placeholder="0" class="w-full py-1 pl-6 pr-2 text-xs border border-slate-200 rounded focus:ring-1 focus:ring-green-500 outline-none">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <button type="button" @click="addKategori()" class="w-full px-4 py-2.5 bg-green-600 text-white font-bold rounded-xl hover:bg-green-700 transition shadow-sm">
                                            Simpan Kebutuhan
                                        </button>
                                    </div>
                                </template>
                                <template v-else>
                                    <div v-for="c in nonProfitCategories" :key="c" class="flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100">
                                        <span @click="selectKategori(c)" class="flex-1">{{ c }}</span>
                                    </div>
                                    <div v-for="c in customCategories" :key="c" class="flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100">
                                        <span @click="selectKategori(c)" class="flex-1">{{ c }}</span>
                                        <button type="button" @click.stop="deleteKategori(c)" class="text-red-600 hover:text-red-800 ml-2"><i class="fas fa-trash text-xs"></i></button>
                                    </div>
                                    <div class="p-3 bg-slate-50 border-t border-slate-100">
                                        <p class="text-xs font-bold text-slate-500 uppercase mb-2">Tambah Kebutuhan Baru</p>
                                        <input type="text" v-model="newKategoriName" placeholder="Nama Kebutuhan (mis. Yayasan XYZ)" class="w-full p-2.5 text-sm border border-slate-200 rounded-xl mb-3 focus:ring-2 focus:ring-orange-500 outline-none">
                                        
                                        <div class="flex items-center justify-between mb-3 text-sm">
                                            <span class="text-slate-600 font-medium">Tipe Harga</span>
                                            <button type="button" @click="isCustomPriceMode = !isCustomPriceMode" class="text-orange-600 hover:text-orange-800 font-bold text-xs">
                                                {{ isCustomPriceMode ? 'Pilih dari Default' : '+ Buat Tipe Harga Baru' }}
                                            </button>
                                        </div>
                                        
                                        <div class="flex gap-2 mb-3" v-if="!isCustomPriceMode">
                                            <select v-model="newKategoriType" class="flex-1 w-full p-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none">
                                                <option value="">-- Pilih Tipe Harga Dasar --</option>
                                                <option v-if="!deletedDefaultPriceTypes.includes('harga_inti')" value="harga_inti">Harga Inti</option>
                                                <option v-if="!deletedDefaultPriceTypes.includes('harga_grosir')" value="harga_grosir">Harga Grosir</option>
                                                <option v-if="!deletedDefaultPriceTypes.includes('harga_ecer')" value="harga_ecer">Harga Ecer</option>
                                                <option v-for="(v, k) in customPriceTypesMap" :key="k" :value="k">{{ v.name }}</option>
                                            </select>
                                            <button v-if="newKategoriType && (customPriceTypesMap[newKategoriType] || ['harga_inti', 'harga_grosir', 'harga_ecer'].includes(newKategoriType))" type="button" @click="deletePriceType(newKategoriType)" class="px-3 bg-red-100 text-red-600 rounded-xl hover:bg-red-200 transition" title="Hapus Tipe Harga" style="min-width: 44px;">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        
                                        <div v-else class="mb-4 p-3 bg-white border border-orange-200 rounded-xl shadow-sm">
                                            <div class="mb-3">
                                                <label class="text-xs text-slate-500 block mb-1">Nama Tipe Harga Baru</label>
                                                <input type="text" v-model="newCustomPriceTypeName" placeholder="mis. Harga Khusus Agen" class="w-full p-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-orange-500 outline-none">
                                            </div>
                                            <div>
                                                <p class="text-xs text-slate-500 block mb-2">Harga per Dus (Exc PPN)</p>
                                                <div class="max-h-48 overflow-y-auto pr-1 grid grid-cols-1 gap-2">
                                                    <div v-for="b in availableProducts" :key="b" class="flex items-center gap-2">
                                                        <span class="text-xs font-medium text-slate-700 truncate w-1/2 p-1.5 bg-slate-50 rounded" :title="b">{{ b }}</span>
                                                        <div class="relative w-1/2">
                                                            <span class="absolute left-2 top-1 text-xs text-slate-400">Rp</span>
                                                            <input type="number" v-model="newCustomPriceTypePrices[b]" placeholder="0" class="w-full py-1 pl-6 pr-2 text-xs border border-slate-200 rounded focus:ring-1 focus:ring-orange-500 outline-none">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <button type="button" @click="addKategori()" class="w-full px-4 py-2.5 bg-orange-600 text-white font-bold rounded-xl hover:bg-orange-700 transition shadow-sm">
                                            Tambah Kebutuhan
                                        </button>
                                    </div>
                                </template>
                            </div>
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.kebutuhan_peruntukan">{{ form.errors.kebutuhan_peruntukan }}</p>
                        </div>

                        <!-- Barang -->
                        <div class="col-span-2 relative">
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Deskripsi Barang</label>
                            <div @click.stop="toggleDrop('barang')" :class="['w-full p-3 border border-slate-200 rounded-xl bg-white cursor-pointer flex justify-between items-center', !form.deskripsi_barang ? 'text-slate-400' : 'text-slate-900']">
                                <span>{{ form.deskripsi_barang || 'Pilih Barang' }}</span>
                                <i class="fas fa-chevron-down text-slate-400"></i>
                            </div>
                            <div v-if="dropdowns.barang" class="absolute z-10 w-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto" @click.stop>
                                <template v-if="availableProducts.length > 0">
                                    <div v-for="b in availableProducts.filter(p => !Object.keys(customKemasanItems).includes(p))" :key="b" class="p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100" @click="selectBarang(b)">
                                        {{ b }}
                                    </div>
                                    <div v-for="b in Object.keys(customKemasanItems)" :key="b" class="flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100">
                                        <span @click="selectBarang(b)" class="flex-1">{{ b }}</span>
                                        <button type="button" @click.stop="deleteBarang(b)" class="text-red-600 hover:text-red-800 ml-2"><i class="fas fa-trash text-xs"></i></button>
                                    </div>
                                </template>
                                <div v-if="availableProducts.length === 0" class="p-3 text-slate-400 italic">Pilih Kebutuhan & Peruntukan terlebih dahulu untuk melihat barang default!</div>
                                <div class="p-2 bg-slate-50 border-t border-slate-100">
                                    <input type="text" v-model="newBarang.nama" placeholder="+ Nama Barang baru..." class="w-full p-2 text-sm border border-slate-200 rounded-lg mb-2">
                                    <div class="flex gap-2 mb-2">
                                        <input type="number" v-model="newBarang.isi" placeholder="Isi Pcs" class="w-1/3 p-2 text-sm border border-slate-200 rounded-lg">
                                        <input type="number" v-model="newBarang.harga" placeholder="Harga Jual per Dus Exc PPN" class="w-2/3 p-2 text-sm border border-slate-200 rounded-lg">
                                    </div>
                                    <button type="button" @click="addBarang()" class="w-full px-3 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700">
                                        <i class="fas fa-plus text-xs mr-1"></i> Tambah Barang
                                    </button>
                                </div>
                            </div>
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.deskripsi_barang">{{ form.errors.deskripsi_barang }}</p>
                        </div>
                        
                        <div>
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Isi (Pcs)</label>
                            <div class="w-full p-3 border border-slate-200 rounded-xl bg-slate-50 font-bold text-slate-700">{{ form.isi_pcs || '-' }}</div>
                        </div>
                        
                        <div>
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Satuan (Dus)</label>
                            <input type="number" v-model="form.satuan_dus" required min="1" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none">
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.satuan_dus">{{ form.errors.satuan_dus }}</p>
                        </div>
                    </div>

                    <div class="mt-6 p-4 bg-orange-50 rounded-xl">
                        <p class="text-sm font-bold text-slate-700 mb-2">Perhitungan Otomatis (PPN 11%)</p>
                        <div class="grid grid-cols-3 gap-4 text-sm">
                            <div>
                                <span class="text-slate-600">Harga Exc PPN:</span>
                                <p class="font-bold text-orange-700">{{ formatRupiah(calculatedPrices.totalExc) }}</p>
                            </div>
                            <div>
                                <span class="text-slate-600">PPN:</span>
                                <p class="font-bold text-orange-700">{{ formatRupiah(calculatedPrices.ppn) }}</p>
                            </div>
                            <div>
                                <span class="text-slate-600">Harga Inc PPN:</span>
                                <p class="font-bold text-orange-700">{{ formatRupiah(calculatedPrices.totalInc) }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 mt-6">
                        <button type="button" @click="closeModal" class="flex-1 bg-slate-200 text-slate-700 py-3 rounded-xl font-bold hover:bg-slate-300 transition text-center border-0 cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" :disabled="form.processing || !form.deskripsi_barang" :class="['flex-1 text-white py-3 rounded-xl font-bold transition text-center border-0 cursor-pointer disabled:opacity-50', currentMode === 'profit' ? 'bg-green-600 hover:bg-green-700' : 'bg-blue-600 hover:bg-blue-700']">
                            {{ form.processing ? 'Menyimpan...' : 'Simpan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>

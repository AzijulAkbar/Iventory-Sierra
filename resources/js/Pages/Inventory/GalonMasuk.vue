<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';
import Swal from 'sweetalert2';
import axios from 'axios';

const props = defineProps({
    data: Object,
    years: Array,
    year: [String, Number],
    pengirimList: Array,
    penerimaList: Array,
    kebutuhanList: Array
});

// Search and Filter State
const searchStr = ref(new URLSearchParams(window.location.search).get('search') || '');
const selectedYear = ref(props.year || 'all');
const perPage = ref(new URLSearchParams(window.location.search).get('per_page') || '20');
const filterKategori = ref('');

// Extract unique categories (locations/kebutuhan) from table rows
const defaultProfitCategories = ['Koperasi INTI', 'Corporate Secretary', 'Grosir'];
const customCategories = ref([]);
const categoryPriceTypes = ref({});

const customGalonItems = ref({});
const customPriceTypesMap = ref({});
const deletedDefaultPriceTypes = ref([]);

onMounted(() => {
    try {
        customCategories.value = JSON.parse(localStorage.getItem('customProfitCategories') || '[]');
        categoryPriceTypes.value = JSON.parse(localStorage.getItem('categoryPriceTypes') || '{}');
        customGalonItems.value = JSON.parse(localStorage.getItem('customGalonItems') || '{}');
        customPriceTypesMap.value = JSON.parse(localStorage.getItem('customPriceTypesMap') || '{}');
        deletedDefaultPriceTypes.value = JSON.parse(localStorage.getItem('deletedDefaultPriceTypes') || '[]');
    } catch (e) {}
    document.addEventListener('click', closeAllDropdowns);
});

const profitPrices = {
    'Koperasi INTI': { 'Air Galon 19Lt': 19000 },
    'Corporate Secretary': { 'Air Galon 19Lt': 19000 },
    'Grosir': { 'Air Galon 19Lt': 19000 }
};

const hargaInti = { 'Air Galon 19Lt': 19000 };
const hargaGrosir = { 'Air Galon 19Lt': 19000 };
const hargaEcer = { 'Air Galon 19Lt': 20000 };

const customPricesLessThan5 = hargaEcer;
const customPricesMoreThan5 = hargaGrosir;

const availableLocations = computed(() => {
    return [...defaultProfitCategories, ...customCategories.value];
});

const filterBarang = ref('');

const applyFilters = () => {
    let query = {};
    if (searchStr.value) query.search = searchStr.value;
    query.year = selectedYear.value;
    if (perPage.value !== '20') query.per_page = perPage.value;
    
    router.get('/galon-masuk', query, { preserveState: true, preserveScroll: true });
};

const clearSearch = () => {
    searchStr.value = '';
    applyFilters();
};

const resetFilter = () => {
    searchStr.value = '';
    selectedYear.value = 'all';
    perPage.value = '20';
    filterKategori.value = '';
    filterBarang.value = '';
    applyFilters();
};

// Grouping logic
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
const formatRupiah = (val) => 'Rp. ' + (val || 0).toLocaleString('id-ID');
const formatDate = (dateString) => {
    if(!dateString) return '';
    const date = new Date(dateString);
    return `${String(date.getDate()).padStart(2, '0')}-${String(date.getMonth() + 1).padStart(2, '0')}-${date.getFullYear()}`;
};

const curMonthName = new Date().toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
const currentMonthFilterFormat = new Date().toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });

const totalBulanIni = computed(() => {
    let total = 0;
    const items = props.data.data || props.data;
    items.forEach(item => {
        const date = new Date(item.tanggal);
        const mY = date.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
        // matching by text might differ, simpler is checking month and year
        if (date.getMonth() === new Date().getMonth() && date.getFullYear() === new Date().getFullYear()) {
            total += parseFloat(item.harga_inc_ppn || 0);
        }
    });
    return total;
});

// Modal & Form State
const isModalOpen = ref(false);
const isEditing = ref(false);
const editingId = ref(null);

const form = useForm({
    tanggal: '',
    nama_pengirim: '',
    nama_penerima: '',
    kebutuhan_peruntukan: '',
    deskripsi_barang: 'Air Galon 19Lt',
    satuan_galon: 1
});

const calculatedPrice = computed(() => {
    const barang = form.deskripsi_barang;
    const satuan = parseInt(form.satuan_galon) || 0;
    const kategori = form.kebutuhan_peruntukan;
    
    if (barang && satuan > 0) {
        let basePrice = 19000;
        
        if (customGalonItems.value[barang]) {
            basePrice = customGalonItems.value[barang].harga;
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
        
        const hargaExc = basePrice * satuan;
        const ppn = Math.round(hargaExc * 0.11);
        const totalInc = hargaExc + ppn;
        return { hargaExc, ppn, totalInc };
    }
    return { hargaExc: 0, ppn: 0, totalInc: 0 };
});

const defaultContactDropdowns = { pengirim: false, penerima: false, kategori: false, barang: false };
const dropdowns = ref({ ...defaultContactDropdowns });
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
const newBarang = ref({ nama: '', harga: '' });

const toggleDrop = (type) => {
    const currentState = dropdowns.value[type];
    dropdowns.value = { ...defaultContactDropdowns };
    dropdowns.value[type] = !currentState;
};

const selectContact = (type, val) => {
    if (type === 'barang') {
        form.deskripsi_barang = val;
    } else {
        form[`nama_${type}`] = val;
    }
    dropdowns.value[type] = false;
};

const selectKategori = (val) => {
    form.kebutuhan_peruntukan = val;
    dropdowns.value.kategori = false;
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
        
        const pricesToSave = {
            'Air Galon 19Lt': parseFloat(newCustomPriceTypePrices.value['Air Galon 19Lt']) || 0
        };
        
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
    if (confirm(`Hapus ${kat}?`)) {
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

const addBarang = () => {
    const nm = newBarang.value.nama.trim();
    const hrg = parseFloat(newBarang.value.harga);
    
    if (!nm || isNaN(hrg)) return alert('Harap isi Nama Barang dan Harga valid!');
    if (nm === 'Air Galon 19Lt' || customGalonItems.value[nm]) return alert('Barang sudah ada!');
    
    customGalonItems.value[nm] = { harga: hrg };
    localStorage.setItem('customGalonItems', JSON.stringify(customGalonItems.value));
    
    selectContact('barang', nm);
    newBarang.value = { nama: '', harga: '' };
};

const deleteBarang = (nm) => {
    if (confirm(`Hapus barang ${nm}?`)) {
        delete customGalonItems.value[nm];
        localStorage.setItem('customGalonItems', JSON.stringify(customGalonItems.value));
        if (form.deskripsi_barang === nm) form.deskripsi_barang = '';
    }
};

const addContact = async (type) => {
    const name = newContactName.value[type].trim();
    if (!name) return alert('Nama tidak boleh kosong');
    try {
        const response = await axios.post('/api/contacts', { name, type, category: 'galon_masuk' });
        if (response.data.success) {
            localDropdowns.value[type].push(name);
            selectContact(type, name);
            newContactName.value[type] = '';
        } else {
            alert('Gagal menambahkan data');
        }
    } catch(e) {
        alert('Error');
    }
};

const deleteContact = async (name, type) => {
    if (confirm(`Hapus ${name}?`)) {
        try {
            const resp = await axios.delete(`/api/contacts/${encodeURIComponent(name)}/${type}/galon_masuk`);
            if (resp.data.success) {
                localDropdowns.value[type] = localDropdowns.value[type].filter(i => i !== name);
                if (type === 'kebutuhan' && form.kebutuhan_peruntukan === name) form.kebutuhan_peruntukan = '';
                else if (form[`nama_${type}`] === name) form[`nama_${type}`] = '';
            }
        } catch(e) {}
    }
};

const openModal = () => {
    form.reset();
    form.clearErrors();
    form.deskripsi_barang = 'Air Galon 19Lt';
    form.satuan_galon = 1;
    isEditing.value = false;
    isModalOpen.value = true;
};

const editItem = (item) => {
    form.reset();
    form.clearErrors();
    form.tanggal = item.tanggal.split('T')[0];
    form.nama_pengirim = item.nama_pengirim || '';
    form.nama_penerima = item.nama_penerima;
    form.kebutuhan_peruntukan = item.kebutuhan_peruntukan;
    form.deskripsi_barang = item.deskripsi_barang;
    form.satuan_galon = item.satuan_galon;
    
    isEditing.value = true;
    editingId.value = item.id;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    dropdowns.value = { ...defaultContactDropdowns };
};

const submitForm = () => {
    if (isEditing.value) {
        form.put(`/galon-masuk/${editingId.value}`, { onSuccess: () => closeModal() });
    } else {
        form.post('/galon-masuk', { onSuccess: () => closeModal() });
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
        if (result.isConfirmed) router.delete(`/galon-masuk/${id}`);
    });
};

const closeAllDropdowns = (e) => {
    if (!e.target.closest('.relative')) {
        dropdowns.value = { ...defaultContactDropdowns };
    }
};
onUnmounted(() => document.removeEventListener('click', closeAllDropdowns));
</script>

<template>
    <AppLayout>
        <Head title="Galon Masuk - Sierra 2025" />

        <div class="mb-6">
            <h2 class="text-2xl font-black">Air Galon Masuk 19Lt</h2>
            <p class="text-slate-500 italic">Penerimaan stok air galon 19Lt</p>
        </div>

        <div class="glass-card rounded-3xl p-6 border-l-4 border-blue-500 mb-6">
            <p class="text-xs text-slate-500 uppercase tracking-wider mb-2">Total Bulan {{ curMonthName }}</p>
            <p class="text-3xl font-black text-blue-600">{{ formatRupiah(totalBulanIni) }}</p>
        </div>

        <div class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-3 mb-6">
            <div class="flex-1 relative">
                <form @submit.prevent="applyFilters" class="w-full relative">
                    <input type="text" v-model="searchStr" placeholder="Ketik untuk mencari... (pengirim, penerima, customer, barang, tanggal)" class="w-full px-4 lg:px-6 py-4 pl-12 lg:pl-14 text-sm lg:text-base border-2 border-blue-300 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-blue-50/50 shadow-lg transition font-medium">
                    <i class="fas fa-search absolute left-4 lg:left-5 top-1/2 transform -translate-y-1/2 text-blue-500 text-base lg:text-lg"></i>
                    <button v-if="searchStr" @click.prevent="clearSearch" type="button" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-blue-400 hover:text-blue-600 text-lg">
                        <i class="fas fa-times-circle"></i>
                    </button>
                    <button type="submit" class="hidden"></button>
                </form>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
                <a :href="'/export/galon-masuk?year=' + selectedYear" target="_blank" class="w-full sm:w-auto text-center bg-green-600 text-white px-4 lg:px-6 py-4 rounded-2xl font-bold hover:bg-green-700 shadow-lg shadow-green-200 transition text-sm whitespace-nowrap">
                    <i class="fas fa-file-excel mr-2"></i> Download Excel
                </a>
                <button @click="openModal" class="w-full sm:w-auto bg-blue-600 text-white px-4 lg:px-6 py-4 rounded-2xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 transition text-sm whitespace-nowrap">
                    <i class="fas fa-plus mr-2"></i> Input Masuk
                </button>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="glass-card rounded-3xl p-6 mb-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
                <h3 class="text-lg font-bold text-slate-800">🔧 Filter Lanjutan</h3>
                <div class="flex flex-wrap gap-3">
                    <select v-model="filterKategori" class="px-4 py-3 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none text-sm font-bold shadow-sm">
                        <option value="">Semua Customer</option>
                        <option v-for="loc in availableLocations" :key="loc" :value="loc">{{ loc }}</option>
                    </select>
                    <select v-model="filterBarang" class="px-4 py-3 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none text-sm font-bold shadow-sm">
                        <option value="">Semua Barang</option>
                        <option value="Air Galon 19Lt">Air Galon 19Lt</option>
                    </select>
                    <div class="flex items-center gap-2">
                        <label class="text-sm font-semibold text-slate-600">Tahun:</label>
                        <select v-model="selectedYear" @change="applyFilters" class="px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 text-sm font-medium">
                            <option value="all">Semua Tahun</option>
                            <option v-for="y in years" :key="y" :value="y">{{ y }}</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-2">
                        <label class="text-sm font-semibold text-slate-600">Tampilkan:</label>
                        <select v-model="perPage" @change="applyFilters" class="px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 text-sm font-medium">
                            <option value="20">20</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="all">Semua</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-2">
                <button @click="applyFilters" class="w-full sm:w-auto bg-blue-600 text-white px-4 lg:px-6 py-3 rounded-2xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-100 transition text-sm">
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
                    <button @click="toggleMonth(month)" class="w-full p-5 bg-gradient-to-r from-blue-50 to-slate-50 hover:from-blue-100 hover:to-slate-100 transition flex justify-between items-center">
                        <div class="text-left">
                            <h3 class="text-lg font-black text-slate-900">{{ String(month).toUpperCase() }}</h3>
                            <p class="text-sm text-slate-600">{{ items.length }} transaksi</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-slate-600">Total Bulan</p>
                            <p class="text-xl font-black text-blue-700">{{ formatRupiah(getMonthTotal(items)) }}</p>
                        </div>
                    </button>
                    
                    <div v-show="openMonths[month]">
                        <div class="overflow-x-auto">
                            <table class="w-full text-[11px] text-left">
                                <thead class="bg-slate-50 text-slate-500 border-b">
                                    <tr>
                                        <th class="p-5">TANGGAL</th>
                                        <th class="p-5">NAMA PENGIRIM</th>
                                        <th class="p-5">NAMA PENERIMA</th>
                                        <th class="p-5">CUSTOMER</th>
                                        <th class="p-5">DESKRIPSI BARANG</th>
                                        <th class="p-5 text-center">SATUAN (Galon)</th>
                                        <th class="p-5">Harga</th>
                                        <th class="p-5">PPN</th>
                                        <th class="p-5 font-bold text-slate-900">Harga Inc PPN</th>
                                        <th class="p-5 text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <tr v-for="item in items" :key="item.id" class="hover:bg-slate-50 transition">
                                        <td class="p-5">{{ formatDate(item.tanggal) }}</td>
                                        <td class="p-5 font-medium">{{ item.nama_pengirim || '-' }}</td>
                                        <td class="p-5">{{ item.nama_penerima }}</td>
                                        <td class="p-5">{{ item.kebutuhan_peruntukan }}</td>
                                        <td class="p-5 font-bold">{{ item.deskripsi_barang }}</td>
                                        <td class="p-5 text-center">{{ item.satuan_galon }}</td>
                                        <td class="p-5 font-mono">{{ formatRupiah(item.harga_exc_ppn || item.harga) }}</td>
                                        <td class="p-5 font-mono">{{ formatRupiah(item.ppn) }}</td>
                                        <td class="p-5 font-bold text-blue-700">{{ formatRupiah(item.harga_inc_ppn) }}</td>
                                        <td class="p-5 text-center whitespace-nowrap">
                                            <button @click="editItem(item)" class="text-blue-600 hover:text-blue-800 mr-2">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button @click="destroyItem(item.id)" class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="bg-blue-50 font-bold text-blue-900 total-row">
                                        <td colspan="8" class="p-5 text-right">TOTAL BULAN {{ String(month).toUpperCase() }}</td>
                                        <td class="p-5 font-mono">{{ formatRupiah(getMonthTotal(items)) }}</td>
                                        <td></td>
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
                <Link v-else :href="link.url" :class="['px-3 py-1 border rounded text-sm', link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-700 hover:bg-gray-50']" v-html="link.label" preserve-state preserve-scroll />
            </template>
        </div>

        <!-- Modal Form -->
        <div v-if="isModalOpen" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl p-6 lg:p-8 max-w-2xl w-full mx-auto max-h-[90vh] overflow-y-auto" @click.stop>
                <h3 class="text-2xl font-black mb-6">{{ isEditing ? 'Edit Data Galon Masuk' : 'Tambah Data Galon Masuk' }}</h3>
                <form @submit.prevent="submitForm">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Tanggal</label>
                            <input type="date" v-model="form.tanggal" required class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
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
                                    <button type="button" @click="addContact('pengirim')" class="px-3 bg-blue-700 text-white rounded-lg hover:bg-green-700"><i class="fas fa-plus text-xs"></i></button>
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
                                    <button type="button" @click="addContact('penerima')" class="px-3 bg-blue-700 text-white rounded-lg hover:bg-green-700"><i class="fas fa-plus text-xs"></i></button>
                                </div>
                            </div>
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.nama_penerima">{{ form.errors.nama_penerima }}</p>
                        </div>

                        <!-- Customer -->
                        <div class="relative">
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Customer</label>
                            <div @click.stop="toggleDrop('kategori')" :class="['w-full p-3 border border-slate-200 rounded-xl bg-white cursor-pointer flex justify-between items-center', !form.kebutuhan_peruntukan ? 'text-slate-400' : 'text-slate-900']">
                                <span>{{ form.kebutuhan_peruntukan || 'Pilih Customer' }}</span>
                                <i class="fas fa-chevron-down text-slate-400"></i>
                            </div>
                            <div v-if="dropdowns.kategori" class="absolute z-10 w-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto" @click.stop>
                                <div v-for="c in defaultProfitCategories" :key="c" class="flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100">
                                    <span @click="selectKategori(c)" class="flex-1">{{ c }}</span>
                                </div>
                                <div v-for="c in customCategories" :key="c" class="flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100">
                                    <span @click="selectKategori(c)" class="flex-1">{{ c }}</span>
                                    <button type="button" @click.stop="deleteKategori(c)" class="text-red-600 hover:text-red-800 ml-2"><i class="fas fa-trash text-xs"></i></button>
                                </div>
                                <div class="p-3 bg-slate-50 border-t border-slate-100">
                                    <p class="text-xs font-bold text-slate-500 uppercase mb-2">Tambah Customer Baru</p>
                                    <input type="text" v-model="newKategoriName" placeholder="Nama Customer (mis. Toko A)" class="w-full p-2.5 text-sm border border-slate-200 rounded-xl mb-3 focus:ring-2 focus:ring-blue-500 outline-none">
                                    
                                    <div class="flex items-center justify-between mb-3 text-sm">
                                        <span class="text-slate-600 font-medium">Tipe Harga</span>
                                        <button type="button" @click="isCustomPriceMode = !isCustomPriceMode" class="text-blue-600 hover:text-blue-800 font-bold text-xs">
                                            {{ isCustomPriceMode ? 'Pilih dari Default' : '+ Buat Tipe Harga Baru' }}
                                        </button>
                                    </div>
                                    
                                    <div class="flex gap-2 mb-3" v-if="!isCustomPriceMode">
                                        <select v-model="newKategoriType" class="flex-1 w-full p-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                                            <option value="">-- Pilih Tipe Harga --</option>
                                            <option v-if="!deletedDefaultPriceTypes.includes('harga_inti')" value="harga_inti">Harga Inti (Rp 19.000)</option>
                                            <option v-if="!deletedDefaultPriceTypes.includes('harga_grosir')" value="harga_grosir">Harga Grosir (Rp 19.000)</option>
                                            <option v-if="!deletedDefaultPriceTypes.includes('harga_ecer')" value="harga_ecer">Harga Ecer (Rp 20.000)</option>
                                            <option v-for="(v, k) in customPriceTypesMap" :key="k" :value="k">
                                                {{ v.name }} (Rp {{ new Intl.NumberFormat('id-ID').format(v.prices['Air Galon 19Lt'] || 0) }})
                                            </option>
                                        </select>
                                        <button v-if="newKategoriType && (customPriceTypesMap[newKategoriType] || ['harga_inti', 'harga_grosir', 'harga_ecer'].includes(newKategoriType))" type="button" @click="deletePriceType(newKategoriType)" class="px-3 bg-red-100 text-red-600 rounded-xl hover:bg-red-200 transition" title="Hapus Tipe Harga" style="min-width: 44px;">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    
                                    <div v-else class="mb-4 p-3 bg-white border border-blue-200 rounded-xl shadow-sm">
                                        <div class="mb-3">
                                            <label class="text-xs text-slate-500 block mb-1">Nama Tipe Harga Baru</label>
                                            <input type="text" v-model="newCustomPriceTypeName" placeholder="mis. Harga Khusus Agen" class="w-full p-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                                        </div>
                                        <div>
                                            <label class="text-xs text-slate-500 block mb-1">Harga per Galon (Exc PPN)</label>
                                            <div class="flex items-center gap-2">
                                                <span class="text-sm font-medium text-slate-700 whitespace-nowrap bg-slate-100 p-2 rounded-lg">Air Galon 19Lt</span>
                                                <div class="relative w-full">
                                                    <span class="absolute left-3 top-2 text-sm text-slate-400">Rp</span>
                                                    <input type="number" v-model="newCustomPriceTypePrices['Air Galon 19Lt']" placeholder="0" class="w-full py-2 pl-8 pr-3 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <button type="button" @click="addKategori()" class="w-full px-4 py-2.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition shadow-sm">
                                        {{ isCustomPriceMode ? 'Simpan Customer & Harga Baru' : 'Tambah Customer' }}
                                    </button>
                                </div>
                            </div>
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.kebutuhan_peruntukan">{{ form.errors.kebutuhan_peruntukan }}</p>
                        </div>
                        
                        <div class="col-span-1 md:col-span-2 relative">
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Deskripsi Barang</label>
                            <div @click.stop="toggleDrop('barang')" :class="['w-full p-3 border border-slate-200 rounded-xl bg-white cursor-pointer flex justify-between items-center', !form.deskripsi_barang ? 'text-slate-400' : 'text-slate-900']">
                                <span>{{ form.deskripsi_barang || 'Pilih Barang' }}</span>
                                <i class="fas fa-chevron-down text-slate-400"></i>
                            </div>
                            <div v-if="dropdowns.barang" class="absolute z-10 w-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto" @click.stop>
                                <div class="p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100" @click="selectContact('barang', 'Air Galon 19Lt')">
                                    Air Galon 19Lt
                                </div>
                                <div v-for="b in Object.keys(customGalonItems)" :key="b" class="flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100">
                                    <span @click="selectContact('barang', b)" class="flex-1">{{ b }}</span>
                                    <button type="button" @click.stop="deleteBarang(b)" class="text-red-600 hover:text-red-800 ml-2"><i class="fas fa-trash text-xs"></i></button>
                                </div>
                                <div class="p-2 bg-slate-50 border-t border-slate-100">
                                    <input type="text" v-model="newBarang.nama" placeholder="+ Nama Barang baru..." class="w-full p-2 text-sm border border-slate-200 rounded-lg mb-2">
                                    <input type="number" v-model="newBarang.harga" placeholder="Harga Dasar Exc PPN" class="w-full p-2 text-sm border border-slate-200 rounded-lg mb-2">
                                    <button type="button" @click="addBarang()" class="w-full px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                        <i class="fas fa-plus text-xs mr-1"></i> Tambah Barang
                                    </button>
                                </div>
                            </div>
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.deskripsi_barang">{{ form.errors.deskripsi_barang }}</p>
                        </div>
                        
                        <div class="col-span-1 md:col-span-2">
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Satuan (Galon)</label>
                            <input type="number" v-model="form.satuan_galon" required min="1" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.satuan_galon">{{ form.errors.satuan_galon }}</p>
                        </div>
                    </div>

                    <div class="mt-6 p-4 bg-blue-50 rounded-xl">
                        <p class="text-sm font-bold text-slate-700 mb-2">Perhitungan Otomatis (PPN 11%)</p>
                        <div class="grid grid-cols-3 gap-4 text-sm">
                            <div>
                                <span class="text-slate-600">Harga Exc PPN:</span>
                                <p class="font-bold text-blue-700">{{ formatRupiah(calculatedPrice.hargaExc) }}</p>
                            </div>
                            <div>
                                <span class="text-slate-600">PPN:</span>
                                <p class="font-bold text-blue-700">{{ formatRupiah(calculatedPrice.ppn) }}</p>
                            </div>
                            <div>
                                <span class="text-slate-600">Harga Inc PPN:</span>
                                <p class="font-bold text-blue-700">{{ formatRupiah(calculatedPrice.totalInc) }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 mt-6">
                        <button type="button" @click="closeModal" class="flex-1 bg-slate-200 text-slate-700 py-3 rounded-xl font-bold hover:bg-slate-300 transition border-0 cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" :disabled="form.processing" class="flex-1 bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700 transition disabled:opacity-50 border-0 cursor-pointer">
                            {{ form.processing ? 'Menyimpan...' : 'Simpan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>

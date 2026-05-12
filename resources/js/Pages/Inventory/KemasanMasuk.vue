<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';
import Swal from 'sweetalert2';
import axios from 'axios';

const props = defineProps({
    data: Object,
    pengirimList: Array,
    penerimaList: Array,
    kebutuhanList: Array,
    years: Array,
    year: [String, Number],
    dropdownOptions: Object,
    products: Array
});

const defaultProfitCategories = ['Rumah Tangga', 'Warkop', 'Toko', 'Grosir', 'Kantor', 'Pabrik'];

// Search and Filter State
const searchStr = ref(new URLSearchParams(window.location.search).get('search') || '');
const selectedYear = ref(props.year || 'all');
const perPage = ref(new URLSearchParams(window.location.search).get('per_page') || '20');

// Local Table Filters
const filterKategori = ref('');
const filterBarang = ref('');

const applyFilters = () => {
    let query = {};
    if (searchStr.value) query.search = searchStr.value;
    query.year = selectedYear.value;
    if (perPage.value !== '20') query.per_page = perPage.value;
    
    router.get('/kemasan-masuk', query, { preserveState: true, preserveScroll: true });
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
    // Accordion logic
    Object.keys(openMonths.value).forEach(m => {
        if (m !== month) openMonths.value[m] = false;
    });
    openMonths.value[month] = !openMonths.value[month];
};

const getMonthTotal = (items) => {
    return items.reduce((sum, item) => sum + parseFloat(item.harga_inc_ppn || 0), 0);
};

const totalKeseluruhan = computed(() => {
    const items = props.data.data || props.data;
    return items.reduce((sum, item) => sum + parseFloat(item.harga_inc_ppn || 0), 0);
});

// Modal & Form State
const isModalOpen = ref(false);
const modalTitle = ref('Tambah Data Kemasan Masuk');
const isEditing = ref(false);
const editingId = ref(null);

const form = useForm({
    tanggal: '',
    nama_pengirim: '',
    nama_penerima: '',
    kebutuhan_peruntukan: '',
    deskripsi_barang: '',
    isi_pcs: '',
    satuan_dus: '',
    harga_exc_ppn: 0,
    ppn: 0,
    harga_inc_ppn: 0
});

// The custom kemasan items are kept for backward compatibility if user added them
const customKemasanItems = ref({});
const categoryPriceTypes = ref({});
const customCategories = ref([]);
const customPriceTypesMap = ref({});
const deletedDefaultPriceTypes = ref([]);

onMounted(() => {
    try {
        customKemasanItems.value = JSON.parse(localStorage.getItem('customKemasanItems') || '{}');
        customPriceTypesMap.value = JSON.parse(localStorage.getItem('customPriceTypesMap') || '{}');
        deletedDefaultPriceTypes.value = JSON.parse(localStorage.getItem('deletedDefaultPriceTypes') || '[]');
        customCategories.value = JSON.parse(localStorage.getItem('customProfitCategories') || '[]');
        categoryPriceTypes.value = JSON.parse(localStorage.getItem('categoryPriceTypes') || '{}');
    } catch(e) {}
    document.addEventListener('click', closeAllDropdowns);
});

const defaultPrices = computed(() => {
    let prices = {};
    props.products.forEach(p => {
        prices[p.nama_produk] = parseFloat(p.harga_sierra);
    });
    return prices;
});

const defaultIsiPcsConfig = computed(() => {
    let config = {};
    props.products.forEach(p => {
        config[p.nama_produk] = parseInt(p.isi_pcs);
    });
    return config;
});

const prices = computed(() => ({ ...defaultPrices.value, ...Object.fromEntries(Object.entries(customKemasanItems.value).map(([k, v]) => [k, v.harga])) }));
const isiPcsConfig = computed(() => ({ ...defaultIsiPcsConfig.value, ...Object.fromEntries(Object.entries(customKemasanItems.value).map(([k, v]) => [k, v.isi_pcs])) }));

const calculatedPrices = computed(() => {
    const reqForm = form;
    if (reqForm.deskripsi_barang && reqForm.satuan_dus > 0) {
        const basePrice = prices.value[reqForm.deskripsi_barang] || 0;
        const totalExc = basePrice * reqForm.satuan_dus;
        const ppn = Math.round(totalExc * 0.11);
        const totalInc = totalExc + ppn;
        return { totalExc, ppn, totalInc };
    }
    return { totalExc: 0, ppn: 0, totalInc: 0 };
});

watch(() => form.deskripsi_barang, (newVal) => {
    if (newVal) {
        form.isi_pcs = isiPcsConfig.value[newVal] || '';
        if (!form.satuan_dus) form.satuan_dus = 1;
    } else {
        form.isi_pcs = '';
    }
});

watch(calculatedPrices, (newVals) => {
    form.harga_exc_ppn = newVals.totalExc;
    form.ppn = newVals.ppn;
    form.harga_inc_ppn = newVals.totalInc;
});

// Dropdown Contacts State
const dropdowns = ref({
    pengirim: false,
    penerima: false,
    kebutuhan: false,
    barang: false
});

const newContactName = ref({
    pengirim: '',
    penerima: ''
});

const newBarang = ref({ nama: '', isi: '', harga: '' });
const newKategoriName = ref('');
const newKategoriType = ref('');
const isCustomPriceMode = ref(false);
const newCustomPriceTypeName = ref('');
const newCustomPriceTypePrices = ref({});

// Use local refs for dropdown options to allow easy updates without refreshing inertia props
const localDropdowns = ref({
    pengirim: [...(props.dropdownOptions?.nama_pengirim || [])],
    penerima: [...(props.dropdownOptions?.nama_penerima || [])],
    kebutuhan: [...(props.kebutuhanList || [])]
});

const toggleDrop = (type) => {
    const currentState = dropdowns.value[type];
    dropdowns.value = { pengirim: false, penerima: false, kebutuhan: false, barang: false };
    dropdowns.value[type] = !currentState;
};

const selectContact = (type, value) => {
    if (type === 'barang') {
        form.deskripsi_barang = value;
    } else {
        form[`nama_${type}`] = value;
    }
    dropdowns.value[type] = false;
};

const selectKategori = (val) => {
    form.kebutuhan_peruntukan = val;
    dropdowns.value.kebutuhan = false;
};

const addContact = async (type) => {
    const name = newContactName.value[type].trim();
    if (!name) {
        alert('Nama tidak boleh kosong!');
        return;
    }
    
    try {
        const response = await axios.post('/api/contacts', {
            name: name,
            type: type,
            category: 'masuk'
        });
        
        if (response.data.success) {
            localDropdowns.value[type].push(name);
            selectContact(type, name);
            newContactName.value[type] = '';
        } else {
            alert('Gagal menambahkan data.');
        }
    } catch (e) {
        console.error(e);
        alert('Gagal menambahkan data. Silakan coba lagi.');
    }
};

const deleteContact = async (name, type) => {
    if (confirm(`Hapus "${name}"?`)) {
        try {
            const response = await axios.delete(`/api/contacts/${encodeURIComponent(name)}/${type}/masuk`);
            if (response.data.success) {
                localDropdowns.value[type] = localDropdowns.value[type].filter(i => i !== name);
                
                // Clear selected if deleted
                if (form[`nama_${type}`] === name) {
                    form[`nama_${type}`] = '';
                }
            }
        } catch (e) {
            console.error(e);
        }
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
        for(const prod of Object.keys(defaultPrices.value)) {
            pricesToSave[prod] = parseFloat(newCustomPriceTypePrices.value[prod]) || 0;
        }
        for(const prod of Object.keys(customKemasanItems.value)) {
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

const addBarang = () => {
    const nm = newBarang.value.nama.trim();
    const isi = parseInt(newBarang.value.isi);
    const hrg = parseFloat(newBarang.value.harga);
    
    if (!nm || isNaN(isi) || isNaN(hrg)) return alert('Harap isi Nama Barang, Isi Pcs, dan Harga valid!');
    if (defaultPrices.value[nm] || customKemasanItems.value[nm]) return alert('Barang sudah ada!');
    
    customKemasanItems.value[nm] = { isi_pcs: isi, harga: hrg };
    localStorage.setItem('customKemasanItems', JSON.stringify(customKemasanItems.value));
    
    selectContact('barang', nm);
    newBarang.value = { nama: '', isi: '', harga: '' };
};

const deleteBarang = (nm) => {
    if (confirm(`Hapus barang ${nm}?`)) {
        delete customKemasanItems.value[nm];
        localStorage.setItem('customKemasanItems', JSON.stringify(customKemasanItems.value));
        if (form.deskripsi_barang === nm) form.deskripsi_barang = '';
    }
};

const closeAllDropdowns = (e) => {
    if (!e.target.closest('.relative')) {
        dropdowns.value = { pengirim: false, penerima: false, kebutuhan: false, barang: false };
    }
};
onUnmounted(() => document.removeEventListener('click', closeAllDropdowns));

const openModal = () => {
    form.reset();
    form.clearErrors();
    isEditing.value = false;
    modalTitle.value = 'Tambah Data Kemasan Masuk';
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    dropdowns.value = { pengirim: false, penerima: false, kebutuhan: false, barang: false };
};

const editItem = (item) => {
    form.clearErrors();
    form.tanggal = item.tanggal.split('T')[0];
    form.nama_pengirim = item.nama_pengirim;
    form.nama_penerima = item.nama_penerima;
    form.kebutuhan_peruntukan = item.kebutuhan_peruntukan;
    form.deskripsi_barang = item.deskripsi_barang;
    form.isi_pcs = item.isi_pcs;
    form.satuan_dus = item.satuan_dus;
    
    isEditing.value = true;
    editingId.value = item.id;
    modalTitle.value = 'Edit Data Kemasan Masuk';
    isModalOpen.value = true;
};

const submitForm = () => {
    if (isEditing.value) {
        form.put(`/kemasan-masuk/${editingId.value}`, {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post('/kemasan-masuk', {
            onSuccess: () => closeModal(),
        });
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
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/kemasan-masuk/${id}`);
        }
    });
};

const formatRupiah = (val) => {
    return 'Rp. ' + (val || 0).toLocaleString('id-ID');
};

const formatDate = (dateString) => {
    if(!dateString) return '';
    const date = new Date(dateString);
    return `${String(date.getDate()).padStart(2, '0')}-${String(date.getMonth() + 1).padStart(2, '0')}-${date.getFullYear()}`;
};
</script>

<template>
    <AppLayout>
        <Head title="Kemasan Masuk - Sierra 2025" />

        <div class="mb-6 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-black">Air Kemasan Masuk</h2>
                <p class="text-slate-500 italic">Log penerimaan produk kemasan</p>
            </div>
        </div>

        <div class="glass-card rounded-3xl p-6 border-l-4 border-blue-500 mb-6">
            <p class="text-xs text-slate-500 uppercase tracking-wider mb-2">Total Keseluruhan</p>
            <p class="text-3xl font-black text-blue-600">{{ formatRupiah(totalKeseluruhan) }}</p>
        </div>

        <div class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-3 mb-6">
            <!-- Search Bar -->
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
            
            <!-- Action Button -->
            <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
                <a :href="'/export/kemasan-masuk?year=' + selectedYear" target="_blank" class="w-full sm:w-auto text-center bg-green-600 text-white px-4 lg:px-6 py-4 rounded-2xl font-bold hover:bg-green-700 shadow-lg shadow-green-200 transition text-sm whitespace-nowrap">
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
                        <option v-for="c in kebutuhanList" :key="c" :value="c">{{ c }}</option>
                    </select>
                    <select v-model="filterBarang" class="px-4 py-3 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none text-sm font-bold shadow-sm">
                        <option value="">Semua Barang</option>
                        <option v-for="p in products" :key="p.id" :value="p.nama_produk">{{ p.nama_produk }}</option>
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
                    <button @click="toggleMonth(month)"
                            class="w-full p-5 bg-gradient-to-r from-blue-50 to-slate-50 hover:from-blue-100 hover:to-slate-100 transition flex justify-between items-center">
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
                                        <th class="p-5 text-center">ISI (Pcs)</th>
                                        <th class="p-5 text-center">SATUAN (DUS)</th>
                                        <th class="p-5">Harga Exc PPN</th>
                                        <th class="p-5">PPN</th>
                                        <th class="p-5 font-bold text-slate-900">Harga Inc PPN</th>
                                        <th class="p-5 text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <tr v-for="item in items" :key="item.id" class="hover:bg-slate-50 transition">
                                        <td class="p-5">{{ formatDate(item.tanggal) }}</td>
                                        <td class="p-5 font-medium">{{ item.nama_pengirim }}</td>
                                        <td class="p-5">{{ item.nama_penerima }}</td>
                                        <td class="p-5">{{ item.kebutuhan_peruntukan }}</td>
                                        <td class="p-5 font-bold">{{ item.deskripsi_barang }}</td>
                                        <td class="p-5 text-center">{{ item.isi_pcs }}</td>
                                        <td class="p-5 text-center">{{ item.satuan_dus }}</td>
                                        <td class="p-5 font-mono">{{ formatRupiah(item.harga_exc_ppn) }}</td>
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
                                    <tr class="bg-blue-50 font-bold text-blue-900 border-t">
                                        <td colspan="9" class="p-5 text-right">TOTAL BULAN {{ String(month).toUpperCase() }}</td>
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
                <h3 class="text-2xl font-black mb-6">{{ modalTitle }}</h3>
                <form @submit.prevent="submitForm">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Tanggal</label>
                            <input type="date" v-model="form.tanggal" required class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.tanggal">{{ form.errors.tanggal }}</p>
                        </div>
                        
                        <!-- Pengirim Dropdown -->
                        <div class="relative">
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Nama Pengirim</label>
                            <div @click.stop="toggleDrop('pengirim')" :class="['w-full p-3 border border-slate-200 rounded-xl bg-white cursor-pointer flex justify-between items-center', !form.nama_pengirim ? 'text-slate-400' : 'text-slate-900']">
                                <span>{{ form.nama_pengirim || 'Pilih Pengirim' }}</span>
                                <i class="fas fa-chevron-down text-slate-400"></i>
                            </div>
                            <div v-if="dropdowns.pengirim" class="absolute z-10 w-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto" @click.stop>
                                <div v-for="pengirim in localDropdowns.pengirim" :key="pengirim" class="flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100">
                                    <span @click="selectContact('pengirim', pengirim)" class="flex-1">{{ pengirim }}</span>
                                    <button type="button" @click.stop="deleteContact(pengirim, 'pengirim')" class="text-red-600 hover:text-red-800 ml-2">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                                <div class="p-2 bg-slate-50 flex gap-2">
                                    <input type="text" v-model="newContactName.pengirim" placeholder="+ Tambah baru..." class="flex-1 p-2 text-sm border border-slate-200 rounded-lg" @keypress.enter.prevent="addContact('pengirim')">
                                    <button type="button" @click="addContact('pengirim')" class="px-3 bg-blue-700 text-white rounded-lg hover:bg-green-700">
                                        <i class="fas fa-plus text-xs"></i>
                                    </button>
                                </div>
                            </div>
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.nama_pengirim">{{ form.errors.nama_pengirim }}</p>
                        </div>

                        <!-- Penerima Dropdown -->
                        <div class="relative">
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Nama Penerima</label>
                            <div @click.stop="toggleDrop('penerima')" :class="['w-full p-3 border border-slate-200 rounded-xl bg-white cursor-pointer flex justify-between items-center', !form.nama_penerima ? 'text-slate-400' : 'text-slate-900']">
                                <span>{{ form.nama_penerima || 'Pilih Penerima' }}</span>
                                <i class="fas fa-chevron-down text-slate-400"></i>
                            </div>
                            <div v-if="dropdowns.penerima" class="absolute z-10 w-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto" @click.stop>
                                <div v-for="penerima in localDropdowns.penerima" :key="penerima" class="flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100">
                                    <span @click="selectContact('penerima', penerima)" class="flex-1">{{ penerima }}</span>
                                    <button type="button" @click.stop="deleteContact(penerima, 'penerima')" class="text-red-600 hover:text-red-800 ml-2">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                                <div class="p-2 bg-slate-50 flex gap-2">
                                    <input type="text" v-model="newContactName.penerima" placeholder="+ Tambah baru..." class="flex-1 p-2 text-sm border border-slate-200 rounded-lg" @keypress.enter.prevent="addContact('penerima')">
                                    <button type="button" @click="addContact('penerima')" class="px-3 bg-blue-700 text-white rounded-lg hover:bg-green-700">
                                        <i class="fas fa-plus text-xs"></i>
                                    </button>
                                </div>
                            </div>
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.nama_penerima">{{ form.errors.nama_penerima }}</p>
                        </div>

                        <!-- Customer Dropdown -->
                        <div class="relative">
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Customer</label>
                            <div @click.stop="toggleDrop('kebutuhan')" :class="['w-full p-3 border border-slate-200 rounded-xl bg-white cursor-pointer flex justify-between items-center', !form.kebutuhan_peruntukan ? 'text-slate-400' : 'text-slate-900']">
                                <span>{{ form.kebutuhan_peruntukan || 'Pilih Customer' }}</span>
                                <i class="fas fa-chevron-down text-slate-400"></i>
                            </div>
                            <div v-if="dropdowns.kebutuhan" class="absolute z-10 w-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto" @click.stop>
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
                                    
                                    <div v-else class="mb-4 p-3 bg-white border border-blue-200 rounded-xl shadow-sm">
                                        <div class="mb-3">
                                            <label class="text-xs text-slate-500 block mb-1">Nama Tipe Harga Baru</label>
                                            <input type="text" v-model="newCustomPriceTypeName" placeholder="mis. Harga Khusus Agen" class="w-full p-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                                        </div>
                                        <div>
                                            <p class="text-xs text-slate-500 block mb-2">Harga per Dus (Exc PPN)</p>
                                            <div class="max-h-48 overflow-y-auto pr-1 grid grid-cols-1 gap-2">
                                                <div v-for="b in Object.keys(prices)" :key="b" class="flex items-center gap-2">
                                                    <span class="text-xs font-medium text-slate-700 truncate w-1/2 p-1.5 bg-slate-50 rounded" :title="b">{{ b }}</span>
                                                    <div class="relative w-1/2">
                                                        <span class="absolute left-2 top-1 text-xs text-slate-400">Rp</span>
                                                        <input type="number" v-model="newCustomPriceTypePrices[b]" placeholder="0" class="w-full py-1 pl-6 pr-2 text-xs border border-slate-200 rounded focus:ring-1 focus:ring-blue-500 outline-none">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <button type="button" @click="addKategori()" class="w-full px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-bold shadow-md shadow-blue-200 transition">
                                        {{ isCustomPriceMode ? 'Simpan Customer & Harga Baru' : 'Tambah Customer' }}
                                    </button>
                                </div>
                            </div>
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.kebutuhan_peruntukan">{{ form.errors.kebutuhan_peruntukan }}</p>
                        </div>

                        <div class="md:col-span-2 relative">
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Deskripsi Barang</label>
                            <div @click.stop="toggleDrop('barang')" :class="['w-full p-3 border border-slate-200 rounded-xl bg-white cursor-pointer flex justify-between items-center', !form.deskripsi_barang ? 'text-slate-400' : 'text-slate-900']">
                                <span>{{ form.deskripsi_barang || 'Pilih Barang' }}</span>
                                <i class="fas fa-chevron-down text-slate-400"></i>
                            </div>
                            <div v-if="dropdowns.barang" class="absolute z-10 w-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto" @click.stop>
                                <div v-for="k in Object.keys(defaultPrices)" :key="k" class="p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100" @click="selectContact('barang', k)">
                                    {{ k }}
                                </div>
                                <div v-for="k in Object.keys(customKemasanItems)" :key="k" class="flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100">
                                    <span @click="selectContact('barang', k)" class="flex-1">{{ k }}</span>
                                    <button type="button" @click.stop="deleteBarang(k)" class="text-red-600 hover:text-red-800 ml-2"><i class="fas fa-trash text-xs"></i></button>
                                </div>
                                <div class="p-2 bg-slate-50">
                                    <input type="text" v-model="newBarang.nama" placeholder="+ Nama Barang baru..." class="w-full p-2 text-sm border border-slate-200 rounded-lg mb-2">
                                    <div class="flex gap-2 mb-2">
                                        <input type="number" v-model="newBarang.isi" placeholder="Isi Pcs" class="w-1/3 p-2 text-sm border border-slate-200 rounded-lg">
                                        <input type="number" v-model="newBarang.harga" placeholder="Harga Dasar Exc PPN" class="w-2/3 p-2 text-sm border border-slate-200 rounded-lg">
                                    </div>
                                    <button type="button" @click="addBarang()" class="w-full px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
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
                            <input type="number" v-model="form.satuan_dus" required min="1" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.satuan_dus">{{ form.errors.satuan_dus }}</p>
                        </div>
                    </div>

                    <div class="mt-6 p-4 bg-blue-50 rounded-xl">
                        <p class="text-sm font-bold text-slate-700 mb-2">Perhitungan Otomatis (PPN 11%)</p>
                        <div class="grid grid-cols-3 gap-4 text-sm">
                            <div>
                                <span class="text-slate-600">Harga Exc PPN:</span>
                                <p class="font-bold text-blue-700">{{ formatRupiah(calculatedPrices.totalExc) }}</p>
                            </div>
                            <div>
                                <span class="text-slate-600">PPN:</span>
                                <p class="font-bold text-blue-700">{{ formatRupiah(calculatedPrices.ppn) }}</p>
                            </div>
                            <div>
                                <span class="text-slate-600">Harga Inc PPN:</span>
                                <p class="font-bold text-blue-700">{{ formatRupiah(calculatedPrices.totalInc) }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 mt-6">
                        <button type="button" @click="closeModal" class="flex-1 bg-slate-200 text-slate-700 py-3 rounded-xl font-bold hover:bg-slate-300 transition border-0 cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" :disabled="form.processing || !form.nama_pengirim || !form.nama_penerima || !form.kebutuhan_peruntukan" class="flex-1 bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700 transition disabled:opacity-50 border-0 cursor-pointer">
                            {{ form.processing ? 'Menyimpan...' : 'Simpan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>

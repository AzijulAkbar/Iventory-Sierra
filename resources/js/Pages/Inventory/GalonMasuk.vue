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
const availableLocations = computed(() => {
    const locs = new Set();
    const items = props.data.data || props.data;
    items.forEach(i => {
        if (i.kebutuhan_peruntukan) locs.add(i.kebutuhan_peruntukan);
    });
    return Array.from(locs).sort();
});

const filterBarang = ref('');

const applyFilters = () => {
    let query = {};
    if (searchStr.value) query.search = searchStr.value;
    if (selectedYear.value !== 'all') query.year = selectedYear.value;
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
const formatRupiah = (val) => 'Rp ' + (val || 0).toLocaleString('id-ID');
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
    const satuan = parseInt(form.satuan_galon) || 0;
    const harga = 18000 * satuan;
    const ppn = Math.round(harga * 0.11);
    const totalInc = harga + ppn;
    return { harga, ppn, totalInc };
});

const defaultContactDropdowns = { pengirim: false, penerima: false, kebutuhan: false };
const dropdowns = ref({ ...defaultContactDropdowns });
const localDropdowns = ref({
    pengirim: [...(props.pengirimList || [])],
    penerima: [...(props.penerimaList || [])],
    kebutuhan: [...(props.kebutuhanList || [])]
});

const newContactName = ref({ pengirim: '', penerima: '', kebutuhan: '' });

const toggleDrop = (type) => {
    const currentState = dropdowns.value[type];
    dropdowns.value = { ...defaultContactDropdowns };
    dropdowns.value[type] = !currentState;
};

const selectContact = (type, val) => {
    if (type === 'kebutuhan') {
        form.kebutuhan_peruntukan = val;
    } else {
        form[`nama_${type}`] = val;
    }
    dropdowns.value[type] = false;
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
onMounted(() => document.addEventListener('click', closeAllDropdowns));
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
                    <input type="text" v-model="searchStr" placeholder="Ketik untuk mencari... (pengirim, penerima, kebutuhan, barang, tanggal)" class="w-full px-4 lg:px-6 py-4 pl-12 lg:pl-14 text-sm lg:text-base border-2 border-blue-300 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-blue-50/50 shadow-lg transition font-medium">
                    <i class="fas fa-search absolute left-4 lg:left-5 top-1/2 transform -translate-y-1/2 text-blue-500 text-base lg:text-lg"></i>
                    <button v-if="searchStr" @click.prevent="clearSearch" type="button" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-blue-400 hover:text-blue-600 text-lg">
                        <i class="fas fa-times-circle"></i>
                    </button>
                    <button type="submit" class="hidden"></button>
                </form>
            </div>
            
            <div class="w-full lg:w-auto">
                <button @click="openModal" class="w-full bg-blue-600 text-white px-4 lg:px-6 py-4 rounded-2xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 transition text-sm whitespace-nowrap">
                    <i class="fas fa-plus mr-2"></i>Input Masuk
                </button>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="glass-card rounded-3xl p-6 mb-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
                <h3 class="text-lg font-bold text-slate-800">🔧 Filter Lanjutan</h3>
                <div class="flex flex-wrap gap-3">
                    <select v-model="filterKategori" class="px-4 py-3 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none text-sm font-bold shadow-sm">
                        <option value="">Semua Lokasi</option>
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
                                        <th class="p-5">Customer</th>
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
                                        <td class="p-5 font-mono">{{ formatRupiah(item.harga) }}</td>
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

                        <!-- Kebutuhan -->
                        <div class="relative">
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Kebutuhan & Peruntukan</label>
                            <div @click.stop="toggleDrop('kebutuhan')" :class="['w-full p-3 border border-slate-200 rounded-xl bg-white cursor-pointer flex justify-between items-center', !form.kebutuhan_peruntukan ? 'text-slate-400' : 'text-slate-900']">
                                <span>{{ form.kebutuhan_peruntukan || 'Pilih Kebutuhan' }}</span>
                                <i class="fas fa-chevron-down text-slate-400"></i>
                            </div>
                            <div v-if="dropdowns.kebutuhan" class="absolute z-10 w-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto" @click.stop>
                                <div v-for="c in localDropdowns.kebutuhan" :key="c" class="flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100">
                                    <span @click="selectContact('kebutuhan', c)" class="flex-1">{{ c }}</span>
                                    <button type="button" @click.stop="deleteContact(c, 'kebutuhan')" class="text-red-600 hover:text-red-800 ml-2"><i class="fas fa-trash text-xs"></i></button>
                                </div>
                                <div class="p-2 bg-slate-50 flex gap-2">
                                    <input type="text" v-model="newContactName.kebutuhan" placeholder="+ Tambah baru..." class="flex-1 p-2 text-sm border border-slate-200 rounded-lg" @keypress.enter.prevent="addContact('kebutuhan')">
                                    <button type="button" @click="addContact('kebutuhan')" class="px-3 bg-blue-700 text-white rounded-lg hover:bg-green-700"><i class="fas fa-plus text-xs"></i></button>
                                </div>
                            </div>
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.kebutuhan_peruntukan">{{ form.errors.kebutuhan_peruntukan }}</p>
                        </div>
                        
                        <div class="col-span-1 md:col-span-2">
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Deskripsi Barang</label>
                            <input type="text" v-model="form.deskripsi_barang" required class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.deskripsi_barang">{{ form.errors.deskripsi_barang }}</p>
                        </div>
                        
                        <div class="col-span-1 md:col-span-2">
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Satuan (Galon)</label>
                            <input type="number" v-model="form.satuan_galon" required min="1" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.satuan_galon">{{ form.errors.satuan_galon }}</p>
                        </div>
                    </div>

                    <div class="mt-6 p-4 bg-blue-50 rounded-xl">
                        <p class="text-sm font-bold text-slate-700 mb-2">Perhitungan Otomatis (Rp 18.000/galon + PPN 11%)</p>
                        <div class="grid grid-cols-3 gap-4 text-sm">
                            <div>
                                <span class="text-slate-600">Harga:</span>
                                <p class="font-bold text-blue-700">{{ formatRupiah(calculatedPrice.harga) }}</p>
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

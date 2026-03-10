<script setup>
import { ref, watch } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';
import Swal from 'sweetalert2';

const props = defineProps({
    assets: Object,
    total: Number,
    years: Array,
    year: [String, Number],
    filters: Object // to keep track of search strings if any
});

// Search and Filter State
const searchStr = ref(new URLSearchParams(window.location.search).get('search') || '');
const selectedYear = ref(props.year || 'all');
const perPage = ref(new URLSearchParams(window.location.search).get('per_page') || '20');

const applyFilters = () => {
    let query = {};
    if (searchStr.value) query.search = searchStr.value;
    if (selectedYear.value !== 'all') query.year = selectedYear.value;
    if (perPage.value !== '20') query.per_page = perPage.value;
    
    router.get('/asset-galon', query, { preserveState: true, preserveScroll: true });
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

// Modal State
const isModalOpen = ref(false);
const modalTitle = ref('Catat Pinjam/Kembali Galon');
const isEditing = ref(false);
const editingId = ref(null);

const form = useForm({
    tanggal: '',
    pengirim: '',
    penerima: '',
    quantity: '',
    deskripsi: ''
});

const openModal = () => {
    form.reset();
    form.clearErrors();
    isEditing.value = false;
    modalTitle.value = 'Catat Pinjam/Kembali Galon';
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
};

const editItem = (item) => {
    form.clearErrors();
    form.tanggal = item.tanggal.split('T')[0]; // simple date extract if it's iso string
    form.pengirim = item.pengirim;
    form.penerima = item.penerima;
    form.quantity = item.quantity;
    form.deskripsi = item.deskripsi;
    
    isEditing.value = true;
    editingId.value = item.id;
    modalTitle.value = 'Edit Data Asset Galon';
    isModalOpen.value = true;
};

const submitForm = () => {
    if (isEditing.value) {
        form.put(`/asset-galon/${editingId.value}`, {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post('/asset-galon', {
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
            router.delete(`/asset-galon/${id}`);
        }
    });
};

const formatDate = (dateString) => {
    if(!dateString) return '';
    const date = new Date(dateString);
    return `${String(date.getDate()).padStart(2, '0')}-${String(date.getMonth() + 1).padStart(2, '0')}-${date.getFullYear()}`;
};
</script>

<template>
    <AppLayout>
        <Head title="Asset Galon - Sierra 2025" />

        <div class="mb-6">
            <h2 class="text-2xl font-black">Asset Galon Sierra</h2>
            <p class="text-slate-500 italic">Peminjaman dan pelacakan unit galon kosong</p>
        </div>

        <div class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-3 mb-6">
            <!-- Search Bar -->
            <div class="flex-1 relative">
                <form @submit.prevent="applyFilters" class="w-full relative">
                    <input type="text" v-model="searchStr" placeholder="Ketik untuk mencari... (pengirim, penerima, deskripsi, tanggal)" 
                        class="w-full px-4 lg:px-6 py-4 pl-12 lg:pl-14 text-sm lg:text-base border-2 border-slate-300 rounded-2xl focus:ring-2 focus:ring-slate-500 focus:border-slate-500 bg-white shadow-lg transition font-medium">
                    <i class="fas fa-search absolute left-4 lg:left-5 top-1/2 transform -translate-y-1/2 text-slate-500 text-base lg:text-lg"></i>
                    <button v-if="searchStr" @click.prevent="clearSearch" type="button" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-600 text-lg">
                        <i class="fas fa-times-circle"></i>
                    </button>
                    <!-- Hidden submit to allow enter to submit form -->
                    <button type="submit" class="hidden"></button>
                </form>
            </div>
            
            <!-- Action Button -->
            <div class="w-full lg:w-auto">
                <button @click="openModal" class="w-full bg-slate-900 text-white px-4 lg:px-6 py-4 rounded-2xl font-bold hover:bg-slate-800 shadow-lg transition text-sm whitespace-nowrap">
                    <i class="fas fa-plus mr-2"></i>Catat Pinjam/Kembali
                </button>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="glass-card rounded-3xl p-6 mb-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
                <h3 class="text-lg font-bold text-slate-800">🔧 Filter Lanjutan</h3>
                <div class="flex flex-wrap gap-3">
                    <div class="flex items-center gap-2">
                        <label class="text-sm font-semibold text-slate-600">Tahun:</label>
                        <select v-model="selectedYear" @change="applyFilters" class="px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-slate-500 text-sm font-medium">
                            <option value="all">Semua Tahun</option>
                            <option v-for="y in years" :key="y" :value="y">{{ y }}</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-2">
                        <label class="text-sm font-semibold text-slate-600">Tampilkan:</label>
                        <select v-model="perPage" @change="applyFilters" class="px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-slate-500 text-sm font-medium">
                            <option value="20">20</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="all">Semua</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-2">
                <button @click="applyFilters" class="w-full sm:w-auto bg-slate-900 text-white px-4 lg:px-6 py-3 rounded-2xl font-bold hover:bg-slate-800 shadow-lg transition text-sm">
                    <i class="fas fa-search mr-2"></i>Cari
                </button>
                <button v-if="searchStr || selectedYear !== 'all'" @click="resetFilter" class="w-full sm:w-auto bg-slate-200 text-slate-700 px-4 lg:px-6 py-3 rounded-2xl font-bold hover:bg-slate-300 shadow-sm transition text-sm text-center">
                    <i class="fas fa-redo mr-2"></i>Reset Filter
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <div class="lg:col-span-2 glass-card rounded-3xl overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-50 text-slate-500 border-b">
                            <tr>
                                <th class="p-5">TANGGAL</th>
                                <th class="p-5">PENGIRIM</th>
                                <th class="p-5">PENERIMA</th>
                                <th class="p-5">DESKRIPSI</th>
                                <th class="p-5 text-center">QUANTITY</th>
                                <th class="p-5 text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="asset in (assets.data || assets)" :key="asset.id" class="hover:bg-slate-50 transition">
                                <td class="p-5">{{ formatDate(asset.tanggal) }}</td>
                                <td class="p-5 font-medium">{{ asset.pengirim }}</td>
                                <td class="p-5">{{ asset.penerima }}</td>
                                <td class="p-5 italic text-slate-500">{{ asset.deskripsi }}</td>
                                <td class="p-5 text-center font-bold text-blue-600">{{ asset.quantity }}</td>
                                <td class="p-5 text-center whitespace-nowrap">
                                    <button @click="editItem(asset)" class="text-slate-600 hover:text-slate-800 mr-2">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button @click="destroyItem(asset.id)" class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="!(assets.data || assets).length">
                                <td colspan="6" class="p-5 text-center text-slate-500">Data tidak ditemukan</td>
                            </tr>
                            <tr class="bg-slate-100 font-bold" v-if="(assets.data || assets).length">
                                <td class="p-5" colspan="4">JUMLAH</td>
                                <td class="p-5 text-center text-blue-700">{{ total }}</td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div v-if="assets.links && assets.links.length > 3" class="p-4 flex flex-wrap justify-center gap-1">
                    <template v-for="(link, key) in assets.links" :key="key">
                        <div v-if="link.url === null" class="px-3 py-1 bg-gray-100 text-gray-400 border rounded text-sm" v-html="link.label"></div>
                        <Link v-else :href="link.url" :class="['px-3 py-1 border rounded text-sm', link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-700 hover:bg-gray-50']" v-html="link.label" preserve-state preserve-scroll />
                    </template>
                </div>
            </div>
            
            <div class="space-y-6">
                <div class="glass-card p-6 rounded-3xl shadow-sm">
                    <h4 class="font-bold text-sm mb-4">Penyebaran Terbesar</h4>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-semibold">INTENS (Derbi)</span>
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-lg font-bold text-xs">11 Galon</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-semibold">IBP (Narto)</span>
                            <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-lg font-bold text-xs">8 Galon</span>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-900 text-white p-6 rounded-3xl shadow-xl">
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">Total Asset Dipinjam</p>
                    <h3 class="text-4xl font-black">{{ total }} <span class="text-lg font-normal">Pcs</span></h3>
                    <p class="text-[10px] text-slate-500 mt-4 leading-relaxed">Nilai aset galon kosong yang beredar di mitra kerja per Oktober 2025.</p>
                </div>
            </div>
        </div>

        <!-- Modal Form -->
        <div v-if="isModalOpen" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl p-6 lg:p-8 max-w-2xl w-full mx-auto max-h-[90vh] overflow-y-auto" @click.stop>
                <h3 class="text-2xl font-black mb-6">{{ modalTitle }}</h3>
                <form @submit.prevent="submitForm">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Tanggal</label>
                            <input type="date" v-model="form.tanggal" required class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-500 outline-none">
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.tanggal">{{ form.errors.tanggal }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Pengirim</label>
                            <input type="text" v-model="form.pengirim" required class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-500 outline-none">
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.pengirim">{{ form.errors.pengirim }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Penerima</label>
                            <input type="text" v-model="form.penerima" required class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-500 outline-none">
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.penerima">{{ form.errors.penerima }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Quantity (Galon)</label>
                            <input type="number" v-model="form.quantity" required class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-500 outline-none">
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.quantity">{{ form.errors.quantity }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Deskripsi</label>
                            <textarea v-model="form.deskripsi" required rows="3" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-500 outline-none"></textarea>
                            <p class="text-red-500 text-xs mt-1" v-if="form.errors.deskripsi">{{ form.errors.deskripsi }}</p>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 mt-6">
                        <button type="button" @click="closeModal" class="flex-1 bg-slate-200 text-slate-700 py-3 rounded-xl font-bold hover:bg-slate-300 transition text-center border-0 cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" :disabled="form.processing" class="flex-1 bg-slate-900 text-white py-3 rounded-xl font-bold hover:bg-slate-800 transition text-center border-0 cursor-pointer disabled:opacity-50">
                            {{ form.processing ? 'Menyimpan...' : 'Simpan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>

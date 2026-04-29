<script setup>
import { ref, computed } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';
import Swal from 'sweetalert2';

const props = defineProps({
    products: Array
});

const isModalOpen = ref(false);
const addCategoryModal = ref(false);
const modalTitle = ref('');
const isEditing = ref(false);
const editingId = ref(null);

const dynamicCategories = computed(() => {
    const cats = new Set();
    props.products.forEach(p => {
        if (p.harga_jual) {
            Object.keys(p.harga_jual).forEach(k => cats.add(k));
        }
    });
    return Array.from(cats);
});

const form = useForm({
    nama_produk: '',
    harga_sierra: 0,
    harga_jual: {},
    isi_pcs: 0
});

const newCategoryForm = useForm({
    name: ''
});

const openModal = () => {
    isEditing.value = false;
    form.reset();
    form.harga_jual = {};
    dynamicCategories.value.forEach(c => {
        form.harga_jual[c] = 0;
    });
    form.clearErrors();
    modalTitle.value = 'Tambah Produk Baru';
    isModalOpen.value = true;
};

const editProduct = (product) => {
    isEditing.value = true;
    editingId.value = product.id;
    form.nama_produk = product.nama_produk;
    form.harga_sierra = product.harga_sierra;
    form.isi_pcs = product.isi_pcs;
    form.harga_jual = { ...(product.harga_jual || {}) };
    dynamicCategories.value.forEach(c => {
        if (form.harga_jual[c] === undefined) form.harga_jual[c] = 0;
    });
    form.clearErrors();
    modalTitle.value = 'Edit Harga Produk';
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
};

const submitForm = () => {
    if (isEditing.value) {
        form.put(`/products/${editingId.value}`, {
            onSuccess: () => closeModal()
        });
    } else {
        form.post('/products', {
            onSuccess: () => closeModal()
        });
    }
};

const deleteProduct = (id) => {
    Swal.fire({
        title: 'Hapus Produk?',
        text: 'Data yang dihapus tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Hapus'
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/products/${id}`);
        }
    });
};

const openAddCategory = () => {
    newCategoryForm.reset();
    addCategoryModal.value = true;
};

const submitAddCategory = () => {
    newCategoryForm.post('/products/categories', {
        onSuccess: () => addCategoryModal.value = false
    });
};

const deleteCategory = (catName) => {
    Swal.fire({
        title: `Hapus Kolom "${catName}"?`,
        text: 'Kolom harga ini akan dihapus dari semua produk secara permanen!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Hapus'
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/products/categories/${catName}`);
        }
    });
};

const formatRupiah = (val) => 'Rp. ' + Math.floor(val || 0).toLocaleString('id-ID');
</script>

<template>
    <AppLayout>
        <Head title="Pengaturan Harga Produk - Sierra 2025" />

        <div class="mb-6 flex flex-col lg:flex-row justify-between lg:items-end gap-4">
            <div>
                <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight leading-none mb-2">Master Harga Produk</h2>
                <p class="text-slate-500 italic text-sm">Kelola harga beli dari Sierra (HPP) dan kategori harga jual dinamis</p>
            </div>
            <div class="flex gap-3">
                <button @click="openAddCategory" class="bg-teal-600 text-white px-5 py-3 rounded-2xl font-bold hover:bg-teal-700 shadow-lg shadow-teal-200 transition flex items-center text-sm">
                    <i class="fas fa-columns mr-2"></i> Tambah Kolom Harga
                </button>
                <button @click="openModal" class="bg-indigo-600 text-white px-5 py-3 rounded-2xl font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition flex items-center text-sm">
                    <i class="fas fa-plus mr-2"></i> Tambah Produk
                </button>
            </div>
        </div>

        <div class="glass-card rounded-3xl overflow-hidden shadow-sm border border-slate-100">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500 border-b">
                        <tr>
                            <th class="p-5 font-bold uppercase tracking-wider text-xs">Nama Produk</th>
                            <th class="p-5 font-bold uppercase tracking-wider text-xs text-center">Isi / Dus</th>
                            <th class="p-5 font-bold uppercase tracking-wider text-xs text-indigo-700 bg-indigo-50/50">Harga Sierra (HPP)</th>
                            <th v-for="cat in dynamicCategories" :key="cat" class="p-5 font-bold uppercase tracking-wider text-xs group relative">
                                <div class="flex items-center gap-2">
                                    {{ cat }}
                                    <button @click="deleteCategory(cat)" class="text-red-400 hover:text-red-600 opacity-0 group-hover:opacity-100 transition" title="Hapus Kolom Ini">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </div>
                            </th>
                            <th class="p-5 font-bold uppercase tracking-wider text-xs text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <tr v-for="product in products" :key="product.id" class="hover:bg-slate-50 transition group">
                            <td class="p-5 font-bold text-slate-800">{{ product.nama_produk }}</td>
                            <td class="p-5 text-center font-medium">{{ product.isi_pcs }} pcs</td>
                            <td class="p-5 font-black text-indigo-700 bg-indigo-50/30">{{ formatRupiah(product.harga_sierra) }}</td>
                            <td v-for="cat in dynamicCategories" :key="cat" class="p-5 font-medium text-slate-700">
                                {{ formatRupiah(product.harga_jual ? product.harga_jual[cat] : 0) }}
                            </td>
                            <td class="p-5 text-center whitespace-nowrap">
                                <button @click="editProduct(product)" class="text-indigo-500 hover:text-indigo-700 mr-3 p-2 rounded-lg hover:bg-indigo-50 transition" title="Edit Harga">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button @click="deleteProduct(product.id)" class="text-red-500 hover:text-red-700 p-2 rounded-lg hover:bg-red-50 transition" title="Hapus Produk">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <tr v-if="products.length === 0">
                            <td :colspan="4 + dynamicCategories.length" class="p-8 text-center text-slate-500">Belum ada data produk. Silakan tambah produk baru.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Tambah Kolom -->
        <div v-if="addCategoryModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 transition-all">
            <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full mx-auto overflow-hidden flex flex-col" @click.stop>
                <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                    <h3 class="text-xl font-black text-slate-800">Tambah Kolom Harga</h3>
                    <button @click="addCategoryModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
                <div class="p-6">
                    <form @submit.prevent="submitAddCategory">
                        <div>
                            <label class="text-xs font-bold text-slate-500 uppercase mb-2 block">Nama Kolom Kategori</label>
                            <input type="text" v-model="newCategoryForm.name" placeholder="mis. Harga Koperasi" required class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 outline-none transition">
                            <p class="text-xs text-slate-500 mt-2"><i class="fas fa-info-circle mr-1"></i> Kolom baru akan ditambahkan ke semua produk dengan nilai Rp. 0</p>
                        </div>
                        <div class="flex justify-end gap-3 mt-6">
                            <button @click="addCategoryModal = false" type="button" class="px-5 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-200 rounded-xl transition">Batal</button>
                            <button type="submit" :disabled="newCategoryForm.processing" class="px-6 py-2.5 text-sm font-bold bg-teal-600 text-white rounded-xl hover:bg-teal-700 shadow-md transition">Simpan Kolom</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Form Produk -->
        <div v-if="isModalOpen" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 transition-all">
            <div class="bg-white rounded-3xl shadow-2xl max-w-3xl w-full mx-auto overflow-hidden flex flex-col max-h-[90vh]" @click.stop>
                <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                    <h3 class="text-xl font-black text-slate-800">{{ modalTitle }}</h3>
                    <button @click="closeModal" class="text-slate-400 hover:text-slate-600 p-1">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
                
                <div class="p-6 overflow-y-auto">
                    <form @submit.prevent="submitForm">
                        <div class="space-y-5">
                            <div>
                                <label class="text-xs font-bold text-slate-500 uppercase mb-2 block">Nama Produk</label>
                                <input type="text" v-model="form.nama_produk" required class="w-full p-3.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition bg-slate-50/50">
                                <p class="text-red-500 text-xs mt-1" v-if="form.errors.nama_produk">{{ form.errors.nama_produk }}</p>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="bg-indigo-50/50 p-4 rounded-2xl border border-indigo-100">
                                    <label class="text-xs font-black text-indigo-700 uppercase mb-2 block flex items-center">
                                        <i class="fas fa-building mr-2"></i> Harga Beli Sierra (HPP)
                                    </label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-bold">Rp</span>
                                        <input type="number" v-model="form.harga_sierra" required min="0" step="0.01" class="w-full p-3 pl-10 border border-indigo-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none font-bold text-indigo-900">
                                    </div>
                                    <p class="text-red-500 text-xs mt-1" v-if="form.errors.harga_sierra">{{ form.errors.harga_sierra }}</p>
                                </div>
                                
                                <div>
                                    <label class="text-xs font-bold text-slate-500 uppercase mb-2 block">Isi Per Dus (Pcs)</label>
                                    <input type="number" v-model="form.isi_pcs" required min="1" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition bg-slate-50/50">
                                    <p class="text-red-500 text-xs mt-1" v-if="form.errors.isi_pcs">{{ form.errors.isi_pcs }}</p>
                                </div>
                            </div>

                            <div class="border-t border-slate-100 pt-5">
                                <h4 class="text-sm font-bold text-slate-800 mb-4">Pengaturan Harga Jual Dinamis</h4>
                                <div v-if="dynamicCategories.length === 0" class="p-4 bg-orange-50 text-orange-600 rounded-xl text-sm font-medium border border-orange-100">
                                    Belum ada kategori harga dinamis. Silakan tambahkan "Kolom Harga" terlebih dahulu.
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div v-for="cat in dynamicCategories" :key="cat">
                                        <label class="text-xs font-bold text-slate-500 mb-2 block">{{ cat }}</label>
                                        <div class="relative">
                                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs">Rp</span>
                                            <input type="number" v-model="form.harga_jual[cat]" required min="0" step="0.01" class="w-full p-2.5 pl-8 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm bg-slate-50/50">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex justify-end gap-3 mt-auto">
                    <button @click="closeModal" type="button" class="px-5 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-200 rounded-xl transition">
                        Batal
                    </button>
                    <button @click="submitForm" :disabled="form.processing" class="px-6 py-2.5 text-sm font-bold bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 shadow-md shadow-indigo-200 transition disabled:opacity-50">
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Harga' }}
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

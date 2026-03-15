<script setup>
import { ref, computed } from 'vue';
import { Head, usePage, useForm } from '@inertiajs/vue3';
import AppLayout from '../Layouts/AppLayout.vue';
import Swal from 'sweetalert2';

const page = usePage();
const currentUser = computed(() => page.props.currentUser);
const usersList = computed(() => page.props.usersList || []);
const isSuperAdmin = computed(() => currentUser.value.role === 'superadmin');

const isModalOpen = ref(false);
const modalMode = ref('add'); // 'add' or 'edit'
const selectedUserId = ref(null);

const form = useForm({
    name: '',
    email: '',
    password: '',
    role: 'admin'
});

const openModal = (mode = 'add', user = null) => {
    modalMode.value = mode;
    form.clearErrors();
    
    if (mode === 'edit' && user) {
        selectedUserId.value = user.id;
        form.name = user.name;
        form.email = user.email;
        form.role = user.role;
        form.password = ''; // Reset password field for edit, only filled if changing
    } else {
        selectedUserId.value = null;
        form.reset();
    }
    
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    form.reset();
    form.clearErrors();
};

const submitForm = () => {
    if (modalMode.value === 'add') {
        form.post('/account', {
            preserveScroll: true,
            onSuccess: () => {
                closeModal();
                Swal.fire('Berhasil', 'Akun admin berhasil ditambahkan.', 'success');
            }
        });
    } else if (modalMode.value === 'edit') {
        form.put(`/account/${selectedUserId.value}`, {
            preserveScroll: true,
            onSuccess: () => {
                closeModal();
                Swal.fire('Berhasil', 'Akun admin berhasil diperbarui.', 'success');
            }
        });
    }
};

const deleteUser = (user) => {
    Swal.fire({
        title: 'Hapus Akun?',
        text: `Apakah Anda yakin ingin menghapus akun ${user.name}? Tindakan ini tidak dapat dibatalkan.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            form.delete(`/account/${user.id}`, {
                preserveScroll: true,
                onSuccess: () => Swal.fire('Berhasil', 'Akun admin berhasil dihapus.', 'success'),
                onError: (err) => Swal.fire('Gagal', err.error || 'Terjadi kesalahan.', 'error')
            });
        }
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Manajemen Akun - Sierra 2025" />

        <div class="mb-8">
            <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight leading-none mb-2">Pusat Akun</h2>
            <p class="text-slate-500 italic text-sm">Kelola informasi profil pribadi dan hak akses sistem</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- My Profile Card -->
            <div class="lg:col-span-4 space-y-6">
                <div class="glass-card rounded-3xl p-8 relative overflow-hidden bg-gradient-to-br from-indigo-600 to-blue-700 text-white shadow-xl">
                    <div class="absolute right-[-20px] top-[-20px] opacity-10 text-9xl pointer-events-none"><i class="fas fa-id-badge"></i></div>
                    
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-24 h-24 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-4xl font-black border-4 border-white/30 shadow-inner mb-4">
                            {{ currentUser.name ? currentUser.name.substring(0, 1).toUpperCase() : 'U' }}
                        </div>
                        <h3 class="text-2xl font-black">{{ currentUser.name }}</h3>
                        <p class="text-indigo-100 mb-6">{{ currentUser.email }}</p>

                        <div class="mt-4 inline-flex items-center gap-2 bg-slate-800 text-white px-4 py-2 rounded-full text-xs font-bold shadow-sm border border-slate-700">
                            <i :class="['fas', currentUser?.role === 'superadmin' ? 'fa-crown text-yellow-400' : 'fa-user-tie text-blue-400']"></i>
                            <span class="tracking-widest uppercase">{{ currentUser?.role === 'superadmin' ? 'Super Administrator' : 'Administrator Biasa' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Info Box if not Super Admin -->
                <div v-if="!isSuperAdmin" class="glass-card rounded-3xl p-6 bg-blue-50/50 border border-blue-100 flex items-start gap-4">
                    <i class="fas fa-info-circle text-blue-500 text-2xl mt-1"></i>
                    <div>
                        <h4 class="font-bold text-slate-800">Akses Terbatas</h4>
                        <p class="text-sm text-slate-500 mt-1">Sebagai "Administrator Biasa", Anda hanya memiliki wewenang untuk melihat profil ini dan mengelola data *Inventory*. Untuk mengubah kata sandi atau membuat akun lain, silakan hubungi Super Administrator.</p>
                    </div>
                </div>
            </div>

            <!-- Management Section (Only visible to Super Admin) -->
            <div v-if="isSuperAdmin" class="lg:col-span-8">
                <div class="glass-card rounded-3xl p-6 lg:p-8 shadow-sm border border-slate-100 h-full">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="text-lg font-black text-slate-800 flex items-center">
                                <i class="fas fa-users-cog border p-1.5 rounded-lg bg-orange-50 border-orange-200 text-orange-600 mr-3 text-sm"></i>
                                Direktori Admin
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 font-medium">Tambah, edit, atau hapus akses akun ke dalam sistem</p>
                        </div>
                        <button @click="openModal('add')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-bold flex items-center gap-2 transition-all shadow-md shadow-indigo-200">
                            <i class="fas fa-user-plus text-sm"></i> Tambah Akun
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-slate-50 border-y border-slate-100 text-slate-400 text-[10px] uppercase tracking-widest uppercase">
                                <tr>
                                    <th class="px-6 py-4 font-bold">Nama Staff</th>
                                    <th class="px-6 py-4 font-bold">Email</th>
                                    <th class="px-6 py-4 font-bold">Hak Akses</th>
                                    <th class="px-6 py-4 font-bold text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                <tr v-for="user in usersList" :key="user.id" class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-6 py-4 font-bold text-slate-800 flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold text-slate-600">
                                            {{ user.name.substring(0, 1).toUpperCase() }}
                                        </div>
                                        {{ user.name }}
                                        <span v-if="user.id === currentUser.id" class="text-[9px] bg-indigo-100 text-indigo-700 font-bold px-2 py-0.5 rounded-full uppercase tracking-wider ml-2">Anda</span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-500">{{ user.email }}</td>
                                    <td class="px-6 py-4">
                                        <div :class="[
                                            'inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider',
                                            user.role === 'superadmin' ? 'bg-yellow-100 text-yellow-800 border border-yellow-200' : 'bg-slate-100 text-slate-700 border border-slate-200'
                                        ]">
                                            <i :class="['fas mr-1.5', user.role === 'superadmin' ? 'fa-crown' : 'fa-user-shield']"></i>
                                            {{ user.role === 'superadmin' ? 'Super Admin' : 'Admin Biasa' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <button @click="openModal('edit', user)" class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors" title="Edit Akun">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button v-if="user.id !== currentUser.id" @click="deleteUser(user)" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Hapus Akun">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="!usersList.length">
                                    <td colspan="4" class="px-6 py-8 text-center text-slate-500 italic">Data admin tidak ditemukan.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Form (Only for Super Admin) -->
        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm fade-in">
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden transform transition-all scale-100">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <h3 class="text-xl font-black text-slate-800">
                        {{ modalMode === 'add' ? 'Tambah Akun Admin Baru' : 'Edit Data Akun' }}
                    </h3>
                    <button @click="closeModal" class="text-slate-400 hover:text-slate-600 bg-white hover:bg-slate-100 p-2 rounded-full transition-colors focus:outline-none">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
                
                <form @submit.prevent="submitForm" class="p-6">
                    <div class="space-y-4">
                        <div>
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 block">Nama Lengkap</label>
                            <input v-model="form.name" type="text" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all font-medium" placeholder="Masukkan nama..." required>
                            <div v-if="form.errors.name" class="text-red-500 text-xs mt-1 font-medium">{{ form.errors.name }}</div>
                        </div>

                        <div>
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 block">Alamat Email</label>
                            <input v-model="form.email" type="email" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all font-medium" placeholder="email@contoh.com" required>
                            <div v-if="form.errors.email" class="text-red-500 text-xs mt-1 font-medium">{{ form.errors.email }}</div>
                        </div>

                        <div>
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 block flex justify-between">
                                Kata Sandi
                                <span v-if="modalMode === 'edit'" class="text-orange-400 normal-case text-[10px] tracking-normal">(Kosongkan jika tidak ingin mengubah)</span>
                            </label>
                            <input v-model="form.password" type="password" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all font-medium" :placeholder="modalMode === 'edit' ? '***' : 'Buat kata sandi akun...'" :required="modalMode === 'add'">
                            <div v-if="form.errors.password" class="text-red-500 text-xs mt-1 font-medium">{{ form.errors.password }}</div>
                        </div>

                        <div v-if="currentUser.id !== selectedUserId">
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 block">Hak Akses (Role)</label>
                            <div class="grid grid-cols-2 gap-4">
                                <label :class="['cursor-pointer border-2 rounded-xl p-4 flex flex-col items-center gap-2 transition-all', form.role === 'admin' ? 'border-indigo-500 bg-indigo-50' : 'border-slate-100 hover:bg-slate-50']">
                                    <input type="radio" v-model="form.role" value="admin" class="hidden">
                                    <i :class="['fas fa-user-shield text-xl', form.role === 'admin' ? 'text-indigo-600' : 'text-slate-400']"></i>
                                    <span :class="['font-bold text-sm', form.role === 'admin' ? 'text-indigo-900' : 'text-slate-500']">Admin Biasa</span>
                                </label>
                                <label :class="['cursor-pointer border-2 rounded-xl p-4 flex flex-col items-center gap-2 transition-all', form.role === 'superadmin' ? 'border-yellow-500 bg-yellow-50' : 'border-slate-100 hover:bg-slate-50']">
                                    <input type="radio" v-model="form.role" value="superadmin" class="hidden">
                                    <i :class="['fas fa-crown text-xl', form.role === 'superadmin' ? 'text-yellow-600' : 'text-slate-400']"></i>
                                    <span :class="['font-bold text-sm', form.role === 'superadmin' ? 'text-yellow-900' : 'text-slate-500']">Super Admin</span>
                                </label>
                            </div>
                            <div v-if="form.errors.role" class="text-red-500 text-xs mt-1 font-medium">{{ form.errors.role }}</div>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <button type="button" @click="closeModal" class="px-5 py-2.5 rounded-xl text-slate-600 font-bold hover:bg-slate-100 transition-colors">Batal</button>
                        <button type="submit" :disabled="form.processing" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold transition-all shadow-md shadow-indigo-200 disabled:opacity-50 flex items-center gap-2">
                            <i v-if="form.processing" class="fas fa-spinner fa-spin"></i>
                            <i v-else class="fas fa-save"></i>
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Akun' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '../Layouts/AppLayout.vue';
import Swal from 'sweetalert2';

const props = defineProps({
    trashed: Array
});

// Selection State
const selectedIds = ref([]);
const lastSelectedIndex = ref(null);

// Grouping
const groupedTrashed = computed(() => {
    const groups = {
        'Hari ini': [],
        'Kemarin': [],
        'Lebih Lama': []
    };
    
    props.trashed.forEach(item => {
        if (groups[item.time_group]) {
            groups[item.time_group].push(item);
        } else {
            groups['Lebih Lama'].push(item);
        }
    });
    
    // Remove empty groups
    return Object.fromEntries(Object.entries(groups).filter(([_, items]) => items.length > 0));
});

// Flat array of all items for Shift+Click logic
const flatItems = computed(() => {
    let result = [];
    Object.values(groupedTrashed.value).forEach(items => {
        result = result.concat(items);
    });
    return result;
});

const isAllSelected = computed(() => {
    return props.trashed.length > 0 && selectedIds.value.length === props.trashed.length;
});

const toggleSelectAll = () => {
    if (isAllSelected.value) {
        selectedIds.value = [];
    } else {
        selectedIds.value = props.trashed.map(item => item.id);
    }
    lastSelectedIndex.value = null;
};

const toggleSelect = (item, event) => {
    const index = flatItems.value.findIndex(i => i.id === item.id);
    
    if (event.shiftKey && lastSelectedIndex.value !== null) {
        // Shift + Click logic
        const start = Math.min(index, lastSelectedIndex.value);
        const end = Math.max(index, lastSelectedIndex.value);
        
        const idsToSelect = flatItems.value.slice(start, end + 1).map(i => i.id);
        
        // Add to selectedIds without duplicates
        selectedIds.value = [...new Set([...selectedIds.value, ...idsToSelect])];
    } else {
        // Normal click
        const idIndex = selectedIds.value.indexOf(item.id);
        if (idIndex === -1) {
            selectedIds.value.push(item.id);
        } else {
            selectedIds.value.splice(idIndex, 1);
        }
        lastSelectedIndex.value = index;
    }
};

// Context Menu State
const contextMenu = ref({
    show: false,
    x: 0,
    y: 0,
    item: null
});

const openContextMenu = (event, item) => {
    // If clicking on an item that isn't selected, select only this item
    if (!selectedIds.value.includes(item.id)) {
        selectedIds.value = [item.id];
    }
    
    // Adjust position to avoid overflow
    let x = event.clientX;
    let y = event.clientY;
    
    if (window.innerWidth - x < 200) {
        x = window.innerWidth - 200;
    }
    
    if (window.innerHeight - y < 150) {
        y = window.innerHeight - 150;
    }
    
    contextMenu.value = {
        show: true,
        x: x,
        y: y,
        item: item
    };
};

const closeContextMenu = () => {
    contextMenu.value.show = false;
};

onMounted(() => {
    document.addEventListener('click', closeContextMenu);
});

onUnmounted(() => {
    document.removeEventListener('click', closeContextMenu);
});

// Actions
const restoreSelected = () => {
    if (selectedIds.value.length === 0) return;
    
    router.post('/recycle-bin/restore', { ids: selectedIds.value }, {
        preserveScroll: true,
        onSuccess: () => {
            selectedIds.value = [];
            closeContextMenu();
        }
    });
};

const forceDeleteSelected = () => {
    if (selectedIds.value.length === 0) return;
    
    Swal.fire({
        title: 'Hapus Permanen?',
        text: `Anda akan menghapus ${selectedIds.value.length} item secara permanen. Tindakan ini tidak dapat dibatalkan!`,
        icon: 'error',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Hapus Permanen'
    }).then((result) => {
        if (result.isConfirmed) {
            router.post('/recycle-bin/force-delete', { ids: selectedIds.value }, {
                preserveScroll: true,
                onSuccess: () => {
                    selectedIds.value = [];
                    closeContextMenu();
                }
            });
        } else {
            closeContextMenu();
        }
    });
};

const emptyTrash = () => {
    Swal.fire({
        title: 'Kosongkan Recycle Bin?',
        text: 'Semua item di Recycle Bin akan dihapus secara permanen!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Kosongkan'
    }).then((result) => {
        if (result.isConfirmed) {
            router.post('/recycle-bin/empty', {}, {
                preserveScroll: true,
                onSuccess: () => selectedIds.value = []
            });
        }
    });
};

const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
};
</script>

<template>
    <AppLayout>
        <Head title="Recycle Bin - Sierra 2025" />

        <div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
            <div>
                <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight leading-none mb-2">Recycle Bin</h2>
                <p class="text-slate-500 italic text-sm">Kembalikan data yang terhapus atau bersihkan secara permanen.</p>
            </div>
            
            <div class="flex flex-wrap gap-2">
                <div v-if="selectedIds.length > 0" class="flex items-center gap-2 mr-4 bg-blue-50 px-4 py-2 rounded-xl border border-blue-100 fade-in">
                    <span class="text-sm font-bold text-blue-800">{{ selectedIds.length }} item terpilih</span>
                    <div class="w-px h-4 bg-blue-200 mx-2"></div>
                    <button @click="restoreSelected" class="text-blue-600 hover:text-blue-800 text-sm font-bold flex items-center gap-1 transition">
                        <i class="fas fa-undo"></i> Restore
                    </button>
                    <button @click="forceDeleteSelected" class="text-red-500 hover:text-red-700 text-sm font-bold flex items-center gap-1 transition ml-2">
                        <i class="fas fa-trash-alt"></i> Hapus
                    </button>
                </div>
                
                <button v-if="props.trashed.length > 0" @click="emptyTrash" class="bg-red-50 text-red-600 px-4 py-2 rounded-xl font-bold hover:bg-red-100 border border-red-200 transition flex items-center text-sm">
                    <i class="fas fa-dumpster mr-2"></i> Kosongkan
                </button>
            </div>
        </div>

        <div v-if="props.trashed.length === 0" class="glass-card rounded-3xl p-12 text-center shadow-sm border border-slate-100 flex flex-col items-center justify-center">
            <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-trash text-4xl text-slate-300"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-700 mb-2">Recycle Bin Kosong</h3>
            <p class="text-slate-500">Belum ada data yang dihapus.</p>
        </div>

        <div v-else class="glass-card rounded-3xl overflow-hidden shadow-sm border border-slate-100 bg-white">
            <!-- Header List -->
            <div class="flex items-center px-6 py-4 bg-slate-50 border-b border-slate-100 select-none">
                <div class="w-10">
                    <input type="checkbox" :checked="isAllSelected" @change="toggleSelectAll" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                </div>
                <div class="w-32 font-bold text-xs uppercase text-slate-500 tracking-wider">Tipe Data</div>
                <div class="flex-1 font-bold text-xs uppercase text-slate-500 tracking-wider">Keterangan</div>
                <div class="w-48 font-bold text-xs uppercase text-slate-500 tracking-wider text-right">Waktu Dihapus</div>
            </div>

            <!-- Grouped Lists -->
            <div v-for="(items, groupName) in groupedTrashed" :key="groupName">
                <div class="px-6 py-2 bg-slate-100/50 border-b border-slate-100 text-xs font-bold text-slate-600">
                    {{ groupName }} ({{ items.length }})
                </div>
                <div class="divide-y divide-slate-50 select-none">
                    <div v-for="item in items" :key="item.id" 
                         @contextmenu.prevent="openContextMenu($event, item)"
                         :class="['flex items-center px-6 py-3 transition hover:bg-slate-50 group cursor-default', selectedIds.includes(item.id) ? 'bg-blue-50/50' : '']">
                        
                        <div class="w-10">
                            <input type="checkbox" :checked="selectedIds.includes(item.id)" @click.stop="toggleSelect(item, $event)" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer pointer-events-auto">
                        </div>
                        
                        <div class="w-32" @click.stop="toggleSelect(item, $event)">
                            <span class="inline-block px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider"
                                  :class="{
                                      'bg-blue-100 text-blue-700': item.type === 'kemasan_masuk',
                                      'bg-orange-100 text-orange-700': item.type === 'kemasan_keluar',
                                      'bg-teal-100 text-teal-700': item.type === 'galon_masuk',
                                      'bg-rose-100 text-rose-700': item.type === 'galon_keluar'
                                  }">
                                {{ item.type_label }}
                            </span>
                        </div>
                        
                        <div class="flex-1 pr-4" @click.stop="toggleSelect(item, $event)">
                            <p class="text-sm font-bold text-slate-800">{{ item.description }}</p>
                        </div>
                        
                        <div class="w-48 text-right" @click.stop="toggleSelect(item, $event)">
                            <span class="text-xs text-slate-500 font-medium">{{ formatDate(item.deleted_at) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Custom Context Menu -->
        <div v-if="contextMenu.show" 
             :style="{ top: contextMenu.y + 'px', left: contextMenu.x + 'px' }" 
             class="fixed z-50 bg-white rounded-xl shadow-xl border border-slate-200 py-1 w-48 overflow-hidden fade-in"
             @click.stop>
            <div class="px-3 py-2 border-b border-slate-100 bg-slate-50">
                <span class="text-xs font-bold text-slate-500 uppercase">{{ selectedIds.length }} item dipilih</span>
            </div>
            <button @click="restoreSelected" class="w-full text-left px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-600 transition flex items-center">
                <i class="fas fa-undo w-5 mr-2"></i> Restore Data
            </button>
            <button @click="forceDeleteSelected" class="w-full text-left px-4 py-2.5 text-sm font-bold text-red-600 hover:bg-red-50 transition flex items-center">
                <i class="fas fa-trash-alt w-5 mr-2"></i> Hapus Permanen
            </button>
        </div>
    </AppLayout>
</template>

<style scoped>
.fade-in {
    animation: fadeIn 0.15s ease-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
</style>

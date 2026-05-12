<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\KemasanMasuk;
use App\Models\KemasanKeluar;
use App\Models\GalonMasuk;
use App\Models\GalonKeluar;
use Carbon\Carbon;

class TrashController extends Controller
{
    public function index()
    {
        $trashed = collect();

        KemasanMasuk::onlyTrashed()->get()->each(function ($item) use (&$trashed) {
            $trashed->push([
                'id' => 'kemasan_masuk_' . $item->id,
                'real_id' => $item->id,
                'type' => 'kemasan_masuk',
                'type_label' => 'Kemasan Masuk',
                'description' => ($item->nama_penerima ?? $item->nama_pengirim ?? 'Unknown') . ' - ' . $item->deskripsi_barang . ' (' . $item->satuan_dus . ' dus)',
                'deleted_at' => $item->deleted_at,
                'deleted_at_formatted' => $item->deleted_at->format('Y-m-d H:i:s'),
                'time_group' => $this->getTimeGroup($item->deleted_at)
            ]);
        });

        KemasanKeluar::onlyTrashed()->get()->each(function ($item) use (&$trashed) {
            $trashed->push([
                'id' => 'kemasan_keluar_' . $item->id,
                'real_id' => $item->id,
                'type' => 'kemasan_keluar',
                'type_label' => 'Kemasan Keluar',
                'description' => ($item->nama_penerima ?? 'Unknown') . ' - ' . $item->deskripsi_barang . ' (' . $item->satuan_dus . ' dus)',
                'deleted_at' => $item->deleted_at,
                'deleted_at_formatted' => $item->deleted_at->format('Y-m-d H:i:s'),
                'time_group' => $this->getTimeGroup($item->deleted_at)
            ]);
        });

        GalonMasuk::onlyTrashed()->get()->each(function ($item) use (&$trashed) {
            $trashed->push([
                'id' => 'galon_masuk_' . $item->id,
                'real_id' => $item->id,
                'type' => 'galon_masuk',
                'type_label' => 'Galon Masuk',
                'description' => ($item->nama_penerima ?? $item->nama_pengirim ?? 'Unknown') . ' - ' . $item->deskripsi_barang . ' (' . $item->satuan_galon . ' galon)',
                'deleted_at' => $item->deleted_at,
                'deleted_at_formatted' => $item->deleted_at->format('Y-m-d H:i:s'),
                'time_group' => $this->getTimeGroup($item->deleted_at)
            ]);
        });

        GalonKeluar::onlyTrashed()->get()->each(function ($item) use (&$trashed) {
            $trashed->push([
                'id' => 'galon_keluar_' . $item->id,
                'real_id' => $item->id,
                'type' => 'galon_keluar',
                'type_label' => 'Galon Keluar',
                'description' => ($item->kebutuhan_peruntukan ?? 'Unknown') . ' - ' . $item->deskripsi_barang . ' (' . $item->satuan_galon . ' galon)',
                'deleted_at' => $item->deleted_at,
                'deleted_at_formatted' => $item->deleted_at->format('Y-m-d H:i:s'),
                'time_group' => $this->getTimeGroup($item->deleted_at)
            ]);
        });

        $trashed = $trashed->sortByDesc('deleted_at')->values()->all();

        return Inertia::render('RecycleBin', [
            'trashed' => $trashed
        ]);
    }

    private function getTimeGroup($date)
    {
        if ($date->isToday()) return 'Hari ini';
        if ($date->isYesterday()) return 'Kemarin';
        return 'Lebih Lama';
    }

    private function getModelClass($type)
    {
        return match($type) {
            'kemasan_masuk' => KemasanMasuk::class,
            'kemasan_keluar' => KemasanKeluar::class,
            'galon_masuk' => GalonMasuk::class,
            'galon_keluar' => GalonKeluar::class,
            default => null
        };
    }

    public function restoreBulk(Request $request)
    {
        $ids = $request->input('ids', []);
        foreach ($ids as $fullId) {
            list($type, $id) = $this->parseId($fullId);
            $modelClass = $this->getModelClass($type);
            if ($modelClass) {
                $modelClass::onlyTrashed()->where('id', $id)->restore();
            }
        }
        return redirect()->back()->with('success', count($ids) . ' data berhasil di-restore');
    }

    public function forceDeleteBulk(Request $request)
    {
        $ids = $request->input('ids', []);
        foreach ($ids as $fullId) {
            list($type, $id) = $this->parseId($fullId);
            $modelClass = $this->getModelClass($type);
            if ($modelClass) {
                $modelClass::onlyTrashed()->where('id', $id)->forceDelete();
            }
        }
        return redirect()->back()->with('success', count($ids) . ' data berhasil dihapus permanen');
    }

    public function emptyTrash()
    {
        KemasanMasuk::onlyTrashed()->forceDelete();
        KemasanKeluar::onlyTrashed()->forceDelete();
        GalonMasuk::onlyTrashed()->forceDelete();
        GalonKeluar::onlyTrashed()->forceDelete();

        return redirect()->back()->with('success', 'Recycle Bin berhasil dikosongkan');
    }

    private function parseId($fullId)
    {
        $parts = explode('_', $fullId);
        $id = array_pop($parts);
        $type = implode('_', $parts);
        return [$type, $id];
    }
}

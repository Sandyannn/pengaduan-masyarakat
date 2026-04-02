<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengaduan::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tgl_awal') && $request->filled('tgl_akhir')) {
            $query->whereBetween('tg_pengaduan', [$request->tgl_awal, $request->tgl_akhir]);
        }

        if ($request->filled('search')) {
            $query->where('isi_laporan', 'like', '%' . $request->search . '%');
        }

        $laporans = $query->latest()->get();

        return view('masyarakat.laporan.index', compact('laporans'));
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::with(['tanggapans.user'])->findOrFail($id);

    return view('masyarakat.laporan.show', compact('pengaduan'));
    }
}

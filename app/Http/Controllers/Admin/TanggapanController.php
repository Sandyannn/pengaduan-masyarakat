<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tanggapan;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TanggapanController extends Controller
{
    public function updateStatus($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->update(['status' => 'proses']);

        return redirect()->back()->with('success', 'Laporan berhasil diperbarui ke status PROSES.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'pengaduan_id' => 'required|exists:pengaduans,id',
            'isi_tanggapan' => 'required|string',
        ]);

        DB::transaction(function () use ($request) {
            Tanggapan::create([
                'pengaduan_id'  => $request->pengaduan_id,
                'user_id'       => Auth::id(),
                'isi_tanggapan' => $request->isi_tanggapan,
                'tg_tanggapan'  => now(),
            ]);

            $pengaduan = Pengaduan::findOrFail($request->pengaduan_id);
            $pengaduan->update(['status' => 'selesai']);
        });

        return redirect()->back()->with('success', 'Tanggapan berhasil dikirim dan status laporan SELESAI!');
    }
}

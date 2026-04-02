<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    public function index()
    {
        $pengaduans = Pengaduan::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('masyarakat.pengaduan.index', compact('pengaduans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'isi_laporan' => 'required|string|min:10',
            'foto' => 'required|image|mimes:jpeg,png,jpg', 
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('pengaduan', 'public');
        }

        Pengaduan::create([
            'user_id' => Auth::id(),
            'tg_pengaduan' => now(), 
            'isi_laporan' => $request->isi_laporan,
            'foto' => $fotoPath,
            'status' => 'dikirim',
        ]);

        return redirect()->back()->with('success', 'Laporan Anda berhasil dikirim!');
    }
}

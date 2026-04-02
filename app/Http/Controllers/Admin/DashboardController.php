<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'total_laporan'     => Pengaduan::count(),
            'total_masyarakat'  => User::where('role', 'masyarakat')->count(),
            'total_petugas'     => User::where('role', 'petugas')->count(),
            'status_dikirim'    => Pengaduan::where('status', 'dikirim')->count(),
            'status_proses'     => Pengaduan::where('status', 'proses')->count(),
            'status_selesai'    => Pengaduan::where('status', 'selesai')->count(),
        ];

        return view('admin.dashboard', compact('data'));
    }
}

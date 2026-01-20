<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Dashboard Admin
     */
   public function admin(Request $request)
{
    // Total akun login
    $totalUsers = User::count();

    // Total data siswa (tabel siswa)
    $totalSiswa = Siswa::count();

    // Role aktif (dari session)
    $currentRole = session('role');

    return view('admin.dashboard', compact(
        'totalUsers',
        'totalSiswa',
        'currentRole'
    ));
}
    /**
     * Dashboard Kepala Sekolah
     */
    public function siswa(Request $request)
    {
        return view('siswa.dashboard');
    }
}

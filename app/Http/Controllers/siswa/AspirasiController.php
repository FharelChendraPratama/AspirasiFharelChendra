<?php

namespace App\Http\Controllers\siswa;

use App\Http\Controllers\Controller;
use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AspirasiController extends Controller
{
    private function siswaId()
    {
        if (!session()->has('siswa_id')) {
            abort(401, 'Siswa belum login');
        }

        return session('siswa_id');
    }
    public function index(Request $request)
    {
        // 🔥 ambil ID SISWA dari USER LOGIN
      $siswaId = $this->siswaId();

        $query = Aspirasi::with(['inputAspirasi', 'kategori'])
            ->where('siswas_id', $siswaId);

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        // Search
        if ($request->filled('search')) {
            $query->whereHas('inputAspirasi', function ($q) use ($request) {
                $q->where('lokasi', 'like', '%' . $request->search . '%')
                  ->orWhere('keterangan', 'like', '%' . $request->search . '%');
            });
        }

        $aspirasis = $query->latest()->paginate(10);
        $kategoris = Kategori::all();

        $stats = [
            'total'    => Aspirasi::where('siswas_id', $siswaId)->count(),
            'menunggu' => Aspirasi::where('siswas_id', $siswaId)->where('status', 'Menunggu')->count(),
            'proses'   => Aspirasi::where('siswas_id', $siswaId)->where('status', 'Proses')->count(),
            'selesai'  => Aspirasi::where('siswas_id', $siswaId)->where('status', 'Selesai')->count(),
        ];

        return view('siswa.aspirasi.index', compact(
            'aspirasis',
            'kategoris',
            'stats'
        ));
    }

    public function show(Aspirasi $aspirasi)
    {
        $siswaId = Auth::user()->siswa->id;

        if ($aspirasi->siswas_id !== $siswaId) {
            abort(403);
        }

        $aspirasi->load(['inputAspirasi', 'kategori']);

        return view('siswa.aspirasi.show', compact('aspirasi'));
    }
}

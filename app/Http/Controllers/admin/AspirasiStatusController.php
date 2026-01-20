<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Aspirasi;
use Illuminate\Http\Request;

class AspirasiStatusController extends Controller
{
    public function index()
    {
        $aspirasis = Aspirasi::with(['siswa', 'kategori', 'inputAspirasi'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.aspirasi-status.index', compact('aspirasis'));
    }

    public function update(Request $request, Aspirasi $aspirasi)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Proses,Selesai',
            'feedback' => 'nullable|string'
        ]);

        $aspirasi->update([
            'status' => $request->status,
            'feedback' => $request->feedback
        ]);

        return redirect()->route('admin.aspirasi-status.index')
            ->with('success', 'Status aspirasi berhasil diperbarui!');
    }
}

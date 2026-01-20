<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\InputAspirasi;
use App\Models\Kategori;
use App\Models\Aspirasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InputAspirasiController extends Controller
{
    private function siswaId()
{
    return session('siswa_id');
}

   public function index()
{
    $inputAspirasis = InputAspirasi::with([
            'siswa',
            'kategori',
            'aspirasi' // 🔥 INI YANG KAMU LEWATKAN
        ])
        ->where('siswas_id', $this->siswaId())
        ->latest()
        ->get();

    return view('siswa.input-aspirasi.index', compact('inputAspirasis'));
}



    public function create()
    {
        $kategoris = Kategori::all();
        return view('siswa.input-aspirasi.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategoris_id' => 'required|exists:kategoris,id',
            'lokasi'       => 'required|string|max:50',
            'kamera'       => 'required|string',
            'keterangan'   => 'required|string|max:255',
        ]);

        /* =============================
         | PROSES GAMBAR BASE64
         ============================= */
        if (!preg_match('/^data:image\/(\w+);base64,/', $validated['kamera'], $type)) {
            return back()->withErrors(['kamera' => 'Format gambar tidak valid'])->withInput();
        }

        $imageData = base64_decode(substr($validated['kamera'], strpos($validated['kamera'], ',') + 1));

        if ($imageData === false) {
            return back()->withErrors(['kamera' => 'Gagal memproses gambar'])->withInput();
        }

        $filename = 'aspirasi_' . $this->siswaId() . '_' . time() . '.' . strtolower($type[1]);
        Storage::disk('public')->put("aspirasi/{$filename}", $imageData);

        /* =============================
         | SIMPAN INPUT ASPIRASI
         ============================= */
        $inputAspirasi = InputAspirasi::create([
            'siswas_id'    => $this->siswaId(),
            'kategoris_id' => $validated['kategoris_id'],
            'tanggal'      => now()->toDateString(), // ✅ AUTO TANGGAL HARI INI
            'lokasi'       => $validated['lokasi'],
            'kamera'       => $filename,
            'keterangan'   => $validated['keterangan'],
        ]);

        /* =============================
         | AUTO CREATE ASPIRASI
         ============================= */
        Aspirasi::create([
            'input_aspirasis_id' => $inputAspirasi->id,
            'siswas_id'          => $this->siswaId(),
            'kategoris_id'       => $validated['kategoris_id'],
            'status'             => 'Menunggu',
            'feedback'           => null,
        ]);

        return redirect()
            ->route('siswa.input-aspirasi.index')
            ->with('success', 'Aspirasi berhasil dikirim dan menunggu peninjauan');
    }

   public function edit(InputAspirasi $inputAspirasi)
{
    if ($inputAspirasi->siswas_id !== $this->siswaId()) {
        abort(403);
    }

    $aspirasi = $inputAspirasi->aspirasi;

    // JIKA STATUS PROSES / SELESAI
    if (in_array($aspirasi->status, ['Proses', 'Selesai'])) {
        return redirect()
            ->route('siswa.input-aspirasi.index')
            ->with('success', 'Data tidak dapat diedit karena sedang dalam proses penyelesaian');
    }

    $kategoris = Kategori::all();
    return view('siswa.input-aspirasi.edit', compact('inputAspirasi', 'kategoris'));
}


    public function update(Request $request, InputAspirasi $inputAspirasi)
    {
        if ($inputAspirasi->siswas_id !== $this->siswaId()) {
            abort(403);
        }

        $validated = $request->validate([
            'kategoris_id' => 'required|exists:kategoris,id',
            'lokasi'       => 'required|string|max:50',
            'kamera'       => 'nullable|string',
            'keterangan'   => 'required|string|max:255',
        ]);

        /* =============================
         | JIKA ADA GAMBAR BARU
         ============================= */
        if ($request->filled('kamera')) {
            if (!preg_match('/^data:image\/(\w+);base64,/', $validated['kamera'], $type)) {
                return back()->withErrors(['kamera' => 'Format gambar tidak valid'])->withInput();
            }

            $imageData = base64_decode(substr($validated['kamera'], strpos($validated['kamera'], ',') + 1));

            if ($imageData === false) {
                return back()->withErrors(['kamera' => 'Gagal memproses gambar'])->withInput();
            }

            // Hapus gambar lama
            if ($inputAspirasi->kamera && Storage::disk('public')->exists("aspirasi/{$inputAspirasi->kamera}")) {
                Storage::disk('public')->delete("aspirasi/{$inputAspirasi->kamera}");
            }

            $filename = 'aspirasi_' . $this->siswaId() . '_' . time() . '.' . strtolower($type[1]);
            Storage::disk('public')->put("aspirasi/{$filename}", $imageData);

            $validated['kamera'] = $filename;
        } else {
            unset($validated['kamera']);
        }

        /* =============================
         | UPDATE INPUT ASPIRASI
         ============================= */
        $inputAspirasi->update($validated);

        /* =============================
         | SYNC KE ASPIRASI
         ============================= */
        $inputAspirasi->aspirasi()->update([
            'kategoris_id' => $validated['kategoris_id'],
        ]);

        return redirect()
            ->route('siswa.input-aspirasi.index')
            ->with('success', 'Input Aspirasi berhasil diperbarui');
    }

    public function destroy(InputAspirasi $inputAspirasi)
    {
        if ($inputAspirasi->siswas_id !== $this->siswaId()) {
            abort(403);
        }

        if ($inputAspirasi->kamera && Storage::disk('public')->exists('aspirasi/' . $inputAspirasi->kamera)) {
            Storage::disk('public')->delete('aspirasi/' . $inputAspirasi->kamera);
        }

        $inputAspirasi->delete();

        return redirect()->route('siswa.input-aspirasi.index')
            ->with('success', 'Input Aspirasi berhasil dihapus');
    }
}

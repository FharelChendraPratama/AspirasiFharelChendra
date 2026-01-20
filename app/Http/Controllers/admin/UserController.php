<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('siswa')->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

  public function store(Request $request)
{
    $rules = [
        'name'     => 'required|string|max:255',
        'username' => 'required|string|max:255|unique:users',
        'password' => 'required|string|min:8',
        'role'     => 'required|in:admin,siswa',
    ];

    if ($request->role === 'siswa') {
        $rules['nis']     = 'required|string|unique:siswas,nis';
        $rules['kelas']   = 'required|in:X,XI,XII';
        $rules['jurusan'] = 'required|string|max:50';
    }

    $validated = $request->validate($rules);

    DB::beginTransaction();
    try {
        $userData = [
            'name'     => $validated['name'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
        ];

        // Kalau siswa, buat data siswa dulu
        if ($validated['role'] === 'siswa') {
            $siswa = Siswa::create([
                'name'    => $validated['name'],
                'nis'     => $validated['nis'],
                'kelas'   => $validated['kelas'],
                'jurusan' => $validated['jurusan'],
            ]);

            // Hubungkan user dengan siswa
            $userData['siswas_id'] = $siswa->id;
        }

        User::create($userData);

        DB::commit();
        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dibuat');
    } catch (\Exception $e) {
        DB::rollback();
        return back()->withInput()
            ->with('error', 'Gagal membuat user: ' . $e->getMessage());
    }
}

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $rules = [
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'password' => 'nullable|string|min:8',
            'role'     => 'required|in:admin,siswa',
        ];

        if ($request->role === 'siswa' && $user->siswa) {
            $rules['nis']     = 'required|string|unique:siswas,nis,' . $user->siswa->id;
            $rules['kelas']   = 'required|string|max:10';
            $rules['jurusan'] = 'required|string|max:50';
        }

        $validated = $request->validate($rules);

        DB::beginTransaction();
        try {
            $userData = [
                'name'     => $validated['name'],
                'username' => $validated['username'],
                'role'     => $validated['role'],
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($validated['password']);
            }

            if ($user->siswa) {
                $user->siswa->update([
                    'name'    => $validated['name'],
                    'nis'     => $validated['nis'],
                    'kelas'   => $validated['kelas'],
                    'jurusan' => $validated['jurusan'],
                ]);
            }

            $user->update($userData);

            DB::commit();
            return redirect()->route('admin.users.index')
                ->with('success', 'User berhasil diupdate');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()
                ->with('error', 'Gagal update user: ' . $e->getMessage());
        }
    }

    public function destroy(User $user)
    {
        try {
            $user->delete();
            return redirect()->route('admin.users.index')
                ->with('success', 'User berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal hapus user: ' . $e->getMessage());
        }
    }
}

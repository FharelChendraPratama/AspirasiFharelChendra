<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'login_as' => 'required|in:admin,siswa',
        ]);

        // =====================
        // LOGIN ADMIN
        // =====================
        if ($request->login_as === 'admin') {
            if (Auth::attempt([
                'username' => $request->username,
                'password' => $request->password,
            ], $request->filled('remember'))) {

                $request->session()->regenerate();
                session(['role' => 'admin']);

                return redirect()->route('admin.dashboard');
            }

            return back()->withErrors([
                'username' => 'Username atau password admin salah'
            ])->withInput();
        }

        // =====================
        // LOGIN SISWA (NISN)
        // =====================
        $siswa = Siswa::where('nisn', $request->username)->first();

        if (!$siswa || !Hash::check($request->password, $siswa->password)) {
            return back()->withErrors([
                'username' => 'NISN atau password siswa salah'
            ])->withInput();
        }

        // SIMPAN SESSION SISWA
        session([
            'login_siswa' => true,
            'siswa_id'    => $siswa->id,
            'siswa_name'  => $siswa->name,
            'role'        => 'siswa',
        ]);

        return redirect()->route('siswa.dashboard');

    }

    public function logout(Request $request)
    {
        Auth::logout();

        session()->flush();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

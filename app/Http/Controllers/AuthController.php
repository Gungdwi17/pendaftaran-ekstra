<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Tampilkan form login guru
     */
    public function showGuruLogin()
    {
        return view('auth.login-guru');
    }

    /**
     * Proses login guru
     */
    public function loginGuru(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if ($user) {
            $storedPassword = $user->getAuthPassword();
            $passwordInfo = password_get_info($storedPassword);

            if ($passwordInfo['algo'] !== PASSWORD_BCRYPT) {
                $plainPassword = $credentials['password'];

                if ($passwordInfo['algo'] !== 0 && password_verify($plainPassword, $storedPassword)) {
                    $user->forceFill(['password' => Hash::make($plainPassword)])->save();
                } elseif ($passwordInfo['algo'] === 0 && hash_equals($storedPassword, $plainPassword)) {
                    $user->forceFill(['password' => Hash::make($plainPassword)])->save();
                }
            }
        }

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Cek apakah user adalah guru
            if ($user->role === 'guru') {
                $request->session()->regenerate();
                return redirect()->intended('/dashboard/guru');
            }
            
            // Jika bukan guru, logout
            Auth::logout();
            return back()->withErrors([
                'email' => 'Anda tidak memiliki akses sebagai guru.',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    /**
     * Tampilkan form login siswa
     */
    public function showSiswaLogin()
    {
        return view('auth.login-siswa');
    }

    /**
     * Proses login siswa
     */
    public function loginSiswa(Request $request)
    {
        // Login bisa menggunakan email atau NIS
        $loginField = $request->input('login'); // bisa email atau NIS
        $password = $request->input('password');

        $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        // Coba login dengan email
        $user = User::where('email', $loginField)
                    ->orWhere('nis', $loginField)
                    ->first();

        if ($user && $user->role === 'siswa' && Auth::attempt(['email' => $user->email, 'password' => $password])) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard/siswa');
        }

        return back()->withErrors([
            'login' => 'Email/NIS atau password salah, atau Anda bukan siswa.',
        ])->onlyInput('login');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }
}

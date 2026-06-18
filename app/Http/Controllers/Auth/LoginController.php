<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login_input' => 'required|string',
            'password'    => 'required|string',
        ]);

        $loginInput = trim($request->input('login_input'));
        $password = $request->input('password');

        if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            return $this->loginWithEmail($loginInput, $password, $request);
        }

        return $this->loginWithKodeUnik($loginInput, $password, $request);
    }

    private function loginWithEmail(string $email, string $password, Request $request)
    {
        $user = User::where('email', $email)->first();

        if (!$user) {
            Log::warning('Login gagal: email tidak ditemukan', ['email' => $email]);
            return $this->loginFailed($request);
        }

        if ($user->role !== 'admin') {
            Log::warning('Login gagal: email bukan role admin', ['email' => $email, 'role' => $user->role]);

            if ($user->isPerusahaan()) {
                return back()->withErrors([
                    'login_error' => 'Akun ini adalah akun perusahaan. Silakan gunakan Kode Unik DUDI untuk login.',
                ])->onlyInput('login_input');
            }

            return $this->loginFailed($request);
        }

        if ($password !== $user->password) {
            Log::warning('Login gagal: password admin salah', ['email' => $email]);
            return $this->loginFailed($request);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        Log::info('Login admin berhasil', ['email' => $email, 'user_id' => $user->id]);
        return redirect()->to('/dashboard');
    }

    private function loginWithKodeUnik(string $kode, string $password, Request $request)
    {
        $dudi = \App\Models\Dudi::where('kode_dudi', $kode)->first();

        if (!$dudi) {
            Log::warning('Login gagal: kode unik tidak ditemukan', ['kode' => $kode]);
            return $this->loginFailed($request);
        }

        $user = $dudi->users()->first();

        if (!$user) {
            Log::warning('Login gagal: DUDI tidak memiliki akun terhubung', ['kode' => $kode, 'dudi_id' => $dudi->id]);
            return back()->withErrors([
                'login_error' => 'Perusahaan ini belum memiliki akun login. Hubungi admin.',
            ])->onlyInput('login_input');
        }

        if ($user->role !== 'perusahaan') {
            Log::warning('Login gagal: akun terhubung bukan role perusahaan', [
                'kode' => $kode, 'user_id' => $user->id, 'role' => $user->role,
            ]);
            return $this->loginFailed($request);
        }

        $passwordCocok = ($password === $user->password) || ($password === $dudi->password_bawaan);

        if (!$passwordCocok) {
            Log::warning('Login gagal: password perusahaan salah', ['kode' => $kode, 'dudi_id' => $dudi->id]);
            return $this->loginFailed($request);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        session(['perusahaan_dudi_id' => $dudi->id]);

        Log::info('Login perusahaan berhasil', [
            'kode' => $kode, 'dudi_id' => $dudi->id, 'user_id' => $user->id,
        ]);
        return redirect()->to('/perusahaan/dashboard');
    }

    private function loginFailed(Request $request)
    {
        return back()->withErrors([
            'login_error' => 'Email/Kode unik atau password salah!',
        ])->onlyInput('login_input');
    }

    public function logout(Request $request)
    {
        try {
            $role = Auth::user()?->role;

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            Log::info('Logout berhasil', ['role' => $role]);
            return redirect('/');
        } catch (\Exception $e) {
            Log::error('Gagal logout', ['error' => $e->getMessage()]);
            return redirect('/')->with('error', 'Gagal logout: ' . $e->getMessage());
        }
    }
}

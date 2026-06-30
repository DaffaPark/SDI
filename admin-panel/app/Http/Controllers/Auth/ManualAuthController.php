<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\User;

class ManualAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
{   
    $authBaseUrl = rtrim(env('AUTH_SERVICE_URL', config('services.auth_service.url')), '/');

    $response = Http::withOptions([
        'proxy' => '',        // bypass proxy
        'verify' => false,    
    ])->post($authBaseUrl . '/auth/login', [

        'username' => $request->username,
        'password' => $request->password,
    ]);

    if ($response->failed()) {
        return back()->withErrors(['error' => 'Login gagal: ' . $response->body()]);
    }

    $data = $response->json();
    \Log::info('Login response:', $data); // tambahkan ini
    session()->put('id_pegawai', $data['id_pegawai']);

    // Simpan session
    session()->put('access_token', $data['access_token']);
    \Log::info('Token saved in session:', ['token' => session('access_token')]);
    session()->put('id_pegawai', $data['id_pegawai']);
    session()->put('id_level', $data['level']);
    session()->put('nama', $data['nama']);

    // Simpan/refresh user lokal berdasarkan username, sesuai tabel `user` di sdm.sql
    $user = User::firstOrNew(['username' => $data['username'] ?? $request->username]);
    $user->NIK = $user->NIK ?? '0';
    $user->id_pegawai = (int) ($data['id_pegawai'] ?? $user->id_pegawai ?? 0);
    $user->id_level = (int) ($data['level'] ?? $user->id_level ?? 0);
    $user->id_unit = (string) ($user->id_unit ?? '0');
    $user->login_online = 1;
    $user->ket = $user->ket ?? null;
    $user->id_komponen = (int) ($user->id_komponen ?? 0);

    if (!$user->exists) {
        // Password hanya dipakai sebagai placeholder untuk akun baru.
        // Akun hasil migrasi tetap mempertahankan password lamanya.
        $user->password = bcrypt(Str::random(40));
    }

    $user->save();

    Auth::login($user);

    // ✅ Redirect berdasarkan level: hanya level 7 dan 8 ke dashboard admin
    if ($data['level'] == 7 || $data['level'] == 8) {
        return redirect('/dashboard');
    } else {
        return redirect('/karyawan/dashboard');
    }
}
    public function logout(Request $request)
{
    // Hapus session yang terkait autentikasi JWT
    session()->forget(['access_token', 'refresh_token', 'roles', 'id_pegawai', 'id_level']);
    
    // Logout dari Laravel
    Auth::logout();
    
    // Invalidate session dan regenerate token CSRF
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Redirect ke halaman login (atau halaman utama)
    return redirect('/login');
}
}

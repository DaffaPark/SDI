<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\UserAttribute;

class ManualAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
{   
    $response = Http::withOptions([
        'proxy' => '',        // bypass proxy
        'verify' => false,    
    ])->post(env('AUTH_SERVICE_URL') . '/auth/login', [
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
    session()->put('id_pegawai', $data['id_pegawai']);
    session()->put('id_level', $data['level']);
    session()->put('nama', $data['nama']);

    // Simpan user ke database lokal
    $user = User::updateOrCreate(
        ['email' => $data['id_pegawai'] . '@rsib.com'],
        [
            'name' => $data['nama'] ?? $request->username,
            'password' => bcrypt(uniqid()),
            'access_token' => $data['access_token'],
        ]
    );

    Auth::loginUsingId($user->id);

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
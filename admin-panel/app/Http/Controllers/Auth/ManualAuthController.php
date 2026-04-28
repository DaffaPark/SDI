<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ManualAuthController extends Controller
{
    public function showLoginForm()
    {
        // Tidak ada redirect otomatis agar tidak terjadi loop
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $response = Http::asForm()->post(
            config('services.keycloak.base_url') . '/realms/' . config('services.keycloak.realm') . '/protocol/openid-connect/token',
            [
                'grant_type' => 'password',
                'client_id' => config('services.keycloak.client_id'),
                'client_secret' => config('services.keycloak.client_secret'),
                'username' => $request->username,
                'password' => $request->password,
            ]
        );

        if ($response->failed()) {
            return back()->withErrors(['error' => 'Login gagal: ' . $response->body()]);
        }

        $data = $response->json();
        $tokenParts = explode('.', $data['access_token']);
        $payload = json_decode(base64_decode($tokenParts[1]), true);
        $roles = $payload['realm_access']['roles'] ?? [];

        // Simpan session
        session()->put('access_token', $data['access_token']);
        session()->put('refresh_token', $data['refresh_token'] ?? null);
        session()->put('roles', $roles);

        // Cari id_pegawai dari API (tidak wajib)
        try {
            $pegawaiResponse = Http::withToken($data['access_token'])
                ->get(env('API_BASE_URL') . '/pegawai/cari?nik=' . $request->username);

            if ($pegawaiResponse->successful()) {
                $pegawaiData = $pegawaiResponse->json();
                if (!empty($pegawaiData) && isset($pegawaiData['id_pegawai'])) {
                    session()->put('id_pegawai', $pegawaiData['id_pegawai']);
                }
            }
        } catch (\Exception $e) {
            // Biarkan id_pegawai null
        }

        session()->save();
        session()->regenerateToken();

        // Simpan user ke database lokal
        $user = User::updateOrCreate(
            ['email' => $payload['email'] ?? $request->username],
            [
                'name' => $payload['name'] ?? $request->username,
                'password' => bcrypt(uniqid()),
                'access_token' => $data['access_token'],
                'refresh_token' => $data['refresh_token'] ?? null,
            ]
        );

        Auth::loginUsingId($user->id);

        // Redirect sesuai role
        if (in_array('admin', $roles)) {
            return redirect('/dashboard');
        } else {
            return redirect('/karyawan/dashboard');
        }
    }

    public function logout(Request $request)
    {
        session()->forget(['access_token', 'refresh_token', 'roles', 'id_pegawai']);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $logoutUrl = config('services.keycloak.base_url') . '/realms/' . config('services.keycloak.realm') . '/protocol/openid-connect/logout';
        $redirectUri = url('/');

        return redirect($logoutUrl . '?redirect_uri=' . urlencode($redirectUri));
    }
}
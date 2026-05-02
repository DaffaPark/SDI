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

        // Simpan session dasar
        session()->put('access_token', $data['access_token']);
        session()->put('refresh_token', $data['refresh_token'] ?? null);
        session()->put('roles', $roles); // tetap simpan untuk fallback

        // Cari id_pegawai berdasarkan UUID Keycloak
        $keycloakUserId = $payload['sub'] ?? null;
        $idPegawai = null;
        $idLevel = 0;

        if ($keycloakUserId) {
            $userAttrs = UserAttribute::where('keycloak_user_id', $keycloakUserId)->first();
            if ($userAttrs) {
                $idPegawai = $userAttrs->id_pegawai;
                $idLevel = (int) ($userAttrs->id_level ?? 0);
            } else {
                // Fallback untuk akun lama: cari NIK = username
                try {
                    $pegawaiResponse = Http::withToken($data['access_token'])
                        ->get(env('API_BASE_URL') . '/pegawai/cari?nik=' . $request->username);
                    if ($pegawaiResponse->successful()) {
                        $pegawaiData = $pegawaiResponse->json();
                        if (!empty($pegawaiData) && isset($pegawaiData['id_pegawai'])) {
                            $idPegawai = $pegawaiData['id_pegawai'];

                            // Simpan ke user_attributes untuk login berikutnya
                            UserAttribute::updateOrCreate(
                                ['keycloak_user_id' => $keycloakUserId],
                                [
                                    'id_pegawai' => $idPegawai,
                                    'nik' => $request->username,
                                    'id_level' => 1, // default level karyawan
                                ]
                            );
                            $idLevel = 1;
                        }
                    }
                } catch (\Exception $e) {
                    // abaikan
                }
            }
        }

        // Jika tidak punya id_level dari database, cek dari Keycloak roles (fallback)
        if ($idLevel === 0) {
            if (in_array('admin', $roles)) {
                $idLevel = 50;
            } else {
                $idLevel = 1;
            }
        }

        session()->put('id_pegawai', $idPegawai);
        session()->put('id_level', $idLevel);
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

        // Redirect berdasarkan level
        if ($idLevel >= 50) {
            return redirect('/dashboard');
        } else {
            return redirect('/karyawan/dashboard');
        }
    }

    public function logout(Request $request)
    {
        session()->forget(['access_token', 'refresh_token', 'roles', 'id_pegawai', 'id_level']);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $logoutUrl = config('services.keycloak.base_url') . '/realms/' . config('services.keycloak.realm') . '/protocol/openid-connect/logout';
        $redirectUri = url('/');

        return redirect($logoutUrl . '?redirect_uri=' . urlencode($redirectUri));
    }
}
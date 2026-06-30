<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Str;

class KeycloakController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('keycloak')->redirect();
    }

    public function callback()
    {
        $keycloakUser = Socialite::driver('keycloak')->user();
        $roles = $this->extractRoles($keycloakUser);
        $username = $keycloakUser->getNickname() ?: ($keycloakUser->getEmail() ? Str::before($keycloakUser->getEmail(), '@') : $keycloakUser->getId());

        // Cari atau buat user di database lokal berdasarkan username
        $user = User::firstOrNew(['username' => $username]);
        $user->NIK = $user->NIK ?? '0';
        $user->id_pegawai = (int) ($user->id_pegawai ?? 0);
        $user->id_level = (int) ($user->id_level ?? 0);
        $user->id_unit = (string) ($user->id_unit ?? '0');
        $user->login_online = 1;
        $user->ket = $user->ket ?? null;
        $user->id_komponen = (int) ($user->id_komponen ?? 0);

        if (!$user->exists) {
            $user->password = bcrypt(Str::random(40));
        }

        $user->save();

        // Simpan token dan role di session
        session(['access_token' => $keycloakUser->token]);
        session(['roles' => $this->extractRoles($keycloakUser)]);

        Auth::login($user);

        return redirect()->intended('/dashboard');
    }

    private function extractRoles($user)
{
    $raw = $user->getRaw();

    // Coba ambil dari realm_access
    if (isset($raw['realm_access']['roles'])) {
        return $raw['realm_access']['roles'];
    }

    // Coba dari resource_access untuk client tertentu
    if (isset($raw['resource_access']['sdi-backend']['roles'])) {
        return $raw['resource_access']['sdi-backend']['roles'];
    }

    // Jika tidak ada, log untuk debugging
    \Log::info('Keycloak raw response: ' . json_encode($raw));

    return [];
}

    public function logout()
    {
        session()->forget(['access_token', 'roles']);
        Auth::logout();

        // Redirect ke Keycloak logout
        $logoutUrl = config('services.keycloak.base_url') . '/realms/' . config('services.keycloak.realm') . '/protocol/openid-connect/logout';
        return redirect($logoutUrl . '?redirect_uri=' . urlencode(config('app.url')));
    }
}

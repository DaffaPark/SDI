<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;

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
        
        // Cari atau buat user di database lokal
        $user = User::updateOrCreate(
            ['email' => $keycloakUser->getEmail()],
            [
                'name' => $keycloakUser->getName(),
                'password' => bcrypt(uniqid()),
                'access_token' => $keycloakUser->token,
                'refresh_token' => $keycloakUser->refreshToken,
            ]
        );
        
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
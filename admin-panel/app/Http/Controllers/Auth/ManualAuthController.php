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
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $response = Http::asForm()->post(config('services.keycloak.base_url') . '/realms/' . config('services.keycloak.realm') . '/protocol/openid-connect/token', [
            'grant_type' => 'password',
            'client_id' => config('services.keycloak.client_id'),
            'client_secret' => config('services.keycloak.client_secret'),
            'username' => $request->username,
            'password' => $request->password,
        ]);

        if ($response->failed()) {
            return back()->withErrors(['error' => 'Login gagal: ' . $response->body()]);
        }

        $data = $response->json();
        
        // Parse JWT untuk dapat user info (tanpa library khusus)
        $tokenParts = explode('.', $data['access_token']);
        $payload = json_decode(base64_decode($tokenParts[1]), true);
        
        // Simpan token dan role di session
        session([
            'access_token'  => $data['access_token'],
            'refresh_token' => $data['refresh_token'] ?? null,
            'roles'         => $payload['realm_access']['roles'] ?? [],
        ]);
        
        // Simpan user ke database lokal (opsional)
        User::updateOrCreate(
            ['email' => $payload['email'] ?? $request->username],
            [
                'name' => $payload['name'] ?? $request->username,
                'password' => bcrypt(uniqid()),
                'access_token' => $data['access_token'],
                'refresh_token' => $data['refresh_token'],
            ]
        );
        
        Auth::loginUsingId(User::where('email', $payload['email'] ?? $request->username)->first()->id);
        
        return redirect('/dashboard');
    }
}
<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\UserAttribute;

class KeycloakAdminService
{
    protected $baseUrl;
    protected $realm;
    protected $clientId;
    protected $clientSecret;
    protected $adminToken;

    public function __construct()
    {
        $this->baseUrl      = config('services.keycloak.base_url');
        $this->realm        = config('services.keycloak.realm');
        $this->clientId     = env('KEYCLOAK_ADMIN_CLIENT_ID', 'sdi-admin-api');
        $this->clientSecret = env('KEYCLOAK_ADMIN_CLIENT_SECRET');
    }

    // Dapatkan token admin menggunakan client_credentials
    public function getAdminToken()
    {
        $response = Http::asForm()->post("{$this->baseUrl}/realms/{$this->realm}/protocol/openid-connect/token", [
            'grant_type'    => 'client_credentials',
            'client_id'     => $this->clientId,
            'client_secret' => $this->clientSecret,
        ]);

        if ($response->successful()) {
            $this->adminToken = $response->json()['access_token'];
            return $this->adminToken;
        }

        throw new \Exception('Gagal mendapatkan token admin: ' . $response->body());
    }

    // Ambil semua user dari realm
    public function getUsers($search = null)
    {
        $url = "{$this->baseUrl}/admin/realms/{$this->realm}/users";
        if ($search) {
            $url .= '?search=' . urlencode($search);
        }

        $response = Http::withToken($this->getAdminToken())->get($url);
        return $response->json();
    }
    
    public function getUserAttributes($keycloakUserId)
{
    return UserAttribute::firstOrCreate(
        ['keycloak_user_id' => $keycloakUserId],
        ['nik' => null, 'id_pegawai' => null, 'id_level' => null, 'id_unit' => null]
    );
}

    public function getUserById($userId)
{
    $url = "{$this->baseUrl}/admin/realms/{$this->realm}/users/{$userId}?briefRepresentation=false";
    $response = Http::withToken($this->getAdminToken())->get($url);
    if ($response->successful()) {
        return $response->json();
    }
    return null;
}

    // Buat user baru
    public function createUser(array $data)
{
    $url = "{$this->baseUrl}/admin/realms/{$this->realm}/users";

    $user = [
        'username'      => $data['username'],
        'email'         => $data['email'] ?? ($data['username'] . '@rsib.com'),
        'enabled'       => $data['enabled'] ?? true,
        'firstName'     => $data['first_name'] ?? $data['username'],
        'lastName'      => $data['last_name'] ?? '',
        'credentials'   => [
            [
                'type'      => 'password',
                'value'     => $data['password'],
                'temporary' => false,
            ],
        ],
    ];

    $response = Http::withToken($this->getAdminToken())
        ->withHeaders(['Content-Type' => 'application/json'])
        ->post($url, $user);

    if ($response->successful()) {
        $location = $response->header('Location');
        if ($location) {
            return last(explode('/', rtrim($location, '/')));
        }
        $users = $this->getUsers($data['username']);
        if (!empty($users[0]['id'])) {
            return $users[0]['id'];
        }
        throw new \Exception('User berhasil dibuat tetapi ID tidak ditemukan');
    }

    throw new \Exception('Gagal membuat user: ' . $response->body());
}

    public function updateUserAttributes($keycloakUserId, array $data)
    {
        $attrs = $this->getUserAttributes($keycloakUserId);
        $attrs->update($data);
    }

    // Update user
    public function updateUser($userId, array $data)
{
    $url = "{$this->baseUrl}/admin/realms/{$this->realm}/users/{$userId}";

    // Field dasar yang selalu dikirim
    $user = [
        'email'   => $data['email'] ?? null,
        'enabled' => isset($data['enabled']) ? (bool) $data['enabled'] : null,
        'firstName' => $data['first_name'] ?? null,
        'lastName'  => $data['last_name'] ?? null,
    ];
    // Hapus field null agar tidak menimpa yang sudah ada
    $user = array_filter($user, fn($v) => $v !== null);

    // --- Tangani atribut kustom ---
    if (!empty($data['attributes'])) {
        // Ambil user saat ini untuk mendapatkan atribut yang sudah ada
        $currentUser = $this->getUserById($userId);
        $existingAttributes = $currentUser['attributes'] ?? [];

        // Gabungkan atribut baru dengan yang lama
        $mergedAttributes = array_merge($existingAttributes, $data['attributes']);

        // Masukkan ke payload
        $user['attributes'] = $mergedAttributes;
    }

    if (!empty($user)) {
        $response = Http::withToken($this->getAdminToken())
            ->withHeaders(['Content-Type' => 'application/json'])
            ->put($url, $user);

        if (!$response->successful()) {
            throw new \Exception('Gagal update user: ' . $response->body());
        }
    }

    // Reset password hanya jika diisi
    if (!empty($data['password'])) {
        $this->resetPassword($userId, $data['password']);
    }
}

    // Reset password
    public function resetPassword($userId, $password)
    {
        $url = "{$this->baseUrl}/admin/realms/{$this->realm}/users/{$userId}/reset-password";

        $body = [
            'type'      => 'password',
            'value'     => $password,
            'temporary' => false,
        ];

        $response = Http::withToken($this->getAdminToken())
            ->withHeaders(['Content-Type' => 'application/json'])
            ->put($url, $body);

        if (!$response->successful()) {
            throw new \Exception('Gagal reset password: ' . $response->body());
        }
    }

    // Hapus user
    public function deleteUser($userId)
    {
        $url = "{$this->baseUrl}/admin/realms/{$this->realm}/users/{$userId}";

        $response = Http::withToken($this->getAdminToken())->delete($url);

        if (!$response->successful()) {
            throw new \Exception('Gagal menghapus user: ' . $response->body());
        }
    }
}
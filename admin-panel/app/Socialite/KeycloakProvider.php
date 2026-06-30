<?php

namespace App\Socialite;

use Laravel\Socialite\Two\AbstractProvider;
use Laravel\Socialite\Two\ProviderInterface;
use Laravel\Socialite\Two\User;

class KeycloakProvider extends AbstractProvider implements ProviderInterface
{
    protected $scopeSeparator = ' ';
    protected $scopes = ['openid', 'profile', 'email', 'roles'];
    protected $baseUrl;
    protected $realm;

    public function __construct($request, $clientId, $clientSecret, $redirectUrl, $baseUrl, $realm)
    {
        parent::__construct($request, $clientId, $clientSecret, $redirectUrl);
        $this->baseUrl = $baseUrl;
        $this->realm = $realm;
    }

    protected function getAuthUrl($state)
    {
        return $this->buildAuthUrlFromBase(
            $this->baseUrl . '/realms/' . $this->realm . '/protocol/openid-connect/auth',
            $state
        );
    }

    protected function getTokenUrl()
    {
        return $this->baseUrl . '/realms/' . $this->realm . '/protocol/openid-connect/token';
    }

    protected function getUserByToken($token)
    {
        $response = $this->getHttpClient()->get(
            $this->baseUrl . '/realms/' . $this->realm . '/protocol/openid-connect/userinfo',
            ['headers' => ['Authorization' => 'Bearer ' . $token]]
        );
        return json_decode($response->getBody(), true);
    }

    protected function mapUserToObject(array $user)
    {
        return (new User)->setRaw($user)->map([
            'id' => $user['sub'],
            'name' => $user['name'] ?? $user['preferred_username'],
            'email' => $user['email'],
        ]);
    }

    public function getAccessTokenResponse($code)
    {
        $response = $this->getHttpClient()->post($this->getTokenUrl(), [
            'form_params' => [
                'grant_type' => 'authorization_code',
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'redirect_uri' => $this->redirectUrl,
                'code' => $code,
            ],
        ]);
        return json_decode($response->getBody(), true);
    }
}
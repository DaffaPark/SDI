<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Socialite\KeycloakProvider;
use App\Services\ApiService;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        Socialite::extend('keycloak', function ($app) {
            $config = $app['config']['services.keycloak'];
            return new KeycloakProvider(
                $app['request'],
                $config['client_id'],
                $config['client_secret'],
                $config['redirect'],
                $config['base_url'],
                $config['realm']
            );
        });

        Http::globalOptions([
            'proxy' => '',      // ← string kosong, bukan array
            'verify' => false,
        ]);
        View::composer('karyawan.layout', function ($view) {
            $isPjForOthers = false;
            $pjPendingCount = 0;
            $idPegawai = session('id_pegawai');

            if (Auth::check() && $idPegawai) {
                try {
                    $api = app(ApiService::class);
                    $pegawaiResponse = $api->get('/pegawai?batas=5000');
                    $pegawaiList = is_array($pegawaiResponse) && isset($pegawaiResponse['data'])
                        ? $pegawaiResponse['data']
                        : $pegawaiResponse;
                    $pegawaiList = is_array($pegawaiList) ? $pegawaiList : [];

                    $subordinateIds = [];
                    foreach ($pegawaiList as $pegawai) {
                        if ((int) ($pegawai['pj'] ?? 0) === (int) $idPegawai) {
                            $subordinateIds[] = (int) ($pegawai['id_pegawai'] ?? 0);
                        }
                    }
                    $subordinateIds = array_values(array_filter(array_unique($subordinateIds)));
                    $isPjForOthers = count($subordinateIds) > 0;

                    foreach ($subordinateIds as $subordinateId) {
                        $cutiResponse = $api->getWithQuery('/cuti/pengajuan', ['id_pegawai' => $subordinateId]);
                        $cutiList = is_array($cutiResponse) && isset($cutiResponse['data']) ? $cutiResponse['data'] : $cutiResponse;
                        foreach ((array) $cutiList as $item) {
                            $status = strtolower((string) ($item['StatusKeseluruhan'] ?? $item['status_keseluruhan'] ?? 'pending'));
                            if ($status === 'pending') {
                                $pjPendingCount++;
                            }
                        }

                        $ambilResponse = $api->getWithQuery('/cuti/pengambilan', ['id_pegawai' => $subordinateId]);
                        $ambilList = is_array($ambilResponse) && isset($ambilResponse['data']) ? $ambilResponse['data'] : $ambilResponse;
                        foreach ((array) $ambilList as $item) {
                            $status = strtolower((string) ($item['Status'] ?? $item['status'] ?? 'pending'));
                            if ($status === 'pending') {
                                $pjPendingCount++;
                            }
                        }
                    }
                } catch (\Exception $e) {
                    $isPjForOthers = false;
                    $pjPendingCount = 0;
                }
            }

            $view->with('isPjForOthers', $isPjForOthers);
            $view->with('pjPendingCount', $pjPendingCount);
        });
    }
}

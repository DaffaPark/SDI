<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

/**
 * Trait PreventsDuplicateSubmission
 *
 * Mencegah duplicate submission di backend (defense layer berikutnya
 * setelah JS FormGuard di frontend).
 *
 * Mekanisme:
 * - Saat submit pertama, controller bikin "lock" di cache dengan key
 *   unik (user_id + action_name + payload_hash) untuk durasi pendek
 * - Submit ke-2 dengan payload identik dalam window waktu yang sama
 *   → otomatis ditolak
 *
 * Cara pakai di controller:
 *
 *   use PreventsDuplicateSubmission;
 *
 *   public function store(Request $request) {
 *       if ($this->isDuplicateSubmission($request, 'bidang.store')) {
 *           return back()->with('error', 'Permintaan duplikat terdeteksi...');
 *       }
 *       // ... proses normal
 *   }
 */
trait PreventsDuplicateSubmission
{
    /**
     * Window waktu (detik) untuk dianggap duplikat.
     * 5 detik cukup untuk cover double-click dan retry cepat,
     * tapi tidak terlalu lama sehingga user yang memang ingin
     * submit data yang sama (kasus jarang) bisa langsung retry.
     */
    protected $duplicateWindow = 5;

    /**
     * Cek apakah request ini duplikat dari submission sebelumnya.
     *
     * @param \Illuminate\Http\Request $request
     * @param string $actionKey  identifier unik per action (mis. 'bidang.store')
     * @param array|null $payloadFields  field yang dipakai untuk hash.
     *                                   null = pakai semua field kecuali _token & _method
     * @return bool true jika duplikat
     */
    protected function isDuplicateSubmission($request, string $actionKey, ?array $payloadFields = null): bool
    {
        $userId = Auth::id() ?? $request->ip(); // fallback ke IP kalau guest

        // Ambil payload yang relevan (skip token/method)
        if ($payloadFields === null) {
            $payload = $request->except(['_token', '_method', 'password', 'password_confirmation']);
        } else {
            $payload = $request->only($payloadFields);
        }

        // Normalisasi: trim string supaya "ABC " dan "ABC" dianggap sama
        $payload = $this->normalizePayload($payload);

        // Build cache key yang unik per: user + action + payload
        $hash = md5(json_encode($payload));
        $cacheKey = "submit_lock:{$userId}:{$actionKey}:{$hash}";

        // Coba "klaim" lock — return true kalau berhasil set (artinya BUKAN duplikat)
        // Cache::add hanya set kalau key belum ada (atomic operation)
        $claimed = Cache::add($cacheKey, 1, $this->duplicateWindow);

        return !$claimed; // kalau gagal claim → key sudah ada → duplikat
    }

    /**
     * Normalisasi payload supaya whitespace tidak bikin hash beda.
     */
    private function normalizePayload($data)
    {
        if (is_array($data)) {
            $normalized = [];
            foreach ($data as $k => $v) {
                $normalized[$k] = $this->normalizePayload($v);
            }
            ksort($normalized); // sort key supaya order tidak ngaruh hash
            return $normalized;
        }
        if (is_string($data)) {
            return trim($data);
        }
        return $data;
    }

    /**
     * Lepas lock manual (kalau perlu retry segera).
     */
    protected function releaseSubmissionLock($request, string $actionKey, ?array $payloadFields = null): void
    {
        $userId = Auth::id() ?? $request->ip();
        $payload = $payloadFields === null
            ? $request->except(['_token', '_method'])
            : $request->only($payloadFields);
        $payload = $this->normalizePayload($payload);
        $hash = md5(json_encode($payload));
        Cache::forget("submit_lock:{$userId}:{$actionKey}:{$hash}");
    }
}

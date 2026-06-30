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
     */
    protected $duplicateWindow = 5;

    protected function isDuplicateSubmission($request, string $actionKey, ?array $payloadFields = null): bool
    {
        $userId = Auth::id() ?? $request->ip();

        if ($payloadFields === null) {
            $payload = $request->except(['_token', '_method', 'password', 'password_confirmation']);
        } else {
            $payload = $request->only($payloadFields);
        }

        $payload  = $this->normalizePayload($payload);
        $hash     = md5(json_encode($payload));
        $cacheKey = "submit_lock:{$userId}:{$actionKey}:{$hash}";

        $claimed = Cache::add($cacheKey, 1, $this->duplicateWindow);

        return !$claimed; // true = duplikat
    }

    private function normalizePayload($data)
    {
        if (is_array($data)) {
            $normalized = [];
            foreach ($data as $k => $v) {
                $normalized[$k] = $this->normalizePayload($v);
            }
            ksort($normalized);
            return $normalized;
        }
        if (is_string($data)) {
            return trim($data);
        }
        return $data;
    }

    protected function releaseSubmissionLock($request, string $actionKey, ?array $payloadFields = null): void
    {
        $userId  = Auth::id() ?? $request->ip();
        $payload = $payloadFields === null
            ? $request->except(['_token', '_method'])
            : $request->only($payloadFields);
        $payload  = $this->normalizePayload($payload);
        $hash     = md5(json_encode($payload));
        Cache::forget("submit_lock:{$userId}:{$actionKey}:{$hash}");
    }
}
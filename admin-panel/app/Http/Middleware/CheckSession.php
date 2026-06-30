<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSession
{
    /**
     * Daftar route yang TIDAK memerlukan autentikasi session.
     * Sesuaikan dengan route login/logout di aplikasi Anda.
     */
    protected array $excludedRoutes = [
        'login',
        'logout',
        'auth/login',
    ];

    /**
     * Handle an incoming request.
     *
     * Middleware ini memvalidasi bahwa:
     * 1. Session access_token ada (user sudah login)
     * 2. Khusus route admin: level harus 7 atau 8
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Lewati pengecekan untuk route yang dikecualikan
        if ($this->isExcludedRoute($request)) {
            return $next($request);
        }

        // 1. Cek apakah access_token ada di session
        if (!session()->has('access_token') || empty(session('access_token'))) {
            return $this->redirectToLogin($request, 'Sesi Anda telah berakhir. Silakan login kembali.');
        }

        // 2. Cek apakah data session lain yang wajib ada
        if (!session()->has('id_pegawai') || !session()->has('id_level')) {
            // Session tidak lengkap, kemungkinan rusak — bersihkan dan redirect
            $this->clearSession($request);
            return $this->redirectToLogin($request, 'Data sesi tidak valid. Silakan login kembali.');
        }

        // 3. Jika middleware dipanggil dengan parameter role (contoh: middleware('check.session:admin'))
        if (!empty($roles)) {
            if (!$this->hasRequiredRole($roles)) {
                return $this->redirectUnauthorized($request);
            }
        }

        return $next($request);
    }

    /**
     * Cek apakah route saat ini dikecualikan dari pengecekan session.
     */
    protected function isExcludedRoute(Request $request): bool
    {
        foreach ($this->excludedRoutes as $route) {
            if ($request->is($route)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Validasi apakah level user saat ini memenuhi salah satu role yang diizinkan.
     *
     * Mapping role parameter → level:
     *   'admin'    → level 7 atau 8
     *   'karyawan' → semua level selain 7 dan 8
     *   '7'        → level tepat 7
     *   '8'        → level tepat 8
     *
     * @param  array<string>  $roles
     */
    protected function hasRequiredRole(array $roles): bool
    {
        $currentLevel = (int) session('id_level', 0);

        foreach ($roles as $role) {
            switch ($role) {
                case 'admin':
                    if (in_array($currentLevel, [7, 8])) {
                        return true;
                    }
                    break;

                case 'karyawan':
                    if (!in_array($currentLevel, [7, 8])) {
                        return true;
                    }
                    break;

                default:
                    // Mendukung pengecekan level numerik langsung, misal: middleware('check.session:7,8')
                    if ((int) $role === $currentLevel) {
                        return true;
                    }
                    break;
            }
        }

        return false;
    }

    /**
     * Bersihkan semua data session yang berkaitan dengan autentikasi.
     */
    protected function clearSession(Request $request): void
    {
        session()->forget([
            'access_token',
            'refresh_token',
            'id_pegawai',
            'id_level',
            'nama',
            'username',
        ]);
    }

    /**
     * Redirect ke halaman login dengan pesan error.
     * Jika request adalah AJAX/JSON, kembalikan response 401.
     */
    protected function redirectToLogin(Request $request, string $message = 'Silakan login terlebih dahulu.'): Response
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => $message,
                'redirect' => url('/login'),
            ], 401);
        }

        return redirect()->route('login')
            ->withErrors(['error' => $message]);
    }

    /**
     * Redirect ketika user tidak memiliki akses ke halaman tersebut (level tidak cukup).
     * Jika request adalah AJAX/JSON, kembalikan response 403.
     */
    protected function redirectUnauthorized(Request $request): Response
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke halaman ini.',
            ], 403);
        }

        // Redirect ke dashboard sesuai level masing-masing
        $level = (int) session('id_level', 0);
        $dashboardRoute = in_array($level, [7, 8]) ? '/dashboard' : '/karyawan/dashboard';

        return redirect($dashboardRoute)
            ->withErrors(['error' => 'Anda tidak memiliki akses ke halaman ini.']);
    }
}
<?php

namespace App\Providers;

use App\Policies\TranscriptPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
    public function boot(): void
    {
        // Paksa HTTPS di lingkungan produksi untuk mencegah mixed content (CSS/JS)
        if (app()->isProduction()) {
            URL::forceScheme('https');
        }

        // Konfigurasi trusted proxies dari config/app.php
        $trustedProxies = config('app.trusted_proxies', '*');
        TrustProxies::at(
            $trustedProxies === '*' ? '*' : array_map('trim', explode(',', (string) $trustedProxies))
        );

        // Mencegah N+1 Query secara otomatis di lingkungan non-produksi (Minggu 11)
        // Di lokal/testing akan melempar exception jika ada relasi yang diakses tanpa eager loading
        Model::preventLazyLoading(! app()->isProduction()); //

        // Rate limiting umum: 60/menit per user/IP
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Rate limiting login: 5/menit per IP
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        // Otorisasi Transkrip & Kehadiran Tugas (Tahap 2)
        Gate::define('viewStudentCourseTranscript', [TranscriptPolicy::class, 'viewStudentCourseTranscript']);
        Gate::define('exportStudentCourseTranscript', [TranscriptPolicy::class, 'exportStudentCourseTranscript']);
        Gate::define('viewCumulativeTranscript', [TranscriptPolicy::class, 'viewCumulativeTranscript']);
        Gate::define('exportCumulativeTranscript', [TranscriptPolicy::class, 'exportCumulativeTranscript']);
    }
}

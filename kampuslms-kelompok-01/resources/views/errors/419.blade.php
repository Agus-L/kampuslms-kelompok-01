{{--
    419 Page Expired — Custom Error Page
    ─────────────────────────────────────
    BUILD nomor 3 — Minggu 15: Halaman 419 kustom ketika sesi
    atau token keamanan (CSRF) telah kedaluwarsa.

    KEAMANAN & UX:
      ❌ JANGAN tampilkan detail token atau konfigurasi sesi
      ✅ Jelaskan penyebab secara ramah + beri tombol muat ulang
--}}

<x-layout title="419 - Sesi Halaman Berakhir">
    <div class="error-page">
        <h1 class="error-page-code">419</h1>
        <h2 class="error-page-title">Sesi Halaman Berakhir</h2>
        <p class="error-page-message">
            Sesi keamanan formulir Anda telah kedaluwarsa karena terlalu lama tidak ada aktivitas.
            Silakan muat ulang halaman dan coba kirim ulang permintaan Anda.
        </p>
        <div class="error-page-actions">
            <button type="button" onclick="window.location.reload()" class="error-page-btn error-page-btn-secondary">
                Muat Ulang Halaman
            </button>
            @auth
                <a href="{{ route('dashboard') }}" class="error-page-btn error-page-btn-primary">
                    Ke Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="error-page-btn error-page-btn-primary">
                    Masuk Kembali
                </a>
            @endauth
        </div>
    </div>
</x-layout>


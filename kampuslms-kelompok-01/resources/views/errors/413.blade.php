{{--
    413 Content Too Large — Custom Error Page
    ────────────────────────────────────────
    Ditampilkan saat ukuran unggahan melewati batas post_max_size server
    dan tidak ada halaman formulir asal untuk diarahkan kembali.
--}}

<x-layout title="413 - Ukuran Berkas Terlalu Besar">
    <div class="error-page">
        <h1 class="error-page-code">413</h1>
        <h2 class="error-page-title">Ukuran Berkas Terlalu Besar</h2>
        <p class="error-page-message">
            Berkas atau data yang Anda kirim melebihi batas ukuran unggahan yang diizinkan server.
            Silakan kembali dan unggah berkas dengan ukuran lebih kecil (maksimal 5 MB untuk tugas atau 20 MB untuk materi).
        </p>
        <div class="error-page-actions">
            <button type="button" onclick="window.history.back()" class="error-page-btn error-page-btn-secondary">
                Kembali
            </button>
            @auth
                <a href="{{ route('dashboard') }}" class="error-page-btn error-page-btn-primary">
                    Ke Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="error-page-btn error-page-btn-primary">
                    Masuk
                </a>
            @endauth
        </div>
    </div>
</x-layout>

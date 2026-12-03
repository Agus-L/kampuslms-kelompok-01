<x-layout title="Beranda — Kampus LMS">
    <div class="page-container" style="max-width: 1000px; margin: 0 auto; padding: 2rem 1rem;">
        {{-- Hero Section --}}
        <div style="text-align: center; padding: clamp(2rem, 5vw, 3.5rem) 1.25rem; background: var(--card-bg, #1e293b); border: 1px solid var(--card-border, #334155); border-radius: 1.25rem; margin-bottom: 2rem; box-shadow: var(--card-shadow);">
            <div style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.35rem 0.85rem; border-radius: 9999px; background: rgba(99, 102, 241, 0.12); border: 1px solid rgba(99, 102, 241, 0.25); color: #818cf8; font-size: 0.85rem; font-weight: 700; margin-bottom: 1.25rem;">
                🎓 Sistem Manajemen Pembelajaran Terintegrasi
            </div>
            <h1 style="font-size: clamp(1.75rem, 5vw, 2.5rem); font-weight: 800; color: var(--text-main, #f8fafc); margin-bottom: 1rem; line-height: 1.2;">
                Selamat Datang di <span style="background: linear-gradient(135deg, #6366f1, #38bdf8); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Kampus LMS</span>
            </h1>
            <p style="font-size: 1.1rem; color: var(--text-muted, #94a3b8); max-width: 650px; margin: 0 auto 2rem auto; line-height: 1.6;">
                Platform pembelajaran daring modern untuk mengelola mata kuliah, materi perkuliahan, penugasan, serta transkrip akademik secara terstruktur dan aman.
            </p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary" style="padding: 0.75rem 1.75rem; font-size: 1rem; font-weight: 700; border-radius: 0.5rem;">
                        📊 Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary" style="padding: 0.75rem 1.75rem; font-size: 1rem; font-weight: 700; border-radius: 0.5rem;">
                        🔑 Masuk ke Portal
                    </a>
                @endauth
                <a href="{{ route('courses.index') }}" class="btn btn-secondary" style="padding: 0.75rem 1.5rem; font-size: 1rem; font-weight: 600; border-radius: 0.5rem;">
                    📚 Katalog Mata Kuliah
                </a>
            </div>
        </div>

        {{-- Fitur Unggulan Grid --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
            <div style="background: var(--card-bg, #1e293b); border: 1px solid var(--card-border, #334155); border-radius: 1rem; padding: 1.75rem;">
                <div style="font-size: 2rem; margin-bottom: 0.75rem;">📚</div>
                <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--text-main, #f8fafc); margin-bottom: 0.5rem;">Manajemen Mata Kuliah</h3>
                <p style="color: var(--text-muted, #94a3b8); font-size: 0.9rem; line-height: 1.5; margin: 0;">
                    Distribusi materi terstruktur, katalog pencarian interaktif realtime, serta pengelolaan kelas dan enrollment mahasiswa yang rapi.
                </p>
            </div>
            <div style="background: var(--card-bg, #1e293b); border: 1px solid var(--card-border, #334155); border-radius: 1rem; padding: 1.75rem;">
                <div style="font-size: 2rem; margin-bottom: 0.75rem;">📝</div>
                <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--text-main, #f8fafc); margin-bottom: 0.5rem;">Tugas & Penilaian</h3>
                <p style="color: var(--text-muted, #94a3b8); font-size: 0.9rem; line-height: 1.5; margin: 0;">
                    Pengumpulan tugas dengan deteksi keterlambatan otomatis, buku nilai terpusat, catatan umpan balik dosen, dan notifikasi realtime.
                </p>
            </div>
            <div style="background: var(--card-bg, #1e293b); border: 1px solid var(--card-border, #334155); border-radius: 1rem; padding: 1.75rem;">
                <div style="font-size: 2rem; margin-bottom: 0.75rem;">📄</div>
                <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--text-main, #f8fafc); margin-bottom: 0.5rem;">Transkrip & Rekap Presensi</h3>
                <p style="color: var(--text-muted, #94a3b8); font-size: 0.9rem; line-height: 1.5; margin: 0;">
                    Kalkulasi IPK/IPS otomatis, konversi nilai standar akademik, dan ekspor laporan resmi dalam format PDF berstandar cetak.
                </p>
            </div>
        </div>
    </div>
</x-layout>

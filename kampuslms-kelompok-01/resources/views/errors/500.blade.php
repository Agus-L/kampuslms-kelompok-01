{{--
    500 Internal Server Error — Custom Error Page
    ─────────────────────────────────────────────
    BUILD nomor 3 — Minggu 15: Halaman 500 kustom yang aman
    saat terjadi gangguan internal server di produksi.

    KEAMANAN & KETAHANAN:
      ❌ JANGAN panggil auth(), DB, atau komponen Livewire agar halaman
         error tetap bisa tampil meski koneksi database sedang bermasalah.
      ❌ JANGAN tampilkan stack trace, nama berkas, atau detail teknis.
      ✅ Desain konsisten dengan 403/404/419 dan menyediakan tautan kembali.
--}}
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Kesalahan Server — Kampus LMS</title>
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('kampuslms-theme') || 'dark';
                document.documentElement.setAttribute('data-theme', saved);
            } catch (e) {}
        })();
    </script>
    <style>
        :root, [data-theme="dark"] {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg-body: #0b0f19;
            --card-border: rgba(255, 255, 255, 0.12);
            --text-main: #f3f4f6;
            --text-muted: #9ca3af;
        }
        [data-theme="light"] {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg-body: #f8fafc;
            --card-border: rgba(203, 213, 225, 0.95);
            --text-main: #0f172a;
            --text-muted: #64748b;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .error-page {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 3rem 1.5rem;
            max-width: 560px;
            width: 100%;
        }
        .error-page-code {
            font-size: clamp(3.5rem, 8vw, 6rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1;
            color: #ef4444;
            margin-bottom: 0.75rem;
        }
        .error-page-title {
            font-size: clamp(1.25rem, 2.5vw, 1.6rem);
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 0.75rem;
        }
        .error-page-message {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.6;
            max-width: 460px;
            margin-bottom: 1.75rem;
        }
        .error-page-actions {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            justify-content: center;
        }
        .error-page-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.6rem 1.25rem;
            border-radius: 0.5rem;
            font-weight: 500;
            font-size: 0.9rem;
            text-decoration: none;
            transition: background-color 0.2s ease, border-color 0.2s ease;
            cursor: pointer;
            font-family: inherit;
        }
        .error-page-btn-primary {
            background: var(--primary);
            color: #ffffff;
            border: 1px solid var(--primary);
        }
        .error-page-btn-primary:hover {
            background: var(--primary-hover);
            border-color: var(--primary-hover);
        }
        .error-page-btn-secondary {
            background: transparent;
            color: var(--text-main);
            border: 1px solid var(--card-border);
        }
        .error-page-btn-secondary:hover {
            background: rgba(128, 128, 128, 0.12);
        }
        @media (max-width: 480px) {
            .error-page-actions { flex-direction: column; width: 100%; max-width: 280px; }
            .error-page-btn { width: 100%; }
        }
    </style>
</head>
<body>
    <main class="error-page">
        <h1 class="error-page-code">500</h1>
        <h2 class="error-page-title">Terjadi Kesalahan pada Server</h2>
        <p class="error-page-message">
            Maaf, server mengalami gangguan internal saat memproses permintaan Anda.
            Silakan coba muat ulang beberapa saat lagi atau kembali ke beranda.
        </p>
        <div class="error-page-actions">
            <button type="button" onclick="window.location.reload()" class="error-page-btn error-page-btn-secondary">
                Coba Lagi
            </button>
            <a href="/" class="error-page-btn error-page-btn-primary">
                Ke Beranda
            </a>
        </div>
    </main>
</body>
</html>


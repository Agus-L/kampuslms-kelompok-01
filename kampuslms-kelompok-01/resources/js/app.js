import './bootstrap';

// ── Dark / Light Mode Switcher ──
function setupThemeToggle() {
    const themeToggleBtn = document.getElementById('theme-toggle');
    const themeLabel = document.getElementById('theme-label');
    if (!themeToggleBtn) return;

    function getActiveTheme() {
        return document.documentElement.getAttribute('data-theme') || 'dark';
    }

    function syncToggleUI(theme) {
        const isLight = theme === 'light';
        themeToggleBtn.setAttribute('aria-checked', isLight ? 'true' : 'false');
        themeToggleBtn.setAttribute(
            'title',
            isLight ? 'Beralih ke Mode Gelap' : 'Beralih ke Mode Terang'
        );
        if (themeLabel) {
            themeLabel.textContent = isLight ? 'Mode Terang' : 'Mode Gelap';
        }
        if (isLight) {
            themeToggleBtn.classList.add('is-light');
        } else {
            themeToggleBtn.classList.remove('is-light');
        }
    }

    function toggleTheme() {
        const currentTheme = getActiveTheme();
        const targetTheme = currentTheme === 'dark' ? 'light' : 'dark';

        document.documentElement.setAttribute('data-theme', targetTheme);
        localStorage.setItem('theme', targetTheme);
        syncToggleUI(targetTheme);
    }

    // Sinkronisasi awal tampilan tombol & label dengan tema yang aktif
    syncToggleUI(getActiveTheme());

    themeToggleBtn.addEventListener('click', toggleTheme);
    if (themeLabel) {
        themeLabel.addEventListener('click', toggleTheme);
    }
}

// ── Navigasi Cepat Abjad ──
function setupUserFilter() {
    const alphabetNavItems = document.querySelectorAll('.alphabet-nav-item');

    // Handler klik pada item scroll bar alfabet (Lompat cepat ke bagian huruf)
    alphabetNavItems.forEach(item => {
        item.addEventListener('click', (e) => {
            const letter = item.getAttribute('data-nav-letter');
            const targetPage = item.getAttribute('data-target-page');
            const currentPage = item.getAttribute('data-current-page');
            const targetHeader = document.querySelector(`.alphabet-header-row[data-letter="${letter}"]`);

            // Jika huruf berada di halaman saat ini: scroll langsung tanpa reload
            if (targetHeader && targetHeader.style.display !== 'none' && targetPage === currentPage) {
                e.preventDefault();
                targetHeader.scrollIntoView({ behavior: 'smooth', block: 'start' });

                // Highlight sekejap pada badge huruf yang dituju
                const badge = targetHeader.querySelector('.alphabet-badge');
                if (badge) {
                    badge.classList.add('badge-highlight');
                    setTimeout(() => badge.classList.remove('badge-highlight'), 1200);
                }
            }
            // Jika huruf berada di halaman lain, browser akan membuka halaman tersebut dan auto-scroll via hash
        });
    });

    // Otomatis scroll ke huruf jika URL memuat anchor #letter-X
    if (window.location.hash && window.location.hash.startsWith('#letter-')) {
        const hashLetter = window.location.hash.replace('#letter-', '');
        const targetHeader = document.querySelector(`.alphabet-header-row[data-letter="${hashLetter}"]`);
        if (targetHeader) {
            setTimeout(() => {
                targetHeader.scrollIntoView({ behavior: 'smooth', block: 'start' });
                const badge = targetHeader.querySelector('.alphabet-badge');
                if (badge) {
                    badge.classList.add('badge-highlight');
                    setTimeout(() => badge.classList.remove('badge-highlight'), 1200);
                }
            }, 200);
        }
    }
}

// ── Delete Confirmation Modal ──
function setupDeleteModals() {
    // Buka modal saat tombol trigger diklik
    document.querySelectorAll('[data-modal-target]').forEach(trigger => {
        trigger.addEventListener('click', () => {
            const modalId = trigger.getAttribute('data-modal-target');
            const modal = document.getElementById(modalId);
            if (modal) {
                // Pindahkan modal ke body agar tidak terjebak di dalam
                // parent yang punya overflow:hidden atau backdrop-filter
                // (yang membuat position:fixed jadi relatif terhadap parent)
                document.body.appendChild(modal);
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
                // Focus pada tombol Batal agar keyboard-accessible
                const cancelBtn = modal.querySelector('[data-modal-close]');
                if (cancelBtn) cancelBtn.focus();
            }
        });
    });

    // Tutup modal saat tombol Batal diklik
    document.querySelectorAll('[data-modal-close]').forEach(closeBtn => {
        closeBtn.addEventListener('click', () => {
            const modalId = closeBtn.getAttribute('data-modal-close');
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
            }
        });
    });

    // Tutup modal saat klik area gelap overlay (di luar kartu modal)
    document.querySelectorAll('.delete-modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) {
                overlay.classList.remove('is-open');
                overlay.setAttribute('aria-hidden', 'true');
            }
        });
    });

    // Tutup modal saat tekan tombol Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const openModal = document.querySelector('.delete-modal-overlay.is-open');
            if (openModal) {
                openModal.classList.remove('is-open');
                openModal.setAttribute('aria-hidden', 'true');
            }
        }
    });
}

// ── Responsive Navbar Toggle (Mobile) ──
function setupNavToggle() {
    const navToggle = document.getElementById('nav-toggle');
    const navLinks = document.getElementById('nav-links');
    if (!navToggle || !navLinks) return;

    navToggle.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = navLinks.classList.toggle('is-open');
        navToggle.classList.toggle('is-active', isOpen);
        navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    // Tutup menu jika pengguna mengklik di luar area navbar
    document.addEventListener('click', (e) => {
        if (!navToggle.contains(e.target) && !navLinks.contains(e.target) && navLinks.classList.contains('is-open')) {
            navLinks.classList.remove('is-open');
            navToggle.classList.remove('is-active');
            navToggle.setAttribute('aria-expanded', 'false');
        }
    });

    // Tutup menu saat menekan tombol Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && navLinks.classList.contains('is-open')) {
            navLinks.classList.remove('is-open');
            navToggle.classList.remove('is-active');
            navToggle.setAttribute('aria-expanded', 'false');
        }
    });
}

// ── Validasi Ukuran Berkas Unggahan Sebelum Submit ──
function setupFileUploadValidation() {
    document.querySelectorAll('input[type="file"][data-max-mb]').forEach(input => {
        const form = input.closest('form');
        if (!form) return;

        const maxMb = Number(input.dataset.maxMb || 5);
        const maxBytes = maxMb * 1024 * 1024;

        // Cari atau buat elemen pesan error inline tepat di bawah input/hint berkas
        let errorEl = form.querySelector(`[data-file-error-for="${input.id}"]`);
        if (!errorEl) {
            errorEl = document.createElement('p');
            errorEl.className = 'form-error';
            errorEl.setAttribute('data-file-error-for', input.id);
            errorEl.style.color = '#f87171';
            errorEl.style.fontSize = '0.82rem';
            errorEl.style.marginTop = '0.35rem';
            errorEl.style.display = 'none';
            input.insertAdjacentElement('afterend', errorEl);
        }

        function setFileError(message) {
            if (message) {
                errorEl.textContent = message;
                errorEl.style.display = 'block';
                input.classList.add('form-input-error');
                input.setAttribute('aria-invalid', 'true');
            } else {
                errorEl.textContent = '';
                errorEl.style.display = 'none';
                input.classList.remove('form-input-error');
                input.removeAttribute('aria-invalid');
            }
        }

        function validateFileInput() {
            // Pada form materi, lewati validasi berkas jika tipe yang dipilih adalah link
            const typeSelect = form.querySelector('#type');
            if (typeSelect && typeSelect.value === 'link') {
                setFileError('');
                return true;
            }

            const file = input.files && input.files[0];
            if (!file) {
                setFileError('');
                return true;
            }

            if (file.size > maxBytes) {
                const actualMb = (file.size / (1024 * 1024)).toFixed(2);
                setFileError(`Ukuran berkas maksimal ${maxMb} MB (berkas yang Anda pilih ${actualMb} MB). Silakan pilih berkas yang lebih kecil.`);
                return false;
            }

            const acceptAttr = input.getAttribute('accept');
            if (acceptAttr) {
                const allowedExts = acceptAttr
                    .split(',')
                    .map(ext => ext.trim().toLowerCase())
                    .filter(Boolean);
                const fileName = file.name.toLowerCase();
                const hasValidExt = allowedExts.some(ext => fileName.endsWith(ext));
                if (allowedExts.length > 0 && !hasValidExt) {
                    setFileError(`Format berkas tidak didukung. Format yang diizinkan: ${allowedExts.join(', ').toUpperCase()}.`);
                    return false;
                }
            }

            setFileError('');
            return true;
        }

        input.addEventListener('change', validateFileInput);

        form.addEventListener('submit', (e) => {
            if (!validateFileInput()) {
                e.preventDefault();
                input.focus();
            }
        });
    });
}

function initApp() {
    setupThemeToggle();
    setupUserFilter();
    setupDeleteModals();
    setupNavToggle();
    setupFileUploadValidation();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp);
} else {
    initApp();
}

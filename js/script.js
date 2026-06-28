// ============================================
// JavaScript - RSUD Syekh Yusuf Gowa
// Validasi form, notifikasi, interaktivitas
// ============================================

document.addEventListener('DOMContentLoaded', function () {

    // ======================
    // 1. NAVBAR SCROLL EFFECT
    // ======================
    const mainHeader = document.getElementById('mainHeader');
    if (mainHeader) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 20) {
                mainHeader.classList.add('scrolled');
            } else {
                mainHeader.classList.remove('scrolled');
            }
        });
    }

    // ======================
    // 2. HAMBURGER MENU (Mobile)
    // ======================
    const hamburger = document.getElementById('hamburger');
    const navbar = document.querySelector('.navbar');
    if (hamburger && navbar) {
        hamburger.addEventListener('click', function () {
            navbar.classList.toggle('open');
            // Animasi hamburger menjadi X
            this.classList.toggle('active');
        });

        // Tutup menu saat link diklik
        navbar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                navbar.classList.remove('open');
                hamburger.classList.remove('active');
            });
        });
    }

    // ======================
    // 3. SIDEBAR TOGGLE (Dashboard Mobile)
    // ======================
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
        });

        // Tutup sidebar saat klik di luar
        document.addEventListener('click', function (e) {
            if (sidebar.classList.contains('open') &&
                !sidebar.contains(e.target) &&
                !sidebarToggle.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        });
    }

    // ======================
    // 4. VALIDASI FORM LOGIN
    // ======================
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            const username = document.getElementById('username');
            const password = document.getElementById('password');
            let isValid = true;

            // Reset error styles
            removeError(username);
            removeError(password);

            if (!username.value.trim()) {
                showError(username, 'Username tidak boleh kosong!');
                isValid = false;
            }

            if (!password.value.trim()) {
                showError(password, 'Password tidak boleh kosong!');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    }

    // ======================
    // 5. VALIDASI FORM PASIEN
    // ======================
    const pasienForm = document.getElementById('pasienForm');
    if (pasienForm) {
        pasienForm.addEventListener('submit', function (e) {
            const nama = document.getElementById('nama');
            const jenisKelamin = document.querySelector('input[name="jenis_kelamin"]:checked');
            const poli = document.getElementById('poli');
            let isValid = true;

            // Reset semua error
            removeError(nama);

            if (!nama.value.trim()) {
                showError(nama, 'Nama pasien harus diisi!');
                isValid = false;
            }

            if (!jenisKelamin) {
                showToast('Pilih jenis kelamin terlebih dahulu!', 'error');
                isValid = false;
            }

            if (!poli.value) {
                showError(poli, 'Pilih poli tujuan!');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    }

    // ======================
    // 6. KONFIRMASI HAPUS
    // ======================
    const deleteLinks = document.querySelectorAll('.btn-delete');
    deleteLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            const nama = this.getAttribute('data-nama') || 'pasien ini';
            const konfirmasi = confirm('Apakah Anda yakin ingin menghapus data ' + nama + '?\n\nData yang dihapus tidak dapat dikembalikan!');
            if (!konfirmasi) {
                e.preventDefault();
            }
        });
    });

    // ======================
    // 7. AUTO-CLOSE TOAST
    // ======================
    const toasts = document.querySelectorAll('.toast');
    toasts.forEach(function (toast) {
        // Otomatis hilang setelah 5 detik
        setTimeout(function () {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(60px)';
            setTimeout(function () {
                toast.remove();
            }, 400);
        }, 5000);

        // Tombol close manual
        const closeBtn = toast.querySelector('.toast-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(60px)';
                setTimeout(function () {
                    toast.remove();
                }, 300);
            });
        }
    });

    // ======================
    // 8. AUTO-HIDE ALERT
    // ======================
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(function () {
                alert.remove();
            }, 300);
        }, 5000);
    });

    // ======================
    // 9. SMOOTH SCROLL (Landing Page)
    // ======================
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                const headerHeight = mainHeader ? mainHeader.offsetHeight : 72;
                const targetPosition = target.offsetTop - headerHeight;
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // ======================
    // HELPER FUNCTIONS
    // ======================

    /**
     * Menampilkan pesan error di bawah input
     */
    function showError(input, message) {
        const wrapper = input.closest('.input-wrapper') || input.closest('.form-row') || input.parentElement;
        input.style.borderColor = '#ef4444';
        
        // Hapus error lama jika ada
        const oldError = wrapper.querySelector('.field-error');
        if (oldError) oldError.remove();

        const errorEl = document.createElement('span');
        errorEl.className = 'field-error';
        errorEl.style.cssText = 'color:#ef4444;font-size:0.78rem;margin-top:4px;display:block;font-weight:500;';
        errorEl.textContent = message;
        wrapper.appendChild(errorEl);
    }

    /**
     * Menghapus pesan error dari input
     */
    function removeError(input) {
        if (!input) return;
        input.style.borderColor = '';
        const wrapper = input.closest('.input-wrapper') || input.closest('.form-row') || input.parentElement;
        const errorEl = wrapper.querySelector('.field-error');
        if (errorEl) errorEl.remove();
    }

    /**
     * Menampilkan toast notification
     */
    function showToast(message, type) {
        type = type || 'success';
        let container = document.querySelector('.toast-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-container';
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        toast.className = 'toast toast-' + type;
        toast.innerHTML = '<span>' + (type === 'success' ? '✅' : '❌') + '</span> ' +
                          '<span>' + message + '</span>' +
                          '<button class="toast-close">&times;</button>';
        container.appendChild(toast);

        // Auto remove
        setTimeout(function () {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(60px)';
            setTimeout(function () { toast.remove(); }, 400);
        }, 5000);

        // Close button
        toast.querySelector('.toast-close').addEventListener('click', function () {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(60px)';
            setTimeout(function () { toast.remove(); }, 300);
        });
    }

    // Expose showToast secara global
    window.showToast = showToast;

});

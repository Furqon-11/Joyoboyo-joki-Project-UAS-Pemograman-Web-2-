/**
 * FURQON GAME SERVICE - Script umum
 * - Efek navbar saat di-scroll
 * - Animasi muncul saat elemen masuk layar
 * - Alert notifikasi hilang otomatis
 */
(function () {
    'use strict';

    // 1. Navbar berubah saat halaman di-scroll
    const navbar = document.querySelector('.navbar-neon');
    const handleScroll = () => {
        if (navbar) {
            navbar.classList.toggle('scrolled', window.scrollY > 20);
        }
    };
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    // 2. Animasi reveal saat elemen terlihat di layar
    const revealElements = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });

        revealElements.forEach((el) => observer.observe(el));
    } else {
        // Browser lama: tampilkan langsung
        revealElements.forEach((el) => el.classList.add('show'));
    }

    // 3. Notifikasi (alert) hilang otomatis setelah 5 detik
    if (typeof bootstrap !== 'undefined') {
        document.querySelectorAll('.neon-alert').forEach((alertEl) => {
            setTimeout(() => {
                bootstrap.Alert.getOrCreateInstance(alertEl).close();
            }, 5000);
        });
    }
})();

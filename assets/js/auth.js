/**
 * FURQON GAME SERVICE - Validasi formulir autentikasi
 * - Validasi Bootstrap untuk form dengan atribut data-validate
 * - Pengecekan konfirmasi password
 * - Tombol tampilkan/sembunyikan password
 */
(function () {
    'use strict';

    document.querySelectorAll('form[data-validate]').forEach(function (form) {
        const password = form.querySelector('[data-password]');
        const confirm  = form.querySelector('[data-password-confirm]');

        // Konfirmasi password harus sama dengan password
        const syncConfirm = function () {
            if (password && confirm) {
                confirm.setCustomValidity(
                    confirm.value !== password.value ? 'Konfirmasi password tidak sama.' : ''
                );
            }
        };

        if (password && confirm) {
            password.addEventListener('input', syncConfirm);
            confirm.addEventListener('input', syncConfirm);
        }

        form.addEventListener('submit', function (event) {
            syncConfirm();
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // Tombol tampilkan / sembunyikan password
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const input = document.getElementById(btn.dataset.togglePassword);
            const icon  = btn.querySelector('i');
            if (!input || !icon) {
                return;
            }
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });
})();

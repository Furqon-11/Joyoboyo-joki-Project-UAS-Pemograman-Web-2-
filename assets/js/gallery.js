/**
 * FURQON GAME SERVICE - Script galeri
 * - Mengisi lightbox (modal) saat gambar diklik
 * - Pratinjau dan validasi ukuran/tipe file di halaman admin
 */
(function () {
    'use strict';

    const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
    const MAX_SIZE = 2 * 1024 * 1024; // 2 MB, sama dengan config.php

    // 1. Lightbox: isi modal sesuai tombol yang diklik
    const modal = document.getElementById('galleryModal');
    if (modal) {
        const img      = document.getElementById('galleryModalImg');
        const titleEl  = document.getElementById('galleryModalTitle');
        const descEl   = document.getElementById('galleryModalDesc');
        const catEl    = document.getElementById('galleryModalCategory');

        // Bootstrap mengirim tombol pemicu lewat event.relatedTarget
        modal.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            if (!trigger) {
                return;
            }
            img.src             = trigger.dataset.src || '';
            img.alt             = trigger.dataset.title || 'Galeri';
            titleEl.textContent = trigger.dataset.title || '';
            descEl.textContent  = trigger.dataset.desc || '';
            catEl.textContent   = trigger.dataset.category || '';
        });
    }

    // 2. Pratinjau dan validasi file di form admin
    const input   = document.getElementById('image');
    const preview = document.getElementById('imagePreview');

    if (input && preview) {
        const feedback = document.getElementById('imageFeedback');

        input.addEventListener('change', function () {
            const file = input.files && input.files[0];

            input.setCustomValidity('');
            preview.classList.add('d-none');

            if (!file) {
                return;
            }

            if (!ALLOWED_TYPES.includes(file.type)) {
                input.setCustomValidity('Format harus JPG, PNG, atau WebP.');
                if (feedback) feedback.textContent = 'Format harus JPG, PNG, atau WebP.';
                return;
            }

            if (file.size > MAX_SIZE) {
                input.setCustomValidity('Ukuran maksimal 2 MB.');
                if (feedback) feedback.textContent = 'Ukuran maksimal 2 MB.';
                return;
            }

            if (feedback) feedback.textContent = 'Pilih gambar yang valid.';
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        });
    }
})();

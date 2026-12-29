/**
 * FURQON GAME SERVICE - Form pemesanan
 * - Mengisi pilihan target sesuai kategori layanan
 * - Menghitung ringkasan dan total harga otomatis
 * - Validasi formulir sebelum dikirim
 * Catatan: total final tetap dihitung ulang di server (order_process.php).
 */
(function () {
    'use strict';

    const form = document.getElementById('orderForm');
    if (!form) {
        return;
    }

    const serviceSelect = document.getElementById('service_id');
    const targetSelect  = document.getElementById('target_rank');
    const detailInput   = document.getElementById('target_detail');
    const detailLabel   = document.getElementById('target_detail_label');
    const qtyInput      = document.getElementById('quantity');
    const submitBtn     = document.getElementById('orderSubmit');

    const targetsMap  = JSON.parse(form.dataset.targets || '{}');
    const savedTarget = form.dataset.selectedTarget || '';

    const summary = {
        service:  document.getElementById('sumService'),
        unit:     document.getElementById('sumUnit'),
        qty:      document.getElementById('sumQty'),
        estimate: document.getElementById('sumEstimate'),
        total:    document.getElementById('sumTotal'),
    };

    const rupiah = (value) => 'Rp ' + Math.round(value).toLocaleString('id-ID');

    const formatEstimate = (hours) => {
        if (hours < 24) {
            return hours + ' jam';
        }
        const days = Math.floor(hours / 24);
        const rest = hours % 24;
        return days + ' hari' + (rest > 0 ? ' ' + rest + ' jam' : '');
    };

    const getQty = () => {
        const value = parseInt(qtyInput.value, 10);
        if (isNaN(value)) {
            return 1;
        }
        return Math.min(10, Math.max(1, value));
    };

    const selectedOption = () => serviceSelect.options[serviceSelect.selectedIndex];

    // Mengisi ulang pilihan target sesuai kategori
    function fillTargets(category, keep) {
        targetSelect.innerHTML = '';
        targetSelect.add(new Option('Pilih target', ''));

        (targetsMap[category] || []).forEach(function (value) {
            targetSelect.add(new Option(value, value, false, value === keep));
        });
    }

    // Mengatur target dan label kolom detail sesuai kategori
    function applyCategory(keepTarget) {
        const option   = selectedOption();
        const category = option && option.value ? option.dataset.category : '';
        const isJobgen = category === 'jobgen';

        fillTargets(category, keepTarget);
        detailInput.required    = isJobgen;
        detailLabel.textContent = isJobgen ? 'Deskripsi pekerjaan (wajib)' : 'Hero pilihan (opsional)';
    }

    function updateSummary() {
        const option = selectedOption();

        if (!option || !option.value) {
            summary.service.textContent  = '-';
            summary.unit.textContent     = '-';
            summary.qty.textContent      = '-';
            summary.estimate.textContent = '-';
            summary.total.textContent    = 'Rp 0';
            return;
        }

        const price = Number(option.dataset.price);
        const hours = Number(option.dataset.hours);
        const qty   = getQty();

        summary.service.textContent  = option.textContent.trim();
        summary.unit.textContent     = rupiah(price);
        summary.qty.textContent      = qty;
        summary.estimate.textContent = formatEstimate(hours);
        summary.total.textContent    = rupiah(price * qty);
    }

    serviceSelect.addEventListener('change', function () {
        applyCategory('');
        updateSummary();
    });

    qtyInput.addEventListener('input', updateSummary);

    // Inisialisasi awal (termasuk saat halaman dimuat ulang setelah error validasi)
    applyCategory(savedTarget);
    updateSummary();

    form.addEventListener('submit', function (event) {
        form.classList.add('was-validated');

        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
            return;
        }

        // Cegah pesanan terkirim dua kali
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Mengirim...';
    });
})();

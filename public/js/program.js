document.addEventListener('DOMContentLoaded', function () {

    const cards = document.querySelectorAll('.toggle-detail');
    if (!cards.length) return;

    cards.forEach(function (card) {
        card.addEventListener('click', function () {
            const target   = this.getAttribute('data-target');
            const targetEl = document.getElementById('detail-' + target);
            if (!targetEl) return;

            const isHidden = targetEl.classList.contains('d-none');

            // Tutup semua panel & reset semua card
            document.querySelectorAll('[id^="detail-"]').forEach(el => el.classList.add('d-none'));
            cards.forEach(function (c) {
                c.classList.remove('active-program');
                // Reset teks tombol di dalam card (jika ada elemen .btn di dalamnya)
                const btn = c.querySelector('.btn');
                if (btn) {
                    const id = c.getAttribute('data-target');
                    btn.innerHTML = 'Lihat Detail <i class="fa fa-arrow-right" style="font-size:11px;"></i>';
                    btn.classList.remove('btn-primary');
                    btn.classList.add('btn-outline-primary');
                }
            });

            if (isHidden) {
                targetEl.classList.remove('d-none');
                this.classList.add('active-program');
                const btn = this.querySelector('.btn');
                if (btn) {
                    btn.innerHTML = 'Tutup <i class="fa fa-times" style="font-size:11px;"></i>';
                    btn.classList.remove('btn-outline-primary');
                    btn.classList.add('btn-primary');
                }
                setTimeout(() => {
                    targetEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }, 80);
            }
        });
    });
});

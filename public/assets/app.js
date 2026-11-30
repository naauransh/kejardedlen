
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // 1. GLOBAL MODAL HAPUS / KONFIRMASI UMUM
    // ==========================================
    var confirmModal = document.getElementById('confirm-modal') || document.getElementById('delete-modal');

    if (confirmModal) {

        // Fungsi buka modal konfirmasi umum
        function openConfirm(title, desc, okText, actionUrl) {
            var titleEl = document.getElementById('confirm-title') || document.getElementById('delete-title');
            var descEl = document.getElementById('confirm-desc') || document.getElementById('delete-desc');
            var okBtn = document.getElementById('confirm-ok') || document.getElementById('delete-confirm');
            var deleteForm = document.getElementById('delete-form');

            if (titleEl && title) titleEl.textContent = title;
            if (descEl && desc) descEl.textContent = desc;
            if (okBtn && okText) okBtn.textContent = okText;

            // Mengatur URL tujuan penghapusan
            if (deleteForm && actionUrl) {
                deleteForm.action = actionUrl;
            }

            confirmModal.classList.add('open');
            document.body.classList.add('modal-open');
        }

        function closeConfirm() {
            confirmModal.classList.remove('open');
            document.body.classList.remove('modal-open');
        }

        // Tangkap klik tombol pemicu konfirmasi
        document.querySelectorAll('[data-confirm-title], [data-open-delete]').forEach(function (btn) {
            btn.addEventListener('click', function (e) {

                // Mencegah form asal langsung terkirim
                e.preventDefault();

                var title = btn.dataset.confirmTitle || 'Hapus data ini?';
                var desc = btn.dataset.confirmDesc || 'Tindakan ini tidak bisa dibatalkan.';
                var okText = btn.dataset.confirmOk || 'Hapus';

                // Ambil URL dari form asal atau data-delete-url
                var parentForm = btn.closest('form');
                var actionUrl = btn.dataset.deleteUrl || (parentForm ? parentForm.action : '');

                openConfirm(title, desc, okText, actionUrl);
            });
        });

        // Tombol tutup modal
        document.querySelectorAll('[data-close-confirm], [data-close-delete]').forEach(function (btn) {
            btn.addEventListener('click', closeConfirm);
        });

        confirmModal.addEventListener('click', function (e) {
            if (e.target === confirmModal) closeConfirm();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeConfirm();
        });
    }


    // ==========================================
    // 2. MODAL RATING (KHUSUS DASHBOARD)
    // ==========================================
    var ratingModal = document.getElementById('rating-modal');
    var openRatingBtn = document.getElementById('open-rating');

    if (ratingModal && openRatingBtn) {
        var stars = document.querySelectorAll('#rating-modal .star');
        var ratingText = document.getElementById('rating-text');
        var ratingCount = document.getElementById('rating-count');
        var currentRating = 0;

        function openRatingModal() {
            ratingModal.classList.add('open');
            document.body.classList.add('modal-open');
        }

        function closeRatingModal() {
            ratingModal.classList.remove('open');
            document.body.classList.remove('modal-open');
        }

        function paintStars(n) {
            stars.forEach(function (s, i) {
                s.classList.toggle('on', i < n);
            });
        }

        openRatingBtn.addEventListener('click', openRatingModal);
        document.getElementById('rating-close').addEventListener('click', closeRatingModal);
        document.getElementById('rating-cancel').addEventListener('click', closeRatingModal);

        stars.forEach(function (star, i) {
            star.addEventListener('mouseenter', function () {
                paintStars(i + 1);
            });

            star.addEventListener('mouseleave', function () {
                paintStars(currentRating);
            });

            star.addEventListener('click', function () {
                currentRating = i + 1;
                paintStars(currentRating);
            });
        });

        if (ratingText && ratingCount) {
            ratingText.addEventListener('input', function () {
                ratingCount.textContent = ratingText.value.length + '/200';
            });
        }

        document.getElementById('rating-send').addEventListener('click', closeRatingModal);
    }


    // ==========================================
    // 3. ULASAN / REVIEW GRID TOGGLE (LANDING PAGE)
    // ==========================================
    var reviewBtn = document.getElementById('showReviews');
    var reviewGrid = document.getElementById('reviewGrid');

    if (reviewBtn && reviewGrid) {
        reviewBtn.addEventListener('click', function () {
            reviewGrid.classList.toggle('show-all');

            reviewBtn.textContent = reviewBtn.textContent === 'Lihat semua ulasan' ?
                'Tampilkan lebih sedikit' :
                'Lihat semua ulasan';
        });
    }

});

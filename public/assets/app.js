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
        var ratingValue = document.getElementById('rating-value');
        var ratingError = document.getElementById('rating-error');
        var ratingForm = document.getElementById('rating-form');

        var currentRating = 0;

        function openRatingModal() {
            ratingModal.classList.add('open');
            ratingModal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('modal-open');
        }

        function closeRatingModal() {
            ratingModal.classList.remove('open');
            ratingModal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('modal-open');
        }

        function paintStars(n) {
            stars.forEach(function (star, i) {
                star.classList.toggle('on', i < n);
            });
        }

        openRatingBtn.addEventListener('click', openRatingModal);

        document.getElementById('rating-close').addEventListener('click', closeRatingModal);
        document.getElementById('rating-cancel').addEventListener('click', closeRatingModal);

        ratingModal.addEventListener('click', function (e) {
            if (e.target === ratingModal) closeRatingModal();
        });

        stars.forEach(function (star, i) {
            star.addEventListener('mouseenter', function () {
                paintStars(i + 1);
            });

            star.addEventListener('mouseleave', function () {
                paintStars(currentRating);
            });

            star.addEventListener('click', function () {
                currentRating = i + 1;
                ratingValue.value = currentRating;
                paintStars(currentRating);

                if (ratingError) {
                    ratingError.textContent = '';
                }
            });
        });

        if (ratingText && ratingCount) {
            ratingText.addEventListener('input', function () {
                ratingCount.textContent = ratingText.value.length + '/200';
            });
        }

        if (ratingForm) {
            ratingForm.addEventListener('submit', function (e) {
                if (currentRating < 1) {
                    e.preventDefault();

                    if (ratingError) {
                        ratingError.textContent = 'Silakan pilih rating terlebih dahulu.';
                    }

                    return;
                }
            });
        }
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


    // ==========================================
    // 5. FLOATING CHAT (LANDING PAGE)
    // ==========================================
    var chatToggle = document.getElementById('chat-toggle');
    var chatBox = document.getElementById('chat-box');
    var chatClose = document.getElementById('chat-close');

    var chatMessages = document.querySelector('.chat-messages');
    var chatInput = document.getElementById('chat-text');
    var chatSend = document.getElementById('chat-send');

    if (chatToggle && chatBox && chatClose) {

        // Buka chat
        chatToggle.addEventListener('click', function () {
            chatBox.classList.add('open');
        });

        // Tutup chat
        chatClose.addEventListener('click', function () {
            chatBox.classList.remove('open');
        });
    }

    if (chatMessages && chatInput && chatSend) {

        // Menampilkan pesan ke dalam chat
        function addChatMessage(message, sender) {
            var messageElement = document.createElement('div');

            messageElement.classList.add('msg', sender);
            messageElement.textContent = message;

            chatMessages.appendChild(messageElement);
            chatMessages.scrollTop = chatMessages.scrollHeight;

            return messageElement;
        }

        // Mengirim pesan ke controller
        async function sendChatMessage() {

            var message = chatInput.value.trim();

            if (!message || chatSend.disabled) return;

            // Tampilkan pesan pengguna
            addChatMessage(message, 'user');

            chatInput.value = '';
            chatSend.disabled = true;
            chatInput.disabled = true;

            var typing = addChatMessage('Sedang mengetik...', 'bot');

            try {
                var response = await fetch('/api/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        message: message
                    })
                });

                var data = await response.json();

                if (!response.ok) {
                    throw new Error(data.reply || data.message || 'HTTP ' + response.status);
                }

                typing.remove();

                // Tampilkan jawaban AI
                addChatMessage(data.reply, 'bot');

            } catch (error) {

                typing.remove();

                addChatMessage(
                    'Maaf, terjadi kesalahan saat menghubungkan ke AI. Silakan coba lagi.',
                    'bot'
                );

                console.error('Chat Error:', error);

            } finally {
                chatSend.disabled = false;
                chatInput.disabled = false;
                chatInput.focus();
            }
        }

        // Klik tombol kirim
        chatSend.addEventListener('click', sendChatMessage);

        // Tekan Enter untuk mengirim
        chatInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                sendChatMessage();
            }
        });
    }


    // ==========================================
    // 6. DIAGRAM DONAT DASHBOARD
    // ==========================================
    var taskChart = document.getElementById('task-chart');
    var filterTaskType = document.getElementById('filterTaskType');

    if (taskChart && filterTaskType) {

        var chartData = JSON.parse(taskChart.dataset.chart);

        function updateDonut(type) {
            var data = chartData[type];

            var belum = Number(data.belum || 0);
            var proses = Number(data.proses || 0);
            var selesai = Number(data.selesai || 0);

            var total = belum + proses + selesai;

            document.getElementById('donut-total').textContent = total;
            document.getElementById('count-belum').textContent = belum;
            document.getElementById('count-proses').textContent = proses;
            document.getElementById('count-selesai').textContent = selesai;

            var persenBelum = total ? (belum / total) * 100 : 0;
            var persenProses = total ? (proses / total) * 100 : 0;
            var persenSelesai = total ? (selesai / total) * 100 : 0;

            var ringBelum = document.querySelector('.ring-belum');
            var ringProses = document.querySelector('.ring-proses');
            var ringSelesai = document.querySelector('.ring-selesai');

            ringBelum.style.strokeDasharray = persenBelum + ' ' + (100 - persenBelum);
            ringBelum.style.strokeDashoffset = '0';

            ringProses.style.strokeDasharray = persenProses + ' ' + (100 - persenProses);
            ringProses.style.strokeDashoffset = -persenBelum;

            ringSelesai.style.strokeDasharray = persenSelesai + ' ' + (100 - persenSelesai);
            ringSelesai.style.strokeDashoffset = -(persenBelum + persenProses);
        }

        filterTaskType.addEventListener('change', function () {
            updateDonut(this.value);
        });

        updateDonut(filterTaskType.value);
    }

});

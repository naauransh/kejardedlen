@extends('layouts.app')

@section('title', 'Dashboard')

@section('header-title', 'Dashboard')

@section('content')

<main class="dash-content">

    <h2 class="greeting">Halo, Naura!</h2>

    <p class="greeting-sub">
        Rabu, 4 November 2026 · Tetap fokus, garis akhir sudah dekat.
    </p>

    <div class="dash-alert">
        <svg class="ic">
            <use href="#i-clock" />
        </svg>
        1 tugas mendekati deadline
    </div>

    {{-- KARTU STATISTIK --}}
    <section class="stat-grid">

        <div class="stat-box">
            <span class="stat-icon">
                <svg class="ic"><use href="#i-task" /></svg>
            </span>
            <div><strong>5</strong><small>Total tugas</small></div>
        </div>

        <div class="stat-box">
            <span class="stat-icon">
                <svg class="ic"><use href="#i-clock" /></svg>
            </span>
            <div><strong>2</strong><small>Belum</small></div>
        </div>

        <div class="stat-box">
            <span class="stat-icon">
                <svg class="ic"><use href="#i-chart" /></svg>
            </span>
            <div><strong>1</strong><small>Proses</small></div>
        </div>

        <div class="stat-box">
            <span class="stat-icon">
                <svg class="ic"><use href="#i-check" /></svg>
            </span>
            <div><strong>2</strong><small>Selesai</small></div>
        </div>

    </section>

    {{-- GRAFIK --}}
    <section class="chart-grid">

        <article class="panel">

            <div class="panel-head">
                <h3>Status tugas</h3>
                <a href="#">Semua tugas</a>
            </div>

            <div class="status-body">

                <div class="donut">

                    <svg viewBox="0 0 160 160" aria-hidden="true">
                        <circle class="ring ring-belum" cx="80" cy="80" r="60"
                            pathLength="100" stroke-dasharray="40 60" stroke-dashoffset="0" />

                        <circle class="ring ring-proses" cx="80" cy="80" r="60"
                            pathLength="100" stroke-dasharray="20 80" stroke-dashoffset="-40" />

                        <circle class="ring ring-selesai" cx="80" cy="80" r="60"
                            pathLength="100" stroke-dasharray="40 60" stroke-dashoffset="-60" />
                    </svg>

                    <div class="donut-center">
                        <strong>5</strong>
                        <small>Total</small>
                    </div>

                </div>

                <ul class="legend">
                    <li><i class="dot dot-belum"></i><span>Belum dikerjakan</span><b>2</b></li>
                    <li><i class="dot dot-proses"></i><span>Proses</span><b>1</b></li>
                    <li><i class="dot dot-selesai"></i><span>Selesai</span><b>2</b></li>
                </ul>

            </div>
        </article>

        <article class="panel">

            <div class="panel-head">
                <h3>Tugas selesai per hari</h3>
                <span>7 hari terakhir</span>
            </div>

            <div class="bars">
                <div class="bar-col" style="--v:2"><b>2</b><i class="chart-bar"></i><span>Sen</span></div>
                <div class="bar-col" style="--v:4"><b>4</b><i class="chart-bar"></i><span>Sel</span></div>
                <div class="bar-col" style="--v:3"><b>3</b><i class="chart-bar"></i><span>Rab</span></div>
                <div class="bar-col" style="--v:5"><b>5</b><i class="chart-bar"></i><span>Kam</span></div>
                <div class="bar-col" style="--v:2"><b>2</b><i class="chart-bar"></i><span>Jum</span></div>
                <div class="bar-col" style="--v:1"><b>1</b><i class="chart-bar"></i><span>Sab</span></div>
                <div class="bar-col" style="--v:2"><b>2</b><i class="chart-bar"></i><span>Min</span></div>
            </div>

        </article>

    </section>

    {{-- DEADLINE --}}
    <section class="deadline-section">

        <div class="section-head">
            <h3>Deadline terdekat</h3>
            <a href="#">Lihat semua &rarr;</a>
        </div>

        <div class="deadline-grid">

            <article class="dl-card dl-urgent">
                <span class="dl-badge">
                    <svg class="ic"><use href="#i-clock" /></svg>
                    2 hari lagi
                </span>
                <h4>Revisi proposal skripsi</h4>
                <small>5 Nov 2026</small>
            </article>

            <article class="dl-card">
                <span class="dl-badge">
                    <svg class="ic"><use href="#i-clock" /></svg>
                    13 hari lagi
                </span>
                <h4>Belajar Eloquent</h4>
                <small>16 Nov 2026</small>
            </article>

            <article class="dl-card">
                <span class="dl-badge">
                    <svg class="ic"><use href="#i-clock" /></svg>
                    21 hari lagi
                </span>
                <h4>Beli kado ulang tahun</h4>
                <small>24 Nov 2026</small>
            </article>

        </div>

    </section>

    {{-- BANNER RATING --}}
    <section class="rate-banner">

        <div>
            <div class="rate-stars" aria-hidden="true">★★★★★</div>
            <h3>Bagaimana KejarDedlen buatmu?</h3>
            <p>Ceritakan pengalamanmu mengejar deadline.</p>
        </div>

        <button type="button" class="rate-btn" id="open-rating">
            Kirim rating
        </button>

    </section>

</main>

{{-- MODAL RATING --}}
<div class="modal" id="rating-modal" aria-hidden="true">

    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="rating-title">

        <button type="button" class="modal-close" id="rating-close" aria-label="Tutup">
            &times;
        </button>

        <h3 id="rating-title">Beri rating dan ulasan</h3>
        <p class="modal-sub">Seberapa membantu KejarDedlen untukmu?</p>

        <div class="star-row" role="group" aria-label="Pilih rating">

            @for ($i = 1; $i <= 5; $i++)
                <button type="button" class="star" data-value="{{ $i }}"
                    aria-label="{{ $i }} bintang">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 2.5l2.9 6.1 6.6.8-4.9 4.6 1.3 6.6L12 17.3l-5.9 3.3 1.3-6.6L2.5 9.4l6.6-.8z" />
                    </svg>
                </button>
            @endfor

        </div>

        <label class="review-label" for="rating-text">
            Tulis ulasanmu (opsional)
        </label>

        <div class="review-wrap">
            <textarea id="rating-text" maxlength="200"
                placeholder="Ceritakan pengalamanmu menggunakan KejarDedlen..."></textarea>

            <span class="review-count" id="rating-count">0/200</span>
        </div>

        <p class="review-note">
            Ulasanmu akan tampil di halaman depan bersama namamu.
        </p>

        <p class="rating-error" id="rating-error" role="alert"></p>

        <div class="modal-actions">
            <button type="button" class="btn-cancel" id="rating-cancel">Batal</button>
            <button type="button" class="btn-send" id="rating-send">Kirim</button>
        </div>

    </div>
</div>

@endsection

@push('scripts')

<script>
    // MODAL RATING

    var modal = document.getElementById('rating-modal');
    var openButton = document.getElementById('open-rating');
    var closeButton = document.getElementById('rating-close');
    var cancelButton = document.getElementById('rating-cancel');
    var sendButton = document.getElementById('rating-send');

    var stars = document.querySelectorAll('#rating-modal .star');
    var text = document.getElementById('rating-text');
    var count = document.getElementById('rating-count');

    var rating = 0;

    function openModal() {
        modal.classList.add('open');
        document.body.classList.add('modal-open');
    }

    function closeModal() {
        modal.classList.remove('open');
        document.body.classList.remove('modal-open');
    }

    function paint(n) {
        stars.forEach(function(s, i) {
            s.classList.toggle('on', i < n);
        });
    }

    openButton.addEventListener('click', openModal);

    closeButton.addEventListener('click', closeModal);
    cancelButton.addEventListener('click', closeModal);

    modal.addEventListener('click', function(e) {
        if (e.target === modal) closeModal();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeModal();
    });

    stars.forEach(function(star, i) {

        star.addEventListener('mouseenter', function() {
            paint(i + 1);
        });

        star.addEventListener('mouseleave', function() {
            paint(rating);
        });

        star.addEventListener('click', function() {
            rating = i + 1;
            paint(rating);
        });

    });

    text.addEventListener('input', function() {
        count.textContent = text.value.length + '/200';
    });

    sendButton.addEventListener('click', closeModal);
</script>

@endpush
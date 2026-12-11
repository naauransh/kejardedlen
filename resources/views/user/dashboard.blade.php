@extends('layouts.app')

@section('title', 'Dashboard')

@section('header-title', 'Dashboard')

@section('content')

    <main class="dash-content space-y-6">

        {{-- GREETING --}}
        @php
            \Carbon\Carbon::setLocale('id');
        @endphp

        <section class="space-y-2">
            <h2 class="greeting">Halo, {{ auth()->user()->name }}!</h2>

            <p class="greeting-sub">
                {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                · Tetap fokus, garis akhir sudah dekat.
            </p>
        </section>

        {{-- DEADLINE ALERT --}}
        @if ($upcomingTasks->isNotEmpty())
            <div class="dash-alert">
                <svg class="ic">
                    <use href="#i-clock" />
                </svg>
                Ada {{ $upcomingTasks->count() }} tugas yang mendekati deadline
            </div>
        @endif

        {{-- KARTU STATISTIK --}}
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

            <div class="stat-box flex items-center gap-4 min-w-0">
                <span class="stat-icon shrink-0">
                    <svg class="ic">
                        <use href="#i-task" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <strong>{{ $totalMyTasks }}</strong>
                    <small>Total Tugas Saya</small>
                </div>
            </div>

            <div class="stat-box flex items-center gap-4 min-w-0">
                <span class="stat-icon shrink-0">
                    <svg class="ic">
                        <use href="#i-users" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <strong>{{ $totalTeamTasks }}</strong>
                    <small>Total Tugas Kelompok</small>
                </div>
            </div>

            <div class="stat-box flex items-center gap-4 min-w-0">
                <span class="stat-icon shrink-0">
                    <svg class="ic">
                        <use href="#i-clock" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <strong>{{ $totalOverdueTasks }}</strong>
                    <small>Tugas Terlambat</small>
                </div>
            </div>

        </section>

        {{-- GRAFIK --}}
        <section class="grid grid-cols-1 xl:grid-cols-2 gap-5">

            {{-- GRAFIK DONAT --}}
            <article class="panel min-w-0">

                <div class="panel-head flex flex-wrap items-center justify-between gap-3">
                    <h3>Status tugas</h3>
                    <select class="tk-select" id="filterTaskType" name="task_type" aria-label="Filter jenis tugas">
                        <option value="semua" selected>Semua Tugas</option>
                        <option value="my-task">Tugas Saya</option>
                        <option value="team-task">Tugas Kelompok</option>
                    </select>
                </div>



                <div class="status-body" id="task-chart" data-chart='@json($chartData)'>

                    <div class="donut" id="taskDonut">

                        <svg viewBox="0 0 160 160" aria-hidden="true">
                            <circle class="ring ring-belum" cx="80" cy="80" r="60" pathLength="100" />

                            <circle class="ring ring-proses" cx="80" cy="80" r="60" pathLength="100" />

                            <circle class="ring ring-selesai" cx="80" cy="80" r="60" pathLength="100" />
                        </svg>

                        <div class="donut-center">
                            <strong id="donut-total">0</strong>
                            <small>Total</small>
                        </div>

                    </div>

                    <ul class="legend">
                        <li>
                            <i class="dot dot-belum"></i>
                            <span>Belum dikerjakan</span>
                            <b id="count-belum">0</b>
                        </li>
                        <li>
                            <i class="dot dot-proses"></i>
                            <span>Proses</span>
                            <b id="count-proses">0</b>
                        </li>
                        <li>
                            <i class="dot dot-selesai"></i>
                            <span>Selesai</span>
                            <b id="count-selesai">0</b>
                        </li>
                    </ul>

                </div>


            </article>


            {{-- GRAFIK BATANG --}}
            <article class="panel min-w-0">

                <div class="panel-head">
                    <h3>Tugas selesai per hari</h3>
                    <span>7 hari terakhir</span>
                </div>

                <div class="bars">

                    @php
                        $maxBar = max(1, collect($barChartData)->max('total'));
                    @endphp

                    @foreach ($barChartData as $bar)
                        <div class="bar-col" style="--v: {{ ($bar['total'] / $maxBar) * 5 }}">
                            <b>{{ $bar['total'] }}</b>
                            <i class="chart-bar"></i>
                            <span>{{ $bar['hari'] }}</span>
                        </div>
                    @endforeach

                </div>

            </article>


        </section>

        {{-- DEADLINE TERDEKAT --}}
        <section class="deadline-section space-y-4">

            <div class="section-head">
                <h3>Deadline terdekat</h3>

                <div class="flex flex-wrap gap-3 text-sm">
                    <a href="{{ route('user.mytasks.index') }}">
                        Tugas Saya →
                    </a>

                    <a href="{{ route('user.teamtasks.index') }}">
                        Tugas Kelompok →
                    </a>
                </div>
            </div>

            <div class="deadline-grid">
                @forelse ($upcomingTasks as $task)
                    <article class="dl-card dl-urgent">
                        <span class="dl-badge">
                            <svg class="ic">
                                <use href="#i-clock" />
                            </svg>
                            {{ \Carbon\Carbon::parse($task->deadline)->isToday()
                                ? 'Hari ini'
                                : (int) today()->diffInDays($task->deadline) . ' hari lagi' }}
                        </span>

                        <h4>{{ $task->judul }}</h4>
                        <small>
                            Deadline: {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}
                        </small>

                        <span
                            class="inline-flex mt-3 px-3 py-1 rounded-full text-xs font-medium
                            {{ $task->jenis_tugas == 'Tugas Saya' ? 'bg-blue-50 text-blue-700' : 'bg-purple-50 text-purple-700' }}">
                            {{ $task->jenis_tugas }}
                        </span>

                    </article>
                @empty
                    <div class="col-span-full py-10 text-center">
                        <h3 class="text-base font-semibold text-slate-700">
                            Yeay! Tidak ada tugas yang mendekati deadline.
                        </h3>
                    </div>
                @endforelse

            </div>

        </section>


        {{-- BANNER RATING & MODAL --}}
        @if (!auth()->user()->ratings()->exists())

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

            {{-- MODAL RATING --}}
            <div class="modal" id="rating-modal" aria-hidden="true">

                <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="rating-title">

                    <button type="button" class="modal-close" id="rating-close" aria-label="Tutup">
                        &times;
                    </button>

                    <h3 id="rating-title">Beri rating dan ulasan</h3>
                    <p class="modal-sub">Seberapa membantu KejarDedlen untukmu?</p>

                    <form action="{{ route('user.rating.store') }}" method="POST" id="rating-form">
                        @csrf

                        {{-- Nilai rating --}}
                        <input type="hidden" name="rating" id="rating-value">

                        <div class="star-row" role="group" aria-label="Pilih rating">
                            @for ($i = 1; $i <= 5; $i++)
                                <button type="button" class="star" data-value="{{ $i }}"
                                    aria-label="{{ $i }} bintang">
                                    <svg viewBox="0 0 24 24">
                                        <path
                                            d="M12 2.5l2.9 6.1 6.6.8-4.9 4.6 1.3 6.6L12 17.3l-5.9 3.3 1.3-6.6L2.5 9.4l6.6-.8z" />
                                    </svg>
                                </button>
                            @endfor
                        </div>

                        <label class="review-label" for="rating-text">
                            Tulis ulasanmu (opsional)
                        </label>

                        <div class="review-wrap">
                            <textarea id="rating-text" name="ulasan" maxlength="200"
                                placeholder="Ceritakan pengalamanmu menggunakan KejarDedlen..."></textarea>

                            <span class="review-count" id="rating-count">0/200</span>
                        </div>

                        <p class="review-note">
                            Ulasanmu akan tampil di halaman depan bersama namamu.
                        </p>

                        <p class="rating-error" id="rating-error" role="alert"></p>

                        <div class="modal-actions">
                            <button type="button" class="btn-cancel" id="rating-cancel">
                                Batal
                            </button>

                            <button type="submit" class="btn-send" id="rating-send">
                                Kirim
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        @endif


    @endsection

    @push('scripts')
        <script src="{{ asset('assets/app.js') }}"></script>
    @endpush

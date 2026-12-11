@extends('layouts.app')

@section('title', 'My Task index')

@section('header-title', 'My Task')

@section('content')
    <main class="dash-content">

        @php
            $totalTasks = $task->count();
            $completedTasks = $task->where('status', 'selesai')->count();

            $lateTasks = $task
                ->filter(function ($item) {
                    return $item->deadline < now()->toDateString() && $item->status !== 'selesai';
                })
                ->count();

            $nearDeadlineCount = $task
                ->getCollection()
                ->filter(function ($item) {
                    return $item->status != 'selesai' &&
                        \Carbon\Carbon::parse($item->deadline)->between(
                            now()->startOfDay(),
                            now()->addDays(3)->endOfDay(),
                        );
                })
                ->count();
        @endphp

        <!-- STATISTIK -->
        <section class="stat-grid gd-stats mb-7">
            <div class="stat-box">
                <span class="stat-icon">
                    <svg class="ic">
                        <use href="#i-task" />
                    </svg>
                </span>
                <div>
                    <strong>{{ $totalTasks }}</strong>
                    <small>Tugas Saya</small>
                </div>
            </div>

            <div class="stat-box">
                <span class="stat-icon">
                    <svg class="ic">
                        <use href="#i-check" />
                    </svg>
                </span>
                <div>
                    <strong>{{ $completedTasks }}</strong>
                    <small>Selesai</small>
                </div>
            </div>

            <div class="stat-box">
                <span class="stat-icon">
                    <svg class="ic">
                        <use href="#i-alert" />
                    </svg>
                </span>
                <div>
                    <strong>{{ $lateTasks }}</strong>
                    <small>Terlambat</small>
                </div>
            </div>
        </section>

        <!-- Banner deadline -->
        @if ($nearDeadlineCount > 0)
            <div class="dash-alert tk-alert">
                <svg class="ic">
                    <use href="#i-clock" />
                </svg>
                {{ $nearDeadlineCount }} tugas mendekati deadline
                <a href="#near-deadline" class="tk-alert-btn">Lihat</a>
            </div>
        @endif

        <!-- Filter cepat -->
        @if ($nearDeadlineCount > 0)
            <div class="tk-filter">
                <a href="#near-deadline" class="tk-chip">
                    <svg class="ic">
                        <use href="#i-clock" />
                    </svg>
                    Mendekati ({{ $nearDeadlineCount }})
                </a>
                <span class="tk-filter-note">Tugas dengan deadline terdekat</span>
            </div>
        @endif

        <!-- Baris atas: tombol tambah -->
        <div class="tk-toolbar">
            <a href="{{ route('user.mytasks.create') }}" class="tk-add">
                <svg class="ic">
                    <use href="#i-plus" />
                </svg>
                Tambah Tugas
            </a>
        </div>

        <!-- Baris bawah: pencarian dan filter -->
        <form method="GET" action="{{ route('user.mytasks.index') }}" class="tk-toolbar">
            <label class="tk-search">
                <svg class="ic">
                    <use href="#i-search" />
                </svg>
                <input type="text" id="searchTask" name="search" value="{{ $search }}"
                    placeholder="Cari judul tugas..." aria-label="Cari judul tugas">
            </label>

            <select class="tk-select" id="filterStatus" name="status" aria-label="Filter status">
                <option value="">Semua Status</option>
                <option value="belum" {{ $status == 'belum' ? 'selected' : '' }}>Belum</option>
                <option value="proses" {{ $status == 'proses' ? 'selected' : '' }}>Proses</option>
                <option value="selesai" {{ $status == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            <select class="tk-select" id="filterPrioritas" name="prioritas" aria-label="Filter prioritas">
                <option value="">Semua Prioritas</option>
                <option value="tinggi" {{ $prioritas == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                <option value="sedang" {{ $prioritas == 'sedang' ? 'selected' : '' }}>Sedang</option>
                <option value="rendah" {{ $prioritas == 'rendah' ? 'selected' : '' }}>Rendah</option>
            </select>

            <button type="submit" class="tk-add">Cari</button>

            @if ($search || $status || $prioritas)
                <a href="{{ route('user.mytasks.index') }}" class="tk-reset">
                    Reset
                </a>
            @endif
        </form>

        <!-- Daftar tugas -->
        <section class="tk-grid">
            @foreach ($task as $item)
                @php
                    $deadline = \Carbon\Carbon::parse($item->deadline)->startOfDay();
                    $today = now()->startOfDay();

                    $daysLeft = (int) $today->diffInDays($deadline, false);
                    $isLate = $daysLeft < 0 && $item->status != 'selesai';

                    $isNearDeadline = $item->status != 'selesai' && ($isLate || $daysLeft <= 3);
                @endphp
                
                <article
                    class="tk-card
                      {{ $isNearDeadline ? 'tk-urgent' : '' }}
                      {{ $item->status == 'selesai' ? 'tk-done' : '' }}"
                    @if ($isNearDeadline && !isset($nearDeadlineCard)) id="near-deadline"
                      @php 
                      $nearDeadlineCard = true; 
                      @endphp 
                    @endif>

                    <div class="tk-head">
                        <span class="tk-prio tk-prio-high">
                            {{ ucfirst($item->prioritas) }}
                        </span>
                    </div>

                    <h3 class="tk-title">
                        <a href="{{ route('user.mytasks.detail', $item->id) }}" class="tk-link">
                            {{ $item->judul }}
                        </a>
                    </h3>

                    <p class="tk-desc">{{ $item->deskripsi }}</p>

                    <div class="tk-meta">
                        <span
                            class="tk-badge
                            {{ $item->status == 'selesai' ? 'tk-badge-done' : '' }}
                            {{ $isLate ? 'tk-badge-warn' : '' }}">

                            <svg class="ic">
                                <use href="{{ $item->status == 'selesai' ? '#i-check' : '#i-clock' }}" />
                            </svg>

                            @if ($item->status == 'selesai')
                                Selesai
                            @elseif ($isLate)
                                Terlambat
                            @elseif ($daysLeft == 0)
                                Hari ini!
                            @elseif ($daysLeft > 0)
                                {{ $daysLeft }} hari lagi
                            @else
                                {{ ucfirst($item->status) }}
                            @endif
                        </span>

                        <span class="tk-date">
                            {{ \Carbon\Carbon::parse($item->deadline)->translatedFormat('d M Y') }}
                        </span>
                    </div>

                    @php
                        $progress =
                            $item->sub_tasks_count > 0
                                ? round(($item->completed_subtasks_count / $item->sub_tasks_count) * 100)
                                : 0;
                    @endphp

                    <div class="tk-sub">
                        <span>Sub-task {{ $item->completed_subtasks_count }}/{{ $item->sub_tasks_count }}</span>
                        <b>{{ $progress }}%</b>
                    </div>

                    <div class="tk-progress">
                        <i style="--p:{{ $progress }}%"></i>
                    </div>

                    <div class="tk-seg">
                        @foreach (['belum' => 'Belum', 'proses' => 'Proses', 'selesai' => 'Selesai'] as $status => $label)
                            <form method="POST" action="{{ route('user.mytasks.status', $item->id) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ $status }}">
                                <button type="submit"
                                    class="{{ $item->status == $status ? 'active' : '' }}">{{ $label }}</button>
                            </form>
                        @endforeach

                    </div>

                    <div class="tk-actions">
                        <a href="{{ route('user.mytasks.edit', $item->id) }}" class="tk-act tk-act-edit">
                            <svg class="ic">
                                <use href="#i-edit" />
                            </svg>Edit
                        </a>

                        <button type="button" class="tk-act tk-act-del" data-open-delete
                            data-delete-url="{{ route('user.mytasks.delete', $item->id) }}">

                            <svg class="ic">
                                <use href="#i-trash" />
                            </svg>
                            Hapus
                        </button>
                    </div>
                </article>
            @endforeach
        </section>
        {{-- Pagination --}}
        <div class="mt-6">
            {{ $task->links() }}
        </div>
    </main>

    <!-- PINDAHKAN KOMPONEN MODAL KE LUAR KONTEN UTAMA (DI SINI) -->
    <x-delete-modal />

    <script src="{{ asset('assets/app.js') }}"></script>
@endsection

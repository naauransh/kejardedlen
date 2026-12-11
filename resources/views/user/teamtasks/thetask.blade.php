@extends('layouts.app')

@section('title', 'Dashboard Kelompok')
@section('header-title', 'Dashboard Kelompok')

@section('content')
    <main class="dash-content gd-page">

        <a href="{{ route('user.teamtasks.index') }}" class="mm-back">
            <svg class="ic">
                <use href="#i-back" />
            </svg>
            Kembali
        </a>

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

        <!-- HEADER KELOMPOK -->
        <section class="gd-header">
            <div class="gd-header-main">
                <span class="gd-icon">
                    <svg class="ic">
                        <use href="#i-users" />
                    </svg>
                </span>

                <div>
                    <p class="gd-eyebrow">Ruang kolaborasi</p>
                    <h2 class="gd-name">{{ $team->nama ?? $team->judul }}</h2>

                    <div class="gd-members" aria-label="Anggota kelompok">
                        @foreach ($team->members as $member)
                            <span class="gd-member">
                                {{ strtoupper(substr($member->user->name ?? '?', 0, 1)) }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>

            <<div class="gd-actions">
                <a href="{{ route('user.teamtasks.invite', $team->id) }}" class="gd-btn gd-btn-outline">
                    Undang anggota
                </a>

                <a href="{{ route('user.teamtasks.managemember', $team->id) }}" class="gd-btn gd-btn-solid">
                    Kelola anggota
                </a>
                </div>
        </section>

        <!-- STATISTIK -->
        <section class="stat-grid gd-stats">
            <div class="stat-box">
                <span class="stat-icon">
                    <svg class="ic">
                        <use href="#i-task" />
                    </svg>
                </span>
                <div>
                    <strong>{{ $totalTasks }}</strong>
                    <small>Tugas kelompok</small>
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

        <!-- BANNER DEADLINE -->
        @if ($nearDeadlineCount > 0)
            <div class="dash-alert tk-alert gd-alert">
                <svg class="ic">
                    <use href="#i-clock" />
                </svg>
                {{ $nearDeadlineCount }} tugas mendekati deadline
                <a href="#daftar-tugas" class="tk-alert-btn">Lihat</a>
            </div>
        @endif

        @if ($nearDeadlineCount > 0)
            <div class="tk-filter">
                <a href="#daftar-tugas" class="tk-chip">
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
            <a href="{{ route('user.teamtasks.create', $team->id) }}" class="tk-add">
                <svg class="ic">
                    <use href="#i-plus" />
                </svg>
                Tambah Tugas
            </a>
        </div>

        <!-- Baris bawah: pencarian dan filter -->
        <form method="GET" action="{{ route('user.teamtasks.thetask', $team->id) }}" class="tk-toolbar">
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
                <a href="{{ route('user.teamtasks.thetask', $team->id) }}" class="tk-reset">
                    Reset
                </a>
            @endif
        </form>

        <!-- DAFTAR TUGAS -->
        <section class="tk-grid" id="daftar-tugas">

            @forelse ($task as $item)
                @php
                    $progress =
                        $item->sub_tasks_count > 0
                            ? round(($item->completed_subtasks_count / $item->sub_tasks_count) * 100)
                            : 0;

                    $isLate = $item->deadline < now()->toDateString() && $item->status !== 'selesai';

                    $daysLeft = now()
                        ->startOfDay()
                        ->diffInDays(\Carbon\Carbon::parse($item->deadline)->startOfDay(), false);

                    $isNearDeadline = $item->status != 'selesai' && ($isLate || $daysLeft <= 3);
                @endphp

                <article class="tk-card
                    {{ $isNearDeadline ? 'tk-urgent' : '' }}
                        {{ $item->status == 'selesai' ? 'tk-done' : '' }}">

                    <div class="tk-head">
                        <span
                            class="tk-prio
                        {{ $item->prioritas == 'tinggi' ? 'tk-prio-high' : '' }}
                        {{ $item->prioritas == 'sedang' ? 'tk-prio-mid' : '' }}
                        {{ $item->prioritas == 'rendah' ? 'tk-prio-low' : '' }}">
                        {{ ucfirst($item->prioritas) }}
                        </span>
                    </div>

                    <h3 class="tk-title">
                        <a href="{{ route('user.teamtasks.detail', $item->id) }}" class="tk-link">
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

                    <!-- PROGRESS -->
                    <div class="tk-sub">
                        <span>
                            Sub-task
                            {{ $item->completed_subtasks_count }}/{{ $item->sub_tasks_count }}
                        </span>
                        <b>{{ $progress }}%</b>
                    </div>

                    <div class="tk-progress">
                        <i style="--p:{{ $progress }}%"></i>
                    </div>

                    <!-- PEMBUAT TUGAS -->
                    <div class="gd-owner">
                        <span class="gd-owner-avatar">
                            {{ strtoupper(substr($item->creator->name ?? '?', 0, 1)) }}
                        </span>
                        Dibuat oleh {{ $item->creator->name ?? 'Tidak diketahui' }}
                    </div>

                    <!-- STATUS -->
                    <div class="tk-seg">
                        @foreach (['belum' => 'Belum', 'proses' => 'Proses', 'selesai' => 'Selesai'] as $status => $label)
                            <form method="POST" action="{{ route('user.teamtasks.status', $item->id) }}">
                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="status" value="{{ $status }}">

                                <button type="submit" class="{{ $item->status == $status ? 'active' : '' }}">
                                    {{ $label }}
                                </button>
                            </form>
                        @endforeach
                    </div>

                    <!-- AKSI -->
                    <div class="tk-actions">
                        <a href="{{ route('user.teamtasks.edit', $item->id) }}" class="tk-act tk-act-edit">
                            <svg class="ic">
                                <use href="#i-edit" />
                            </svg>
                            Edit
                        </a>

                        <button type="button" class="tk-act tk-act-del" data-open-delete
                            data-delete-url="{{ route('user.teamtasks.delete', $item->id) }}">
                            <svg class="ic">
                                <use href="#i-trash" />
                            </svg>
                            Hapus
                        </button>
                    </div>
                </article>

            @empty
                <div class="col-span-full text-center py-10">
                    <h3 class="font-semibold">Belum Ada Tugas</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Tambahkan tugas pertama untuk tim ini.
                    </p>
                </div>
            @endforelse

        </section>
        {{-- Pagination --}}
        <div class="mt-6">
            {{ $task->links() }}
        </div>
    </main>

    <!-- MODAL HAPUS -->
    <x-delete-modal />

    <script src="{{ asset('assets/app.js') }}"></script>
@endsection

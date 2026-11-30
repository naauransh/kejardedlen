@extends('layouts.app')

@section('title', 'Team Task The Task ')

@section('header-title', 'Team Task')

@section('content')
    <main class="dash-content gd-page">

        <a href="{{ route('user.teamtasks.index') }}" class="mm-back">
            <svg class="ic">
                <use href="#i-back" />
            </svg>
            Kembali
        </a>

        <!-- Kepala kelompok -->
        <section class="gd-header">
            <div class="gd-header-main">
                <span class="gd-icon"><svg class="ic">
                        <use href="#i-users" />
                    </svg></span>
                <div>
                    <p class="gd-eyebrow">Ruang kolaborasi</p>
                    <h2 class="gd-name">{{ $team->judul }}</h2>
                    <p>{{ $team->deskripsi }}</p>
                    <div class="gd-members" aria-label="Anggota kelompok">
                        @foreach ($team->members as $member )
                            <span class="gd-member" title="{{ $member->user->name }}">{{ strtoupper(substr($member->user->name, 0, 1)) }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="gd-actions">
                <a href="{{ route('user.teamtasks.invite', $team->id) }}" class="gd-btn gd-btn-outline">Undang anggota</a>
                <a href="{{ route('user.teamtasks.managemember', $team->id) }}" class="gd-btn gd-btn-solid">Kelola anggota</a>
            </div>
        </section>

        <!-- Kartu angka -->
        <section class="stat-grid gd-stats">
            <div class="stat-box">
                <span class="stat-icon"><svg class="ic">
                        <use href="#i-task" />
                    </svg></span>
                <div><strong>4</strong><small>Tugas kelompok</small></div>
            </div>
            <div class="stat-box">
                <span class="stat-icon"><svg class="ic">
                        <use href="#i-check" />
                    </svg></span>
                <div><strong>1</strong><small>Selesai</small></div>
            </div>
            <div class="stat-box">
                <span class="stat-icon"><svg class="ic">
                        <use href="#i-alert" />
                    </svg></span>
                <div><strong>0</strong><small>Terlambat</small></div>
            </div>
        </section>

        <!-- Banner deadline -->
        <div class="dash-alert tk-alert gd-alert">
            <svg class="ic">
                <use href="#i-clock" />
            </svg>
            2 tugas mendekati deadline
            <a href="#" class="tk-alert-btn">Lihat</a>
        </div>

        <!-- Filter cepat -->
        <div class="tk-filter">
            <a href="#" class="tk-chip">Mendekati (2)</a>
        </div>

        <!-- Baris atas: tombol tambah -->
        <div class="tk-toolbar">
            <a href="{{ route('user.mytasks.create') }}" class="tk-add">
                <svg class="ic">
                    <use href="#i-plus" />
                </svg>
                Tambah Tugas
            </a>
        </div>

        <!-- Pencarian + filter + Tambah Tugas -->
        <div class="tk-toolbar gd-toolbar">
            <label class="tk-search">
                <svg class="ic">
                    <use href="#i-search" />
                </svg>
                <input type="text" placeholder="Cari judul tugas..." aria-label="Cari judul tugas">
            </label>

            <select class="tk-select" aria-label="Filter status">
                <option>Semua</option>
                <option>Belum</option>
                <option>Proses</option>
                <option>Selesai</option>
            </select>

            <select class="tk-select" aria-label="Filter prioritas">
                <option>Semua</option>
                <option>Tinggi</option>
                <option>Sedang</option>
                <option>Rendah</option>
            </select>
        </div>

        <!-- Daftar tugas kelompok (2 kolom) -->
        <section class="tk-grid">
            @forelse ($task as $task)
                <!-- Kartu 1 -->
                <article class="tk-card tk-urgent">
                    <div class="tk-head">
                        <span class="tk-prio tk-prio-high">{{ ucfirst($task->prioritas) }}
                        </span>
                    </div>
                    <h3 class="tk-title"><a href="{{ route('user.teamtasks.detail') }}"
                            class="tk-link">{{ $task->judul }}</a>
                    </h3>
                    <p class="tk-desc">{{ $task->deskripsi }}</p>
                    <div class="tk-meta">
                        <span class="tk-badge tk-badge-warn"><svg class="ic">
                                <use href="#i-clock" />
                            </svg>Hari ini!</span>
                        <span
                            class="tk-date">{{ $task->deadline ? \Carbon\Carbon::parse($task->deadline)->format('d, M, Y') : 'Belum Ada Deadline' }}</span>
                    </div>

                    @php
                        $progress =
                            $item->sub_tasks_count > 0
                                ? round(($item->completed_subtasks_count / $item->sub_tasks_count) * 100)
                                : 0;
                    @endphp

                    <div class="tk-sub"><span>Sub-task
                            {{ $item->completed_subtasks_count }}/{{ $item->sub_tasks_count }}</span><b>{{ $progress }}%</b>
                    </div>
                    <div class="tk-progress"><i style="--p:{{ $progress }}%"></i></div>
                    <div class="gd-owner"><span class="gd-owner-avatar">NM</span>Dibuat oleh {{ $task->creator->nama }}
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
                        <a href="{{ route('user.teamtasks.edit') }}" class="tk-act tk-act-edit"><svg class="ic">
                                <use href="#i-edit" />
                            </svg>Edit</a>
                        <button type="button" class="tk-act tk-act-del" data-open-delete><svg class="ic">
                                <use href="#i-trash" />
                            </svg>Hapus</button>
                    </div>
                </article>

                @empty
                    <div class="col-span-full py-10 text-center">
                        <h3 class="text-base font-semibold text-slate-700">
                            Belum Ada Tugas Dalam Kelompok Ini.
                        </h3>
                    </div>
                @endforelse
            </section>

        </main>
        <!-- PINDAHKAN KOMPONEN MODAL KE LUAR KONTEN UTAMA (DI SINI) -->
        <x-delete-modal />

        <script src="{{ asset('assets/app.js') }}"></script>
    @endsection

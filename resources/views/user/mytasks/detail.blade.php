@extends('layouts.app')

@section('title', 'Detail Team Task')

@section('header-title', 'Team Task')

@section('content')
    <main class="dash-content">

        <a href="{{ route('user.mytasks.index') }}" class="mm-back">
            <svg class="ic">
                <use href="#i-back" />
            </svg>
            Kembali
        </a>

        <!-- Banner deadline -->
        <div class="dash-alert td-alert">
            <svg class="ic">
                <use href="#i-clock" />
            </svg>
            @if (now()->startOfDay()->diffInDays($task->deadline, false) > 0)
                Deadline {{ now()->startOfDay()->diffInDays($task->deadline, false) }} hari lagi. Pastikan tugasmu telah
                selesai dikerjakan!
            @elseif (now()->isSameDay($task->deadline))
                Deadline hari ini. Pastikan tugasmu telah selesai dikerjakan!
            @else
                Deadline sudah terlewat.
            @endif
        </div>

        <!-- Kartu detail -->
        <article class="td-card">

            <!-- Judul + tombol Ubah / Hapus -->
            <div class="td-head">
                <div class="td-head-text">
                    <div class="td-badges">
                        <span class="tk-prio tk-prio-high">{{ $task->prioritas }}</span>
                        <span class="tk-badge tk-badge-warn"><svg class="ic">
                                <use href="#i-clock" />
                            </svg>
                            @if (now()->startOfDay()->diffInDays($task->deadline, false) > 0)
                                {{ now()->startOfDay()->diffInDays($task->deadline, false) }} hari lagi.
                            @elseif (now()->isSameDay($task->deadline))
                                Hari ini.
                            @else
                                Terlewat.
                            @endif
                        </span>
                    </div>
                    <h2 class="td-title">{{ $task->judul }}</h2>
                    <p class="td-desc">{{ $task->deskripsi }}</p>
                </div>

                <div class="td-actions">
                    <a href="{{ route('user.mytasks.edit', $task->id) }}" class="td-btn"><svg class="ic">
                            <use href="#i-edit" />
                        </svg>Edit</a>
                    <button type="button" class="td-btn td-btn-danger" data-open-delete
                        data-delete-url="{{ route('user.mytasks.delete', $task->id) }}">
                        <svg class="ic">
                            <use href="#i-trash" />
                        </svg>
                        Hapus
                    </button>
                </div>
            </div>

            <!-- Deadline + Status -->
            <div class="td-info">
                <div>
                    <span class="td-label">Deadline</span>
                    <strong class="td-deadline">{{ $task->deadline }}</strong>
                </div>
                <div>
                    <span class="td-label">Status</span>
                    <div class="td-seg">
                        <button type="button" class="{{ $task->status == 'belum' ? 'active' : '' }}">Belum</button>
                        <button type="button" class="{{ $task->status == 'proses' ? 'active' : '' }}">Proses</button>
                        <button type="button" class="{{ $task->status == 'selesai' ? 'active' : '' }}">Selesai</button>
                    </div>
                </div>
            </div>

            <!-- Sub-task -->
            <section class="td-sub">
                <h3>Sub-task {{ $completedSubtasks }}/{{ $totalSubtasks }}</h3>

                <div class="td-sub-meta">
                    <span>Sub-task {{ $completedSubtasks }}/{{ $totalSubtasks }}</span><b>{{ $progress }}%</b>
                </div>
                <div class="td-progress"><i style="--p:{{ $progress }}%"></i></div>

                <ul class="td-list">
                    @forelse ($task->subTasks as $subtask)
                        <li class="td-item">
                            <form method="POST"
                                action="/mytasks/{{ $task->id }}/subtasks/{{ $subtask->id }}/toggle">
                                @csrf
                                @method('PATCH')

                                <input type="checkbox" id="st{{ $subtask->id }}"
                                    {{ $subtask->status == 'selesai' ? 'checked' : '' }} onchange="this.form.submit()">
                            </form>
                            <label for="st{{ $subtask->id }}">{{ $subtask->judul }}</label>

                            <form method="POST"
                                action="{{ route('user.mytasks.subtasks.delete', [$task->id, $subtask->id]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="td-del" aria-label="Hapus sub-task"><svg class="ic">
                                        <use href="#i-trash" />
                                    </svg>
                                </button>
                            </form>
                        </li>
                    @empty
                        <div class="col-span-full py-10 text-center">
                            <h3 class="text-base font-semibold text-slate-700">
                                Belum Ada Subtask
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                Tambahkan subtask untuk memudahkanmu!
                            </p>
                        </div>
                    @endforelse
                </ul>

                <form method="POST" action="{{ route('user.mytasks.subtasks.store', $task->id) }}" class="td-add">
                    @csrf
                    <input type="text" name="judul" placeholder="Tambah sub-task..." aria-label="Tambah sub-task">
                    <button type="submit" class="td-btn">Tambah</button>
                </form>
            </section>

        </article>

    </main>

    <!-- PINDAHKAN KOMPONEN MODAL KE LUAR KONTEN UTAMA (DI SINI) -->
    <x-delete-modal />

    <script src="{{ asset('assets/app.js') }}"></script>
@endsection

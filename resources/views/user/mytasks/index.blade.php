@extends('layouts.app')

@section('title', 'My Task index')

@section('header-title', 'My Task')

@section('content')
    <main class="dash-content">

        <!-- Banner deadline -->
        <div class="dash-alert tk-alert">
            <svg class="ic">
                <use href="#i-clock" />
            </svg>
            1 tugas mendekati deadline
            <a href="#" class="tk-alert-btn">Lihat</a>
        </div>

        <!-- Filter cepat -->
        <div class="tk-filter">
            <a href="#" class="tk-chip">
                <svg class="ic">
                    <use href="#i-clock" />
                </svg>
                Mendekati (1)
            </a>
            <span class="tk-filter-note">Lihat loading</span>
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
                <option value="">Semua</option>
                <option value="belum" {{ $status == 'belum' ? 'selected' : '' }}>Belum</option>
                <option value="proses" {{ $status == 'proses' ? 'selected' : '' }}>Proses</option>
                <option value="selesai" {{ $status == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            <select class="tk-select" id="filterPrioritas" name="prioritas" aria-label="Filter prioritas">
                <option value="">Semua</option>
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
                <article class="tk-card tk-urgent">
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
                        <span class="tk-badge tk-badge-warn">
                            <svg class="ic">
                                <use href="#i-clock" />
                            </svg>
                            {{ ucfirst($item->status) }}
                        </span>

                        <span class="tk-date">{{ $item->deadline }}</span>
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
    </main>

    <!-- PINDAHKAN KOMPONEN MODAL KE LUAR KONTEN UTAMA (DI SINI) -->
    <x-delete-modal />

    <script src="{{ asset('assets/app.js') }}"></script>
@endsection

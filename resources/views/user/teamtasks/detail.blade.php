@extends('layouts.app')

@section('title', 'Detail Team Task')

@section('header-title', 'Team Task')

@section('content')
    <main class="dash-content">

        <a href="{{ route('user.teamtasks.thetask') }}" class="mm-back">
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
            Deadline 2 hari lagi. Pastikan tugas ini segera selesai.
        </div>

        <!-- Kartu detail -->
        <article class="td-card">

            <!-- Judul + tombol Ubah / Hapus -->
            <div class="td-head">
                <div class="td-head-text">
                    <div class="td-badges">
                        <span class="tk-prio tk-prio-high">Tinggi</span>
                        <span class="tk-badge tk-badge-warn"><svg class="ic">
                                <use href="#i-clock" />
                            </svg>2 hari lagi</span>
                    </div>
                    <h2 class="td-title">Revisi proposal skripsi</h2>
                    <p class="td-desc">Perbaiki latar belakang dan rumusan masalah.</p>
                </div>

                <div class="td-actions">
                    <a href="{{ route('user.teamtasks.edit') }}" class="td-btn"><svg class="ic">
                            <use href="#i-edit" />
                        </svg>Edit</a>
                    <button type="button" class="td-btn" data-open-delete><svg class="ic">
                            <use href="#i-trash" />
                        </svg>Hapus</button>
                </div>
            </div>

            <!-- Deadline + Status -->
            <div class="td-info">
                <div>
                    <span class="td-label">Deadline</span>
                    <strong class="td-deadline">5 Nov 2026</strong>
                </div>
                <div>
                    <span class="td-label">Status</span>
                    <div class="td-seg">
                        <button type="button" class="active">Belum</button>
                        <button type="button">Proses</button>
                        <button type="button">Selesai</button>
                    </div>
                </div>
            </div>

            <!-- Sub-task -->
            <section class="td-sub">
                <h3>Sub-task 1/5</h3>

                <div class="td-sub-meta">
                    <span>Sub-task 1/5</span><b>20%</b>
                </div>
                <div class="td-progress"><i style="--p:20%"></i></div>

                <ul class="td-list">
                    <li class="td-item">
                        <input type="checkbox" id="st1" checked>
                        <label for="st1">Langkah 1: Revisi proposal skripsi</label>
                        <button type="button" class="td-del" aria-label="Hapus sub-task"><svg class="ic">
                                <use href="#i-trash" />
                            </svg></button>
                    </li>
                    <li class="td-item">
                        <input type="checkbox" id="st2">
                        <label for="st2">Langkah 2: Revisi proposal skripsi</label>
                        <button type="button" class="td-del" aria-label="Hapus sub-task"><svg class="ic">
                                <use href="#i-trash" />
                            </svg></button>
                    </li>
                    <li class="td-item">
                        <input type="checkbox" id="st3">
                        <label for="st3">Langkah 3: Revisi proposal skripsi</label>
                        <button type="button" class="td-del" aria-label="Hapus sub-task"><svg class="ic">
                                <use href="#i-trash" />
                            </svg></button>
                    </li>
                    <li class="td-item">
                        <input type="checkbox" id="st4">
                        <label for="st4">Langkah 4: Revisi proposal skripsi</label>
                        <button type="button" class="td-del" aria-label="Hapus sub-task"><svg class="ic">
                                <use href="#i-trash" />
                            </svg></button>
                    </li>
                    <li class="td-item">
                        <input type="checkbox" id="st5">
                        <label for="st5">Langkah 5: Revisi proposal skripsi</label>
                        <button type="button" class="td-del" aria-label="Hapus sub-task"><svg class="ic">
                                <use href="#i-trash" />
                            </svg></button>
                    </li>
                </ul>

                <form class="td-add" action="#" method="post">
                    <input type="text" name="subtask" placeholder="Tambah sub-task..." aria-label="Tambah sub-task">
                    <button type="submit" class="td-btn">Tambah</button>
                </form>
            </section>

        </article>

    </main>

    <!-- PINDAHKAN KOMPONEN MODAL KE LUAR KONTEN UTAMA (DI SINI) -->
    <x-delete-modal />

    <script src="{{ asset('assets/app.js') }}"></script>
@endsection

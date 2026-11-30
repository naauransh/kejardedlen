@extends('layouts.app')

@section('title', 'Edit Team Task')

@section('header-title', 'Team Task')

@section('content')
    <main class="dash-content">

        <a href="{{ route('user.teamtasks.thetask') }}" class="mm-back">
            <svg class="ic">
                <use href="#i-back" />
            </svg>
            Kembali
        </a>

        <form class="at-card" action="#" method="post">

            <h2 class="at-title">Ubah tugas</h2>
            <p class="at-sub">Isi detail tugas dan pecah menjadi langkah kecil.</p>

            <!-- Judul -->
            <div class="at-field">
                <label for="judul">Judul</label>
                <input type="text" id="judul" name="judul" value="Revisi proposal skripsi" required>
            </div>

            <!-- Deskripsi -->
            <div class="at-field">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi">Perbaiki latar belakang dan rumusan masalah.</textarea>
            </div>

            <!-- Prioritas -->
            <div class="at-field">
                <span class="at-label">Prioritas</span>
                <div class="at-prio">
                    <input type="radio" id="prio-tinggi" name="prioritas" value="tinggi" checked>
                    <label for="prio-tinggi">Tinggi</label>

                    <input type="radio" id="prio-sedang" name="prioritas" value="sedang">
                    <label for="prio-sedang">Sedang</label>

                    <input type="radio" id="prio-rendah" name="prioritas" value="rendah">
                    <label for="prio-rendah">Rendah</label>
                </div>
            </div>

            <!-- Deadline + Status -->
            <div class="at-row">
                <div class="at-field">
                    <label for="deadline">Deadline</label>
                    <input type="date" id="deadline" name="deadline" value="2026-11-05">
                </div>

                <div class="at-field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="belum" selected>Belum</option>
                        <option value="proses">Proses</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
            </div>

            <!-- Sub-task -->
            <div class="at-subtask">
                <div class="at-subtask-head">
                    <h3>Sub-task</h3>
                    <span class="at-count">5 langkah</span>
                </div>

                <!-- Daftar langkah (bisa diedit langsung) -->
                <ul class="at-edit-list">
                    <li class="at-edit-row">
                        <span class="at-num">1</span>
                        <input type="text" name="subtasks[]" value="Langkah 1: Revisi proposal skripsi"
                            aria-label="Langkah 1">
                        <button type="button" class="at-edit-del" aria-label="Hapus langkah 1"><svg class="ic">
                                <use href="#i-trash" />
                            </svg></button>
                    </li>
                    <li class="at-edit-row">
                        <span class="at-num">2</span>
                        <input type="text" name="subtasks[]" value="Langkah 2: Revisi proposal skripsi"
                            aria-label="Langkah 2">
                        <button type="button" class="at-edit-del" aria-label="Hapus langkah 2"><svg class="ic">
                                <use href="#i-trash" />
                            </svg></button>
                    </li>
                    <li class="at-edit-row">
                        <span class="at-num">3</span>
                        <input type="text" name="subtasks[]" value="Langkah 3: Revisi proposal skripsi"
                            aria-label="Langkah 3">
                        <button type="button" class="at-edit-del" aria-label="Hapus langkah 3"><svg class="ic">
                                <use href="#i-trash" />
                            </svg></button>
                    </li>
                    <li class="at-edit-row">
                        <span class="at-num">4</span>
                        <input type="text" name="subtasks[]" value="Langkah 4: Revisi proposal skripsi"
                            aria-label="Langkah 4">
                        <button type="button" class="at-edit-del" aria-label="Hapus langkah 4"><svg class="ic">
                                <use href="#i-trash" />
                            </svg></button>
                    </li>
                    <li class="at-edit-row">
                        <span class="at-num">5</span>
                        <input type="text" name="subtasks[]" value="Langkah 5: Revisi proposal skripsi"
                            aria-label="Langkah 5">
                        <button type="button" class="at-edit-del" aria-label="Hapus langkah 5"><svg class="ic">
                                <use href="#i-trash" />
                            </svg></button>
                    </li>
                </ul>

                <!-- Tambah langkah baru -->
                <div class="at-subtask-add">
                    <input type="text" id="subtask-input" placeholder="Tambah sub-task..."
                        aria-label="Tambah sub-task">
                    <button type="button" class="at-btn-outline">Tambah</button>
                </div>
            </div>

            <!-- Tombol aksi -->
            <div class="at-actions">
                <a href="{{ route('user.teamtasks.thetask') }}" class="at-btn-outline">Batal</a>
                <button type="submit" class="at-btn-solid">Simpan</button>
            </div>

        </form>

    </main>
@endsection

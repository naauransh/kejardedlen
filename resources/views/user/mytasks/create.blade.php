@extends('layouts.app')

@section('title', 'Create My Task')

@section('header-title', 'My Task')

@section('content')
    <main class="dash-content">

        <form method="POST" action="{{ route('user.mytasks.store') }}" class="at-card">
            @csrf

            <h2 class="at-title">Tambah tugas</h2>
            <p class="at-sub">Isi detail tugas dan pecah menjadi langkah kecil.</p>

            <!-- Judul -->
            <div class="at-field">
                <label for="judul">Judul</label>
                <input type="text" id="judul" name="judul" placeholder="Contoh: Kumpul laporan PKL" required>
            </div>

            <!-- Deskripsi -->
            <div class="at-field">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" placeholder="Tambahkan catatan tugas..."></textarea>
            </div>

            <!-- Prioritas (radio, tampil seperti tombol pil) -->
            <div class="at-field">
                <span class="at-label">Prioritas</span>
                <div class="at-prio">
                    <input type="radio" id="prio-tinggi" name="prioritas" value="tinggi">
                    <label for="prio-tinggi">Tinggi</label>

                    <input type="radio" id="prio-sedang" name="prioritas" value="sedang" checked>
                    <label for="prio-sedang">Sedang</label>

                    <input type="radio" id="prio-rendah" name="prioritas" value="rendah">
                    <label for="prio-rendah">Rendah</label>
                </div>
            </div>

            <!-- Deadline + Status -->
            <div class="at-row">
                <div class="at-field">
                    <label for="deadline">Deadline</label>
                    <input type="date" id="deadline" name="deadline" required>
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
                    <span class="at-count">0 langkah</span>
                </div>

                <div class="at-subtask-add">
                    <input type="text" id="subtask-input" placeholder="Tambah sub-task..." aria-label="Tambah sub-task">
                    <button type="submit" class="at-btn-outline">Tambah</button>
                </div>

                <!-- Daftar sub-task yang sudah ditambahkan akan muncul di sini.
                   Contoh satu item:
                   <li class="at-subtask-item"><span>Tulis latar belakang</span><button type="button" aria-label="Hapus">&times;</button></li> -->
                <ul class="at-subtask-list" id="subtask-list"></ul>
            </div>

            <!-- Tombol aksi -->
            <div class="at-actions">
                <a href="{{ route('user.mytasks.index') }}" class="at-btn-outline">Batal</a>
                <button type="submit" class="at-btn-solid">Simpan</button>
            </div>

        </form>

    </main>
@endsection

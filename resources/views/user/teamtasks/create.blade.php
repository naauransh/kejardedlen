@extends('layouts.app')

@section('title', 'Create Team Task')

@section('header-title', 'Team Task')

@section('content')
    <main class="dash-content">

        <form method="POST" action="{{ route('user.teamtasks.tasks.store', $team->id) }}" class="at-card">
            @csrf
            <h2 class="at-title">Tambah tugas</h2>
            <p class="at-sub">Isi detail tugas dan pecah menjadi langkah kecil.</p>

            <!-- Judul -->
            <div class="at-field">
                <label for="judul">Judul</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul') }}"
                    placeholder="Contoh: Kumpul laporan PKL" required>
            </div>

            <!-- Deskripsi -->
            <div class="at-field">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" placeholder="Tambahkan catatan tugas...">{{ old('deskripsi') }}</textarea>
            </div>

            <!-- Prioritas (radio, tampil seperti tombol pil) -->
            <div class="at-field">
                <span class="at-label">Prioritas</span>
                <div class="at-prio">
                    <input type="radio" id="prio-tinggi" name="prioritas" value="tinggi"
                        {{ old('prioritas') == 'tinggi' ? 'checked' : '' }}>
                    <label for="prio-tinggi">Tinggi</label>

                    <input type="radio" id="prio-sedang" name="prioritas" value="sedang"
                        {{ old('prioritas') == 'sedang' ? 'checked' : '' }}>
                    <label for="prio-sedang">Sedang</label>

                    <input type="radio" id="prio-rendah" name="prioritas" value="rendah"
                        {{ old('prioritas') == 'rendah' ? 'checked' : '' }}>
                    <label for="prio-rendah">Rendah</label>
                </div>
            </div>

            <!-- Deadline + Status -->
            <div class="at-row">
                <div class="at-field">
                    <label for="deadline">Deadline</label>
                    <input type="date" id="deadline" name="deadline" value="{{ old('deadline') }}" required>
                </div>

                <div class="at-field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="belum" {{ old('status') == 'belum' ? 'selected' : '' }}>Belum</option>
                        <option value="proses" {{ old('status') == 'proses' ? 'selected' : '' }}>Proses</option>
                        <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
            </div>

            <!-- Tombol aksi -->
            <div class="at-actions">
                <a href="{{ route('user.teamtasks.thetask', $team->id) }}" class="at-btn-outline">Batal</a>
                <button type="submit" class="at-btn-solid">Simpan</button>
            </div>

        </form>

    </main>
@endsection

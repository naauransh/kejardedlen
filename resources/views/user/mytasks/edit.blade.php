@extends('layouts.app')

@section('title', 'Edit My Task')

@section('header-title', 'My Task')

@section('content')
    <main class="dash-content">

        <a href="{{ route('user.mytasks.index') }}" class="mm-back">
            <svg class="ic">
                <use href="#i-back" />
            </svg>
            Kembali
        </a>

        <form method="POST" action="{{ route('user.mytasks.update', $task->id) }}" class="at-card">
            @csrf
            @method('PUT')

            <h2 class="at-title">Ubah tugas</h2>
            <p class="at-sub">Isi detail tugas dan pecah menjadi langkah kecil.</p>

            <!-- Judul -->
            <div class="at-field">
                <label for="judul">Judul</label>
                <input type="text" id="judul" name="judul" value="{{ $task->judul }}" required>
            </div>

            <!-- Deskripsi -->
            <div class="at-field">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi">{{ $task->deskripsi }}</textarea>
            </div>

            <!-- Prioritas -->
            <div class="at-field">
                <span class="at-label">Prioritas</span>
                <div class="at-prio">
                    <input type="radio" id="prio-tinggi" name="prioritas" value="tinggi"
                        {{ $task->prioritas == 'tinggi' ? 'checked' : '' }}>
                    <label for="prio-tinggi">Tinggi</label>

                    <input type="radio" id="prio-sedang" name="prioritas" value="sedang"
                        {{ $task->prioritas == 'sedang' ? 'checked' : '' }}>
                    <label for="prio-sedang">Sedang</label>

                    <input type="radio" id="prio-rendah" name="prioritas" value="rendah"
                        {{ $task->prioritas == 'rendah' ? 'checked' : '' }}>
                    <label for="prio-rendah">Rendah</label>
                </div>
            </div>

            <!-- Deadline + Status -->
            <div class="at-row">
                <div class="at-field">
                    <label for="deadline">Deadline</label>
                    <input type="date" id="deadline" name="deadline" value="{{ $task->deadline }}">
                </div>

                <div class="at-field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="belum" {{ $task->status == 'belum' ? 'selected' : '' }}>Belum</option>
                        <option value="proses" {{ $task->status == 'proses' ? 'selected' : '' }}>Proses</option>
                        <option value="selesai" {{ $task->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
            </div>

            <!-- Sub-task -->
            <div class="at-subtask">
                <div class="at-subtask-head">
                    <h3>Sub-task</h3>
                    <span class="at-count">{{ $task->subTasks->count() }} langkah</span>
                </div>

                <!-- Daftar langkah (bisa diedit langsung) -->
                <ul class="at-edit-list">
                    @foreach ($task->subTasks as $index => $subtask)
                        <li class="at-edit-row">
                            <span class="at-num">{{ $index + 1 }}</span>
                            <input type="text" name="subtasks[{{ $subtask->id }}]" value="{{ $subtask->judul }}"
                                aria-label="{{ $index + 1 }}">
                            <button type="submit" form="delete-subtask-{{ $subtask->id }}" class="at-edit-del"
                                aria-label="Hapus langkah {{ $index + 1 }}">
                                <svg class="ic">
                                    <use href="#i-trash" />
                                </svg>
                            </button>
                        </li>
                    @endforeach
                </ul>

                <!-- Tambah langkah baru -->
                <form method="POST" action="{{ route('user.mytasks.subtasks.store', $task->id) }}">
                    @csrf
                    <div class="at-subtask-add">
                        <input type="text" name="judul" form="add-subtask-form" id="subtask-input"
                            placeholder="Tambah sub-task..." aria-label="Tambah sub-task" required>

                        <button type="submit" form="add-subtask-form" class="at-btn-outline">
                            Tambah
                        </button>
                    </div>
                </form>

                <!-- Tombol aksi -->
                <div class="at-actions">
                    <a href="{{ route('user.mytasks.index') }}" class="at-btn-outline">Batal</a>
                    <button type="submit" class="at-btn-solid">Simpan</button>
                </div>
            </div>



        </form>
        {{-- FORM TAMBAH SUBTASK --}}
        <form id="add-subtask-form" method="POST" action="{{ route('user.mytasks.subtasks.store', $task->id) }}">
            @csrf
        </form>
        
        {{-- FORM HAPUS SUBTASK --}}
        @foreach ($task->subTasks as $subtask)
            <form id="delete-subtask-{{ $subtask->id }}" method="POST"
                action="{{ route('user.mytasks.subtasks.delete', [$task->id, $subtask->id]) }}">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    </main>
@endsection

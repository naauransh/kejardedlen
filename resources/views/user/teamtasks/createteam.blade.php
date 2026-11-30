@extends('layouts.app')

@section('title', 'Buat Kelompok')

@section('header-title', 'Team Task')

@section('content')
    <main class="dash-content">

        <a href="{{ route('user.teamtasks.index') }}" class="mm-back">
            <svg class="ic">
                <use href="#i-back" />
            </svg>
            Kembali
        </a>

        <section class="at-card">
            <h2 class="at-title">Buat kelompok</h2>
            <p class="at-sub">Mulai ruang kerja baru untuk mengerjakan tugas bareng temanmu.</p>

            <form method="POST" action="{{ route('user.teamtasks.store') }}">
                @csrf

                <div class="at-field">
                    <label for="judul">Nama kelompok</label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul') }}"
                        placeholder="Contoh: Kelompok Skripsi" required>
                    @error('judul')
                        <p class="rating-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="at-field">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" placeholder="Ceritakan tujuan kelompok ini...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="rating-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="at-actions">
                    <a href="{{ route('user.teamtasks.index') }}" class="at-btn-outline">Batal</a>
                    <button type="submit" class="at-btn-solid">Simpan</button>
                </div>
            </form>
        </section>

    </main>
@endsection
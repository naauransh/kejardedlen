@extends('layouts.app')

@section('title', 'Menang Member Team Task')

@section('header-title', 'Team Task')

@section('content')
    <main class="dash-content">

        <a href="{{ route('user.teamtasks.thetask', $team->id) }}" class="mm-back">
            <svg class="ic">
                <use href="#i-back" />
            </svg>
            Kembali
        </a>

        {{-- ALERT --}}
        @if (session('success'))
            <div class="at-alert at-alert-success">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="at-alert at-alert-error">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="at-alert at-alert-error">
                @foreach ($errors->all() as $error)
                    <span>{{ $error }}</span>
                @endforeach
            </div>
        @endif


        <div class="mm-layout">

            <!-- Daftar anggota -->
            <section class="mm-card">
                <h2 class="mm-title">Anggota kelompok</h2>
                <p class="mm-sub">{{ $team->members->count() + 1 }} orang di {{ $team->judul }}
                </p>

                <ul class="mm-list">

                    {{-- owner --}}
                    <li class="mm-member">
                        <span class="mm-avatar">{{ strtoupper(substr($team->creator->name, 0, 2)) }}
                        </span>
                        <div class="mm-info">
                            <strong>{{ $team->creator->name }}</strong>
                            <small>Owner</small>
                        </div>
                    </li>

                    {{-- anggota --}}
                    @forelse ($team->members as $member)
                        <li class="mm-member">
                            <span class="mm-avatar">B</span>
                            <div class="mm-info">
                                <strong>{{ $member->user->name }}</strong>
                                <small>Anggota</small>
                            </div>
                            @if (auth()->id() == $team->created_by)
                                {{-- Tombol khusus owner --}}
                                <form method="POST"
                                    action="{{ route('user.teamtasks.managemember.delete', [$team->id, $member->user->id]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="mm-btn" data-confirm-title="Keluarkan anggota ini?"
                                        data-confirm-desc="{{ $member->user->name }} akan dikeluarkan dari kelompok."
                                        data-confirm-ok="Keluarkan">Keluarkan</button>
                                </form>
                            @elseif (auth()->id() == $member->user_id)
                                {{-- Tombol anggota untuk keluar sendiri --}}
                                <form method="POST"
                                    action="{{ route('user.teamtasks.managemember.delete', [$team->id, $member->user->id]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="mm-btn" data-confirm-title="Keluar dari kelompok?"
                                        data-confirm-desc="Kamu akan keluar dari kelompok ini."
                                        data-confirm-ok="Keluar">Keluar</button>
                                </form>
                            @endif
                        </li>
                    @empty
                        <li class="mm-member">
                            <div class="mm-info">
                                <small>Belum ada anggota lain.</small>
                            </div>
                        </li>
                    @endforelse
                </ul>
            </section>

            <!-- Pengaturan kelompok -->
            <aside class="mm-side">
                <h2 class="mm-side-title">Pengaturan kelompok</h2>

                <form method="POST" action="{{ route('user.teamtasks.managemember.update', $team->id) }}">
                    @csrf
                    @method('PUT')
                    <label class="mm-label" for="judul">Nama kelompok</label>
                    <input type="text" id="judul" name="judul" class="mm-input"
                        value="{{ old('judul', $team->judul) }}" required>

                    <label class="mm-label" for="nama-kelompok">Deskripsi</label>
                    <input type="text" id="deskripsi" name="deskripsi" class="mm-input"
                        value="{{ old('deskripsi', $team->deskripsi) }}" required>

                    <button type="submit" class="mm-save">Simpan Perubahan</button>
                </form>

                <div class="mm-danger">
                    <h3>Hapus kelompok</h3>
                    <p>Semua tugas kelompok ikut terhapus.</p>

                    <form method="POST" action="{{ route('user.teamtasks.deleteteam', $team->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="mm-btn" data-confirm-title="Hapus kelompok ini?"
                            data-confirm-desc="Semua tugas kelompok ikut terhapus. Tindakan ini tidak bisa dibatalkan."
                            data-confirm-ok="Hapus">Hapus kelompok</button>
                    </form>

                </div>
            </aside>

        </div>

    </main>

    <!-- PINDAHKAN KOMPONEN MODAL KE LUAR KONTEN UTAMA (DI SINI) -->
    <x-delete-modal />

    <script src="{{ asset('assets/app.js') }}"></script>
@endsection

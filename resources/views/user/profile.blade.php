@extends('layouts.app')

@section('title', 'Profil')

@section('header-title', 'Profil')

@section('content')
    <!-- ===== KONTEN UTAMA ===== -->
    <main class="dash-content">

        <div class="pf-layout">

            <!-- Ringkasan akun (kiri) -->
            <aside class="pf-summary">
                <span class="pf-avatar" aria-hidden="true">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                <h2 class="pf-name">{{ $user->name }}</h2>
                <p class="pf-email">{{ $user->email }} </p>

                <div class="pf-stats">
                    <div><strong>{{ $totalTasks }}</strong><span>Total</span></div>
                    <div><strong>{{ $processTasks }}</strong><span>Proses</span></div>
                    <div><strong>{{ $completedTasks }}</strong><span>Selesai</span></div>
                </div>
            </aside>

            <!-- Form (kanan) -->
            <form method="POST" action="{{ route('profile.update') }}" class="pf-card">
                @csrf
                @method('PUT')
                <h2 class="pf-title">Profil saya</h2>
                <p class="pf-sub">Perbarui informasi akunmu.</p>

                @if ($errors->any())
                    <div class="pf-error">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="pf-grid">
                    <div class="pf-field">
                        <label for="name">Nama</label>
                        <input type="text" id="nama" name="name" value="{{ $user->name }}" autocomplete="name"
                            required>
                    </div>

                    <div class="pf-field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ $user->email }}" autocomplete="email"
                            required readonly>
                    </div>
                </div>

                <!-- Ganti password -->
                <section class="pf-section">
                    <h3 class="mb-5">Ganti password</h3>

                    @if ($errors->any())
                        <div class="pf-error">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <div class="pf-grid">
                        <div class="pf-field">
                            <label for="password-lama">Password lama</label>
                            <input type="password" id="current_password" name="current_password"
                                autocomplete="current-password">
                        </div>

                        <div class="pf-field">
                            <label for="password-baru">Password baru</label>
                            <input type="password" id="new_password" name="new_password" autocomplete="new-password">
                            <p class="pf-help">Minimal 8 karakter.</p>
                        </div>

                        <div class="pf-field">
                            <label for="new_password_confirmation">Konfirmasi password baru</label>
                            <input type="password" id="new_password_confirmation" name="new_password_confirmation"
                                autocomplete="new-password">
                        </div>
                    </div>
                </section>

                <div class="pf-actions">
                    <button type="submit" class="pf-save">Simpan perubahan</button>
                </div>

            </form>

        </div>

    </main>
@endsection

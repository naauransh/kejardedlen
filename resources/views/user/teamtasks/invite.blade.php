@extends('layouts.app')

@section('title', 'Undang Anggota')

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


        <section class="at-card">
            <h2 class="at-title">Undang anggota</h2>
            <p class="at-sub">Kirim undangan lewat email ke teman yang sudah punya akun KejarDedlen.</p>

            <!-- Form undang -->
            <form method="POST" action="{{ route('user.teamtasks.storeInvite', $team->id) }}" class="at-field">
                @csrf
                <label for="email">Email anggota</label>
                <div class="at-subtask-add" style="margin-top:0">
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        placeholder="Masukkan email teman" required>
                    <button type="submit" class="at-btn-solid">Kirim</button>
                </div>
                @error('email')
                    <p class="rating-error">{{ $message }}</p>
                @enderror
            </form>

            <!-- Menunggu respons -->
            <div class="at-subtask">
                <div class="at-subtask-head">
                    <h3>Menunggu respons</h3>
                    <span class="at-count">{{ $pendingInvitations->count() }}</span>
                </div>

                <ul class="at-subtask-list">
                    @forelse ($pendingInvitations as $invitation)
                        <li class="at-subtask-item">
                            <span>{{ $invitation->user->email }} <small>Diundang
                                    {{ $invitation->created_at->diffForHumans() }}</small></span>
                        </li>
                    @empty
                        <li class="at-subtask-item">
                            <span>Belum ada undangan yang menunggu respons.</span>
                        </li>
                    @endforelse
                </ul>
            </div>

            <!-- Anggota saat ini -->
            <div class="at-subtask">
                <div class="at-subtask-head">
                    <h3>Anggota saat ini</h3>
                    <a href="{{ route('user.teamtasks.managemember', $team->id) }}" class="at-count">Kelola anggota</a>
                </div>

                <ul class="at-subtask-list">
                    @forelse ($team->members as $member)
                        <li class="at-subtask-item">
                            <span>{{ $team->creator->name }} <small>{{ $team->creator->email }}</small></span>
                            <span class="tk-prio tk-prio-high">Pemilik</span>
                        </li>

                        <li class="at-subtask-item">
                            <span>{{ $member->user->name }} <small>{{ $member->user->email }}</small></span>
                            <span class="tk-prio tk-prio-high">Anggota</span>
                        </li>
                    @empty
                        <li class="at-subtask-item">
                            <span>Belum ada anggota lain.</span>
                        </li>
                    @endforelse
                </ul>
            </div>

            <div class="at-actions">
                <a href="{{ route('user.teamtasks.thetask', $team->id) }}" class="at-btn-outline">Selesai</a>
            </div>
        </section>

    </main>
@endsection

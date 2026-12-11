@extends('layouts.app')

@section('title', 'Team Task Index')

@section('header-title', 'Team Task')

@section('content')
    <main class="dash-content">

        <!-- Judul halaman + tombol buat kelompok -->
        <div class="gp-head mb-5">
            <div>
                <h2 class="gp-title">Kelompokmu</h2>
                <p class="gp-sub">Kerjakan tujuan besar bersama teman.</p>
            </div>
            <a href="{{ route('user.teamtasks.createteam') }}" class="gp-create">
                <svg class="ic">
                    <use href="#i-plus" />
                </svg>
                Buat Kelompok
            </a>
        </div>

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

        <!-- Daftar kelompok (kartu bisa diklik -> detail kelompok) -->
        <section class="gp-grid">
            @forelse ($teams as $team)
                <a href="{{ route('user.teamtasks.thetask', $team->id) }}" class="gp-card">
                    <div class="gp-card-top">
                        <span class="gp-icon"><svg class="ic">
                                <use href="#i-users" />
                            </svg></span>
                        <svg class="ic gp-arrow">
                            <use href="#i-chevron" />
                        </svg>
                    </div>
                    <h3>{{ $team->judul }}</h3>
                    <p>{{ $team->deskripsi }}</p>
                    <div class="gp-card-foot">
                        <span>{{ $team->members_count }}</span>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-10 text-center">
                    <h3 class="text-base font-semibold text-slate-700">
                        Belum Ada Kelompok
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Kelompok yang kamu ikuti akan muncul di sini. Yuk, buat kelompok baru dan mulai kolaborasi bersama
                        temanmu!
                    </p>
                </div>
            @endforelse
        </section>

        {{-- Pagination Kelompok --}}
        @if ($teams->hasPages())
            <div class="mt-6">
                {{ $teams->links() }}
            </div>
        @endif

        <!-- Undangan masuk -->
        <section class="gp-invites">
            <h3 class="gp-invites-title">Undangan masuk</h3>

            @forelse ($invitations as $invitation)
                <div class="gp-invite">
                    <div class="gp-invite-info">
                        <span class="gp-invite-avatar" aria-hidden="true">
                            {{ strtoupper(substr($invitation->team->judul, 0, 1)) }}
                        </span>
                        <div>
                            <strong>{{ $invitation->team->judul }}</strong>
                            <small>Diundang oleh {{ $invitation->inviter->name }}</small>
                        </div>
                    </div>

                    <div class="gp-invite-actions">
                        <form method="POST" action="{{ route('user.teamtasks.invitations.reject', $invitation->id) }}">
                            @csrf
                            <button type="submit" class="gp-btn gp-btn-outline">Tolak</button>
                        </form>
                        <form method="POST" action="{{ route('user.teamtasks.invitations.accept', $invitation->id) }}">
                            <button type="submit" class="gp-btn gp-btn-solid">Terima</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-10 text-center">
                    <h3 class="text-base font-semibold text-slate-700">
                        Belum Ada Undangan Masuk
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Undangan yang kamu terima akan muncul di sini.
                    </p>
                </div>
            @endforelse

        </section>
        {{-- Pagination Undangan --}}
        @if ($invitations->hasPages())
            <div class="mt-6">
                {{ $invitations->links() }}
            </div>
        @endif
    </main>

@endsection

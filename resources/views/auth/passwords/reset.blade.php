<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password - KejarDedlen</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS v4 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style type="text/tailwindcss">
        @theme {
            --font-sans: 'Poppins', ui-sans-serif, system-ui, sans-serif;
            --color-page: #5f73a0;
            --color-brand: #3d4d85;
            --color-brand-dark: #2b376a;
            --color-ink: #1c2245;
            --color-muted: #4a5a8a;
            --color-line: #c9cde6;
        }
    </style>
</head>

@php
    $inputClass =
        'h-12 w-full rounded-xl border bg-white px-4 text-[15px] text-ink transition focus:border-brand focus:outline-none focus:ring-4 focus:ring-brand/20';
@endphp

<body class="flex min-h-screen flex-col items-center gap-6 bg-page px-5 pb-12 pt-8 font-sans text-ink">

    <!-- LOGO -->
    <a href="{{ url('/') }}" class="inline-flex items-center gap-3 text-white">
        <span class="relative grid size-10 place-items-center rounded-[10px] bg-white">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#3b4f86" stroke-width="2.2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="5 13 10 18 19 7" />
            </svg>
            <i class="absolute right-1 top-1 size-[7px] rounded-full bg-brand"></i>
        </span>

        <span class="text-xl font-bold tracking-tight">KejarDedlen</span>
    </a>

    <main
        class="grid w-full max-w-[1100px] grid-cols-1 overflow-hidden rounded-[28px] border-[1.5px] border-brand bg-white shadow-[6px_6px_0_var(--color-brand)] md:min-h-[680px] md:grid-cols-[17fr_23fr] md:rounded-[32px] md:shadow-[8px_8px_0_var(--color-brand)]">

        <!-- PANEL KIRI -->
        <section class="flex flex-col justify-between gap-12 bg-brand px-8 py-10 text-white md:px-[50px] md:py-[72px]">

            <div>
                <p class="mb-4 text-[11px] font-semibold uppercase tracking-[0.15em] opacity-90">
                    Kejar deadline-mu
                </p>

                <h2 class="mb-4 text-[30px] font-normal leading-[1.2]">
                    Saatnya mulai dengan password baru.
                </h2>

                <p class="max-w-[320px] text-sm leading-relaxed">
                    Buat password baru untuk menjaga keamanan akun dan kembali mengatur semua tugasmu.
                </p>
            </div>

            <div class="flex items-center" aria-hidden="true">
                <span class="size-6 shrink-0 rounded-full border-[5px] border-white"></span>
                <span class="w-12 border-t border-dashed border-white"></span>
                <span class="size-6 shrink-0 rounded-full border-[5px] border-white"></span>
                <span class="w-12 border-t border-dashed border-white"></span>
                <span class="size-6 shrink-0 rounded-full border-[5px] border-white"></span>
            </div>

        </section>

        <!-- PANEL KANAN -->
        <section class="flex flex-col px-6 py-10 md:px-16 md:pb-12 md:pt-[50px]">

            <a href="{{ route('login') }}" class="mb-12 block text-sm text-muted hover:text-brand">
                &larr; Kembali ke login
            </a>

            <h1 class="mb-2 text-[30px] font-normal leading-tight">
                Reset Password
            </h1>

            <p class="mb-8 text-sm text-muted">
                Masukkan password baru untuk akunmu.
            </p>

            <!-- ERROR MESSAGE -->
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- FORM RESET PASSWORD -->
            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">


                <!-- EMAIL -->
                <div class="mb-4">
                    <label for="email" class="mb-2 block text-xs font-bold">
                        Email
                    </label>

                    <input type="email" id="email" name="email"
                        value="{{ old('email', $email ?? request()->email) }}" autocomplete="email" required autofocus
                        class="{{ $inputClass }} @error('email') border-red-700 @else border-line @enderror">

                    @error('email')
                        <span class="mt-1.5 block text-[13px] text-red-700">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <!-- PASSWORD BARU -->
                <div class="mb-4">
                    <label for="password" class="mb-2 block text-xs font-bold">
                        Password Baru
                    </label>

                    <input type="password" id="password" name="password" autocomplete="new-password"
                        placeholder="Masukkan password baru" required
                        class="{{ $inputClass }} @error('password') border-red-700 @else border-line @enderror">

                    @error('password')
                        <span class="mt-1.5 block text-[13px] text-red-700">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <!-- KONFIRMASI PASSWORD -->
                <div class="mb-6">
                    <label for="password_confirmation" class="mb-2 block text-xs font-bold">
                        Konfirmasi Password
                    </label>

                    <input type="password" id="password_confirmation" name="password_confirmation"
                        autocomplete="new-password" placeholder="Masukkan ulang password" required
                        class="{{ $inputClass }} border-line">
                </div>

                <!-- BUTTON RESET -->
                <button type="submit"
                    class="mt-1 h-12 w-full cursor-pointer rounded-full bg-brand text-[15px] font-bold text-white shadow-[0_4px_0_var(--color-brand-dark)] transition hover:bg-[#46579a] focus-visible:ring-4 focus-visible:ring-brand/40 focus-visible:ring-offset-2 focus-visible:outline-none active:translate-y-[3px] active:shadow-[0_1px_0_var(--color-brand-dark)]">
                    Reset Password
                </button>

            </form>

            <a href="{{ route('login') }}" class="mt-5 block text-center text-sm font-bold text-brand hover:underline">
                Kembali ke Login
            </a>

        </section>

    </main>

</body>

</html>

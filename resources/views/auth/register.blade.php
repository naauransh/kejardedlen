<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - KejarDedlen</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    {{-- Tailwind v4 lewat CDN: tanpa npm / Vite. Cocok untuk tugas & percobaan. --}}
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-sans: 'Poppins', ui-sans-serif, system-ui, sans-serif;
            --color-page: #62729c;
            --color-brand: #3d4d85;
            --color-brand-dark: #2b376a;
            --color-ink: #1c2245;
            --color-muted: #4a5a8a;
            --color-line: #c9cde6;
        }
    </style>
</head>

@php
    // Kelas input dipakai berulang; border-nya ditentukan terpisah (normal / error).
    $inputClass =
        'h-[52px] w-full rounded-2xl border-2 bg-white px-[18px] text-[15px] text-ink transition focus:border-brand focus:outline-none focus:ring-4 focus:ring-brand/20';
@endphp

<body class="flex min-h-screen flex-col items-center gap-7 bg-page px-5 pb-12 pt-8 font-sans text-ink">

    <!-- Logo -->
    <a href="{{ url('/') }}" class="inline-flex items-center gap-3 text-white">
        <span class="relative grid size-11 place-items-center rounded-xl bg-white">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#3d4d85" stroke-width="2.2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="5 13 10 18 19 7" />
            </svg>
            <i class="absolute right-[5px] top-[5px] size-[9px] rounded-full bg-brand"></i>
        </span>
        <span class="text-[22px] font-bold tracking-tight">KejarDedlen</span>
    </a>

    <main
        class="grid w-full max-w-[1040px] grid-cols-1 overflow-hidden rounded-3xl border-2 border-brand bg-white shadow-[6px_6px_0_var(--color-brand)] md:grid-cols-[5fr_6fr] md:rounded-[32px] md:shadow-[10px_10px_0_var(--color-brand)]">

        <!-- Panel kiri -->
        <section
            class="flex flex-col justify-between gap-12 bg-brand px-7 py-8 text-white md:min-h-[560px] md:px-11 md:py-14">
            <div>
                <p class="mb-4 text-xs font-semibold uppercase tracking-[0.2em] opacity-85">Kejar deadline-mu</p>
                <h2 class="mb-5 text-[clamp(28px,3vw,38px)] font-medium leading-tight">Mulai lebih awal. Selesai duluan.
                </h2>
                <p class="max-w-[300px] text-[15px] leading-relaxed opacity-90">Satu tempat untuk tugas pribadi dan
                    kerja kelompokmu.</p>
            </div>

            <div class="flex items-center" aria-hidden="true">
                <span class="size-6 shrink-0 rounded-full border-[5px] border-white"></span>
                <span class="w-11 border-t-2 border-dashed border-white/80"></span>
                <span class="size-6 shrink-0 rounded-full border-[5px] border-white"></span>
                <span class="w-11 border-t-2 border-dashed border-white/80"></span>
                <span class="size-6 shrink-0 rounded-full border-[5px] border-white"></span>
            </div>
        </section>

        <!-- Panel kanan: satu form saja -->
        <form method="POST" action="{{ route('register') }}"
            class="flex flex-col justify-center px-6 py-8 md:px-14 md:pb-12 md:pt-10">
            @csrf
            <div class="mx-auto w-full max-w-[440px]">

                <a href="{{ url('/') }}" class="mb-9 block text-sm text-muted hover:text-brand">&larr; Kembali ke
                    beranda</a>

                <h1 class="mb-1.5 text-[40px] font-medium leading-none">Daftar</h1>
                <p class="mb-7 text-[15px] text-muted">Buat akun dan mulai mengejar.</p>

                <div class="mb-[18px]">
                    <label for="name" class="mb-2 block text-sm font-semibold">Nama</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name"
                        required class="{{ $inputClass }} @error('name') border-red-700 @else border-line @enderror">
                    @error('name')
                        <span class="mt-1.5 block text-[13px] text-red-700" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-[18px]">
                    <label for="email" class="mb-2 block text-sm font-semibold">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email"
                        required class="{{ $inputClass }} @error('email') border-red-700 @else border-line @enderror">
                    @error('email')
                        <span class="mt-1.5 block text-[13px] text-red-700" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-[18px]">
                    <label for="password" class="mb-2 block text-sm font-semibold">Password</label>
                    <input type="password" id="password" name="password" autocomplete="new-password" required
                        class="{{ $inputClass }} @error('password') border-red-700 @else border-line @enderror">
                    @error('password')
                        <span class="mt-1.5 block text-[13px] text-red-700" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-[18px]">
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold">Konfirmasi
                        password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        autocomplete="new-password" required class="{{ $inputClass }} border-line">
                </div>

                <button type="submit"
                    class="mt-1.5 h-[54px] w-full cursor-pointer rounded-full bg-brand text-base font-semibold text-white shadow-[0_4px_0_var(--color-brand-dark)] transition hover:bg-[#46579a] focus-visible:ring-4 focus-visible:ring-brand/40 focus-visible:ring-offset-2 focus-visible:outline-none active:translate-y-[3px] active:shadow-[0_1px_0_var(--color-brand-dark)]">
                    Daftar
                </button>

                <p class="mt-6 text-center text-sm text-muted">
                    Sudah punya akun? <a href="{{ route('login') }}"
                        class="font-bold text-brand hover:underline">Masuk</a>
                </p>
            </div>
        </form>

    </main>

</body>

</html>

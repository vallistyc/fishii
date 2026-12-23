<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Masuk · Fishii</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F4F8F9] text-slate-800">
    <div class="flex min-h-screen">

        {{-- Panel brand: tampil hanya di layar lg ke atas --}}
        <aside class="relative hidden w-1/2 overflow-hidden bg-[linear-gradient(160deg,#0B2F3A_0%,#0E5A66_55%,#0E7C86_100%)] p-12 text-white lg:flex lg:flex-col lg:justify-between">

            {{-- Gelembung dekoratif --}}
            <span aria-hidden="true" class="pointer-events-none absolute -left-20 -top-20 size-72 rounded-full bg-white/5"></span>
            <span aria-hidden="true" class="pointer-events-none absolute right-12 top-28 size-24 rounded-full bg-white/10"></span>
            <span aria-hidden="true" class="pointer-events-none absolute right-28 top-48 size-8 rounded-full bg-white/15"></span>
            <span aria-hidden="true" class="pointer-events-none absolute -bottom-28 -right-16 size-96 rounded-full bg-[#0E7C86]/40 blur-2xl"></span>

            <div class="relative flex items-center gap-3">
                <span class="grid size-11 place-items-center rounded-2xl bg-white/10 ring-1 ring-white/20">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-6">
                        <path d="M6.5 12c.94-3.46 4.94-6 8.5-6 3.56 0 6.06 2.54 7 6-.94 3.47-3.44 6-7 6s-7.56-2.53-8.5-6Z"></path>
                        <path d="M7 10.67C7 8 5.58 5.97 2.73 5.5c-1 1.5-1 5 .23 6.5-1.24 1.5-1.24 5-.23 6.5C5.58 18.03 7 16 7 13.33"></path>
                        <circle cx="16.2" cy="10.8" r=".9" fill="currentColor" stroke="none"></circle>
                    </svg>
                </span>
                <span class="text-2xl font-extrabold tracking-tight">Fishii</span>
            </div>

            <div class="relative max-w-md">
                <h1 class="text-4xl font-extrabold leading-tight tracking-tight">
                    Kelola stok ikan<br>dalam satu tempat.
                </h1>
                <p class="mt-4 text-sm leading-relaxed text-white/70">
                    Fish Stocks Management App — pengadaan, penjualan, dan pemantauan stok dalam satu sistem.
                </p>

                <ul class="mt-8 space-y-3 text-sm text-white/80">
                    <li class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 shrink-0 text-[#7FD1C9]">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <path d="m9 11 3 3L22 4"></path>
                        </svg>
                        Data barang &amp; satuan terpusat
                    </li>
                    <li class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 shrink-0 text-[#7FD1C9]">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <path d="m9 11 3 3L22 4"></path>
                        </svg>
                        Pengadaan dan penjualan tercatat
                    </li>
                    <li class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 shrink-0 text-[#7FD1C9]">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <path d="m9 11 3 3L22 4"></path>
                        </svg>
                        Margin penjualan terkendali
                    </li>
                </ul>
            </div>

            <p class="relative text-xs text-white/40">© {{ date('Y') }} Fishii</p>
        </aside>

        {{-- Panel form --}}
        <main class="flex w-full items-center justify-center px-6 py-12 lg:w-1/2">
            <div class="w-full max-w-sm">

                {{-- Logo versi mobile --}}
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="grid size-10 place-items-center rounded-xl bg-[#0B2F3A] text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5">
                            <path d="M6.5 12c.94-3.46 4.94-6 8.5-6 3.56 0 6.06 2.54 7 6-.94 3.47-3.44 6-7 6s-7.56-2.53-8.5-6Z"></path>
                            <path d="M7 10.67C7 8 5.58 5.97 2.73 5.5c-1 1.5-1 5 .23 6.5-1.24 1.5-1.24 5-.23 6.5C5.58 18.03 7 16 7 13.33"></path>
                            <circle cx="16.2" cy="10.8" r=".9" fill="currentColor" stroke="none"></circle>
                        </svg>
                    </span>
                    <span class="text-xl font-extrabold tracking-tight text-[#0B2F3A]">Fishii</span>
                </div>

                <h2 class="text-2xl font-bold tracking-tight text-[#0B2F3A]">Masuk ke Fishii</h2>
                <p class="mt-1 text-sm text-[#475569]">Gunakan akun yang diberikan Administrator.</p>

                <form action="{{ route('login.store') }}" method="POST" class="mt-8 flex flex-col gap-5">
                    @csrf

                    {{-- Username --}}
                    <div class="flex flex-col gap-2">
                        <label for="username" class="text-sm font-medium text-[#0B2F3A]">
                            Username
                        </label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            autocomplete="username"
                            placeholder="username"
                            class="w-full rounded-xl border border-[#DCE5EA] bg-white px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#0E7C86] focus:outline-none focus:ring-2 focus:ring-[#0E7C86]/25"
                            value="{{ old('username') }}">
                        @error('username')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="flex flex-col gap-2">
                        <label for="password" class="text-sm font-medium text-[#0B2F3A]">
                            Password
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full rounded-xl border border-[#DCE5EA] bg-white px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#0E7C86] focus:outline-none focus:ring-2 focus:ring-[#0E7C86]/25">
                        @error('password')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="mt-2 w-full cursor-pointer rounded-xl bg-[#0B2F3A] px-4 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-[#0E7C86] focus:outline-none focus:ring-2 focus:ring-[#0E7C86]/40">
                        Masuk
                    </button>
                </form>

                <p class="mt-10 text-center text-xs text-slate-400">
                    © {{ date('Y') }} Fishii · Fish Stocks Management App
                </p>
            </div>
        </main>
    </div>
</body>
</html>

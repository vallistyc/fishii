<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Margin · Fishii</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base-200 text-base-content">

    <header class="border-b border-base-300 bg-base-100">
        <div class="mx-auto flex h-14 w-full max-w-2xl items-center justify-center gap-3 px-4">
            <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-primary text-primary-content">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true">
                    <path d="M6.5 12c.94-3.46 4.94-6 8.5-6 3.56 0 6.06 2.54 7 6-.94 3.47-3.44 6-7 6s-7.56-2.53-8.5-6Z"></path>
                    <path d="M7 10.67C7 8 5.58 5.97 2.73 5.5c-1 1.5-1 5 .23 6.5-1.24 1.5-1.24 5-.23 6.5C5.58 18.03 7 16 7 13.33"></path>
                    <circle cx="16.2" cy="10.8" r=".9" fill="currentColor" stroke="none"></circle>
                </svg>
            </span>
            <span class="text-lg font-extrabold tracking-tight">Fishii</span>
        </div>
    </header>

    <main class="mx-auto w-full max-w-2xl px-4 py-8">

        <a href="{{ route('margin') }}"
           class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-base-content/60 transition hover:text-primary">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true">
                <path d="M19 12H5"></path>
                <path d="m12 19-7-7 7-7"></path>
            </svg>
            Kembali ke daftar margin
        </a>

        <div class="rounded-box border border-base-300 bg-base-100 p-6 shadow-sm sm:p-8">
            <div class="border-b border-base-300 pb-5">
                <h1 class="text-2xl font-bold text-base-content">
                    Tambah Margin Penjualan
                </h1>
                <p class="mt-1 text-sm text-base-content/60">
                    Margin dipakai sebagai persentase keuntungan saat menghitung harga jual pada transaksi penjualan.
                </p>
            </div>

            <form action="{{ route('margin.create') }}" method="POST" class="mt-6 flex flex-col gap-5">
                @csrf

                <div class="flex flex-col gap-1.5">
                    <label for="persen" class="text-sm font-semibold text-base-content">
                        Persentase Margin
                    </label>
                    <div class="relative">
                        <input type="number"
                               id="persen"
                               name="persen"
                               value="{{ old('persen') }}"
                               placeholder="Contoh: 7.5"
                               required
                               min="0"
                               max="100"
                               step="0.01"
                               inputmode="decimal"
                               autocomplete="off"
                               class="input w-full pr-10 @error('persen') input-error @enderror">
                        <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-sm text-base-content/50">
                            %
                        </span>
                    </div>
                    <p class="text-xs text-base-content/50">
                        Nilai 0 sampai 100, boleh desimal. Contoh: 7.5
                    </p>
                    @error('persen')
                        <p class="text-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-2 flex flex-row items-center justify-end gap-2 border-t border-base-300 pt-5">
                    <a href="{{ route('margin') }}" class="btn btn-ghost">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Simpan Margin
                    </button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>

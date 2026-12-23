<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Satuan · Fishii</title>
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

        <a href="{{ route('satuan') }}"
           class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-base-content/60 transition hover:text-primary">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true">
                <path d="M19 12H5"></path>
                <path d="m12 19-7-7 7-7"></path>
            </svg>
            Kembali ke daftar satuan
        </a>

        <div class="rounded-box border border-base-300 bg-base-100 p-6 shadow-sm sm:p-8">
            <div class="border-b border-base-300 pb-5">
                <h1 class="text-2xl font-bold text-base-content">
                    Tambah Satuan
                </h1>
                <p class="mt-1 text-sm text-base-content/60">
                    Satuan dipakai sebagai acuan jumlah pada master barang, misalnya Kilogram atau Pcs.
                </p>
            </div>

            <form action="{{ route('satuan.create') }}" method="POST" class="mt-6 flex flex-col gap-5">
                @csrf

                <div class="flex flex-col gap-1.5">
                    <label for="nama_satuan" class="text-sm font-semibold text-base-content">
                        Nama Satuan
                    </label>
                    <input type="text"
                           id="nama_satuan"
                           name="nama_satuan"
                           value="{{ old('nama_satuan') }}"
                           placeholder="Contoh: Kilogram"
                           required
                           maxlength="45"
                           autocomplete="off"
                           class="input w-full @error('nama_satuan') input-error @enderror">
                    @error('nama_satuan')
                        <p class="text-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <span class="text-sm font-semibold text-base-content">
                        Status Satuan
                    </span>
                    <label for="status"
                           class="flex cursor-pointer items-center gap-3 rounded-field border border-base-300 bg-base-200 px-3 py-2.5">
                        <input type="hidden" name="status" value="0">
                        <input type="checkbox"
                               id="status"
                               name="status"
                               value="1"
                               class="checkbox checkbox-primary @error('status') checkbox-error @enderror"
                               @checked((bool) old('status', true))>
                        <span id="status-label" class="text-sm text-base-content/80">
                            Aktif
                        </span>
                    </label>
                    @error('status')
                        <p class="text-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-2 flex flex-row items-center justify-end gap-2 border-t border-base-300 pt-5">
                    <a href="{{ route('satuan') }}" class="btn btn-ghost">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Simpan Satuan
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        const statusBox = document.getElementById('status');
        const statusLabel = document.getElementById('status-label');

        const syncStatusLabel = () => {
            statusLabel.textContent = statusBox.checked ? 'Aktif' : 'Non Aktif';
        };

        statusBox.addEventListener('change', syncStatusLabel);
        syncStatusLabel();
    </script>

</body>
</html>

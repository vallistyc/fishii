<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Barang · Fishii</title>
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

        <a href="{{ route('barang') }}"
           class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-base-content/60 transition hover:text-primary">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true">
                <path d="M19 12H5"></path>
                <path d="m12 19-7-7 7-7"></path>
            </svg>
            Kembali ke daftar barang
        </a>

        <div class="rounded-box border border-base-300 bg-base-100 p-6 shadow-sm sm:p-8">
            <div class="border-b border-base-300 pb-5">
                <h1 class="text-2xl font-bold text-base-content">
                    Tambah Barang
                </h1>
                <p class="mt-1 text-sm text-base-content/60">
                    Tambahkan data barang baru ke dalam sistem.
                </p>
            </div>

            <form action="{{ route('barang.create') }}" method="POST" class="mt-6 flex flex-col gap-5">
                @csrf

                <div class="flex flex-col gap-1.5">
                    <label for="nama" class="text-sm font-semibold text-base-content">
                        Nama Barang
                    </label>
                    <div class="relative">
                        <input type="text"
                            id="nama"
                            name="nama"
                            value="{{ old('nama') }}"
                            placeholder="Contoh: Beras 1 Kg"
                            required
                            maxlength="45"
                            class="input w-full pb-5 pr-10 @error('nama') input-error @enderror">
                    </div>
                    <p class="text-xs text-base-content/50">
                        Maksimal 45 karakter termasuk spasi
                    </p>
                    @error('nama')
                        <p class="text-sm text-error">{{ $message }}</p>
                    @enderror

                    <label for="nama" class="text-sm font-semibold text-base-content">
                        Harga
                    </label>
                    <div class="relative">
                        <input type="number"
                            id="nama"
                            name="harga"
                            value="{{ old('harga') }}"
                            placeholder="Contoh: 5000"
                            required
                            min="0"
                            class="input w-full pb-5 pr-10 @error('harga') input-error @enderror">
                    </div>
                    <p class="text-xs text-base-content/50">
                        Masukkan harga dalam bentuk angka, tanpa simbol mata uang.
                    </p>
                    @error('harga')
                        <p class="text-sm text-error">{{ $message }}</p>
                    @enderror

                    <label for="nama" class="text-sm font-semibold text-base-content">
                        Jenis
                    </label>
                    <div class="relative">
                        <select name="jenis" id="nama">
                            <option value="Makanan" @selected(old('jenis') === 'Makanan')>Makanan</option>
                            <option value="NonMakanan" @selected(old('jenis') === 'NonMakanan')>Non Makanan</option>
                        </select>
                    </div>
                    <p class="text-xs text-base-content/50">
                        Jenis barang, apakah termasuk makanan atau non makanan.
                    </p>
                    @error('jenis')
                        <p class="text-sm text-error">{{ $message }}</p>
                    @enderror

                    <label for="nama" class="text-sm font-semibold text-base-content">
                        Satuan
                    </label>
                    <div class="relative">
                        <select name="satuan" id="nama">
                            @foreach ($satuan as $s)
                                <option value="{{ $s->idsatuan }}" @selected(old('satuan') == $s->idsatuan)>{{ $s->nama_satuan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <p class="text-xs text-base-content/50">
                        Masukkan satuan barang, misalnya kilogram, liter, atau unit.
                    </p>
                    @error('satuan')
                        <p class="text-sm text-error">{{ $message }}</p>
                    @enderror

                    <label for="nama" class="text-sm font-semibold text-base-content">
                        Status
                    </label>
                    <div class="relative">
                        <input
                        type="checkbox"
                        name="status"
                        value="1"
                        @checked(old('status', true))
                        class="border-2 border-gray-200 rounded"
                        >
                    </div>
                    <p class="text-xs text-base-content/50">
                        Status barang, apakah aktif atau tidak.
                    </p>
                    @error('status')
                        <p class="text-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-2 flex flex-row items-center justify-end gap-2 border-t border-base-300 pt-5">
                    <a href="{{ route('barang') }}" class="btn btn-ghost">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Simpan Barang
                    </button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>

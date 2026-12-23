@extends('layouts.app')

@section('content')
<div class="flex flex-col justify-center">
    <div class="flex flex-row flex-wrap items-center justify-between gap-2">
        <div class="flex flex-col flex-1">
            <h1 class="text-2xl font-bold text-[#0F172A]">
                Margin
            </h1>
            <h2 class="text-[#475569] text-sm pb-5">
                Kelola master margin
            </h2>
        </div>
        <a href={{ route('barang.viewCreate') }} class="shrink-0 whitespace-nowrap gap-1 flex rounded flex-row justify-center items-center py-2 px-3 hover:bg-[#093e43]  bg-[#0E7C86] text-white font-bold">
            <div><i data-lucide="Plus"></i></div>Tambah Barang
        </a>
    </div>

    @if (session('success'))
        <div role="alert" class="alert alert-success mb-4">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div role="alert" class="alert alert-error mb-4">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="overflow-x-auto">
    <table class="table min-w-max table-pin-row pt-1 border border-[#DCE5EA] rounded-none">
        <thead class="bg-[#F8FAFC]">
            <tr>
                <th>
                    Id Barang
                </th>
                <th>
                    Nama Barang
                </th>
                <th>
                    Satuan
                </th>
                <th>
                    Harga
                </th>
                <th>
                    Jenis
                </th>
                <th>
                    Status
                </th>
                <th class="w-px text-right">
                    Aksi
                </th>
            </tr>
        </thead>
        <tbody class="bg-white h-full text-[#0F172A] font-normal">
            @forelse ($barang as $b)
                @php
                    $rowId = $b->{'Id'};
                @endphp
                <tr class="h-full">
                    <td>
                        {{ $rowId }}
                    </td>
                    <td class="font-semibold">
                        {{ $b->{'Nama Barang'} }}
                    </td>
                    <td>
                        {{ $b->{'Satuan'} }}
                    </td>
                    <td>
                        {{ $b->{'Harga'} }}
                    </td>
                    <td>
                        {{ $b->{'Jenis'} }}
                    </td>
                    <td>
                        {{ $b->{'Status'} ? 'Aktif' : 'Non Aktif' }}
                    </td>
                    <td class="text-right">
                        <div class="flex justify-end gap-1">
                            <button type="button" class="btn btn-xs btn-ghost"
                                onclick="document.getElementById('edit-barang-{{ $rowId }}').showModal()">
                                Edit
                            </button>
                            <button type="button" class="btn btn-xs btn-ghost text-error"
                                data-id="{{ $rowId }}" data-name="{{ $b->{'Nama Barang'} }}"
                                onclick="openDelete(this)">
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-[#475569]">
                        Belum ada Barang yang didaftarkan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    @foreach ($barang as $b)
        @php
            $rowId = $b->{'Id'};
            $isOpen = (string) old('_row') === (string) $rowId;
            $currentNama = $isOpen ? old('nama', $b->{'Nama Barang'}) : $b->{'Nama Barang'};
            $currentHarga = $isOpen ? old('harga', $b->{'Harga'}) : $b->{'Harga'};
            $currentJenis = $isOpen ? old('jenis', $b->{'Jenis'}) : $b->{'Jenis'};
            $currentStatus = $isOpen ? (bool) old('status', (int) $b->{'Status'}) : (bool) $b->{'Status'};
        @endphp

        <dialog id="edit-barang-{{ $rowId }}" class="modal">
            <div class="modal-box rounded-box max-w-lg">
                <h3 class="text-lg font-bold text-[#0F172A]">
                    Edit Barang
                </h3>
                <p class="text-sm text-[#475569]">
                    Perbarui data barang lalu simpan.
                </p>

                <form method="POST" action="{{ route('barang.update', $rowId) }}" class="mt-4 flex flex-col gap-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_row" value="{{ $rowId }}">

                    <div class="flex flex-col gap-1">
                        <label for="nama-{{ $rowId }}" class="text-sm font-semibold text-[#0F172A]">Nama Barang</label>
                        <input type="text" name="nama" id="nama-{{ $rowId }}" value="{{ $currentNama }}"
                            maxlength="45" required
                            class="input w-full @error('nama') input-error @enderror">
                        @if ($isOpen)
                            @error('nama')
                                <span class="text-sm text-error">{{ $message }}</span>
                            @enderror
                        @endif
                    </div>

                    <div class="flex flex-col gap-1">
                        <label for="harga-{{ $rowId }}" class="text-sm font-semibold text-[#0F172A]">Harga</label>
                        <input type="number" name="harga" id="harga-{{ $rowId }}" value="{{ $currentHarga }}"
                            min="0" step="1" required
                            class="input w-full @error('harga') input-error @enderror">
                        @if ($isOpen)
                            @error('harga')
                                <span class="text-sm text-error">{{ $message }}</span>
                            @enderror
                        @endif
                    </div>

                    <div class="flex flex-col gap-1">
                        <label for="jenis-{{ $rowId }}" class="text-sm font-semibold text-[#0F172A]">Jenis</label>
                        <select name="jenis" id="jenis-{{ $rowId }}"
                            class="select w-full @error('jenis') select-error @enderror">
                            <option value="Makanan" @selected($currentJenis === 'Makanan')>Makanan</option>
                            <option value="NonMakanan" @selected($currentJenis === 'NonMakanan')>Non Makanan</option>
                        </select>
                        @if ($isOpen)
                            @error('jenis')
                                <span class="text-sm text-error">{{ $message }}</span>
                            @enderror
                        @endif
                    </div>

                    <div class="flex flex-col gap-1">
                        <label for="satuan-{{ $rowId }}" class="text-sm font-semibold text-[#0F172A]">Satuan</label>
                        <select name="satuan" id="satuan-{{ $rowId }}"
                            class="select w-full @error('satuan') select-error @enderror">
                            @foreach ($satuan as $s)
                                <option value="{{ $s->idsatuan }}"
                                    @selected($isOpen ? (string) old('satuan') === (string) $s->idsatuan : $s->nama_satuan === $b->{'Satuan'})>
                                    {{ $s->nama_satuan }}
                                </option>
                            @endforeach
                        </select>
                        @if ($isOpen)
                            @error('satuan')
                                <span class="text-sm text-error">{{ $message }}</span>
                            @enderror
                        @endif
                    </div>

                    <label class="flex cursor-pointer items-center gap-3">
                        <input type="hidden" name="status" value="0">
                        <input type="checkbox" name="status" value="1" id="status-barang-{{ $rowId }}"
                            class="checkbox checkbox-primary status-toggle" @checked($currentStatus)>
                        <span id="label-status-barang-{{ $rowId }}" class="text-sm font-semibold text-[#0F172A]">
                            {{ $currentStatus ? 'Aktif' : 'Non Aktif' }}
                        </span>
                    </label>

                    <div class="modal-action">
                        <button type="button" class="btn btn-ghost" onclick="this.closest('dialog').close()">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
            <form method="dialog" class="modal-backdrop">
                <button>close</button>
            </form>
        </dialog>
    @endforeach

    <dialog id="delete-dialog" class="modal" data-base="{{ url('/master-data/barang') }}">
        <div class="modal-box rounded-box">
            <h3 class="text-lg font-bold text-[#0F172A]">
                Hapus Barang?
            </h3>
            <p class="py-2 text-sm text-[#475569]">
                Data <span id="delete-name" class="font-semibold text-[#0F172A]"></span> akan dihapus permanen.
            </p>
            <form id="delete-form" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="modal-action">
                    <button type="button" class="btn btn-ghost" onclick="document.getElementById('delete-dialog').close()">Batal</button>
                    <button type="submit" class="btn btn-error">Hapus</button>
                </div>
            </form>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>
</div>

<script>
    document.querySelectorAll('.status-toggle').forEach(function (box) {
        const label = document.getElementById('label-' + box.id);
        const sync = function () {
            label.textContent = box.checked ? 'Aktif' : 'Non Aktif';
        };
        box.addEventListener('change', sync);
        sync();
    });

    const deleteDialog = document.getElementById('delete-dialog');
    const deleteForm = document.getElementById('delete-form');
    const deleteName = document.getElementById('delete-name');

    function openDelete(button) {
        deleteForm.action = deleteDialog.dataset.base + '/delete/' + button.dataset.id;
        deleteName.textContent = button.dataset.name;
        deleteDialog.showModal();
    }

    @if (old('_row'))
        const failedId = @js((string) old('_row'));
        const failedDialog = document.getElementById('edit-barang-' + failedId);
        if (failedDialog) failedDialog.showModal();
    @endif
</script>
@endsection

@extends('layouts.app')

@section('content')
<div class="flex flex-col justify-center">
    <div class="flex flex-row flex-wrap items-center justify-between gap-2">
        <div class="flex flex-col flex-1">
            <h1 class="text-2xl font-bold text-[#0F172A]">
                Vendor
            </h1>
            <h2 class="text-[#475569] text-sm pb-5">
                Kelola master Vendor
            </h2>
        </div>
        <a href={{ route('vendor.viewCreate') }} class="shrink-0 whitespace-nowrap gap-1 flex rounded flex-row justify-center items-center py-2 px-3 hover:bg-[#093e43]  bg-[#0E7C86] text-white font-bold">
            <div><i data-lucide="Plus"></i></div>Tambah Vendor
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
                    Id Vendor
                </th>
                <th>
                    Nama Vendor
                </th>
                <th>
                    Badan Hukum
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
            @forelse ($vendor as $s)
                @php
                    $rowId = $s->{'idvendor'};
                @endphp
                <tr class="h-full">
                    <td>
                        {{ $rowId }}
                    </td>
                    <td class="font-semibold">
                        {{ $s->{'nama_vendor'} }}
                    </td>
                    <td>
                        {{ $s->{'badan_hukum'} ? 'Berbadan Hukum' : 'Tidak Berbadan Hukum' }}
                    </td>
                    <td>
                        {{ $s->{'status'} }}
                    </td>
                    <td class="text-right">
                        <div class="flex justify-end gap-1">
                            <button type="button" class="btn btn-xs btn-ghost"
                                onclick="document.getElementById('edit-vendor-{{ $rowId }}').showModal()">
                                Edit
                            </button>
                            <button type="button" class="btn btn-xs btn-ghost text-error"
                                data-id="{{ $rowId }}" data-name="{{ $s->{'nama_vendor'} }}"
                                onclick="openDelete(this)">
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-[#475569]">
                        Belum ada Vendor yang didaftarkan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    @foreach ($vendor as $s)
        @php
            $rowId = $s->{'idvendor'};
            $isOpen = (string) old('_row') === (string) $rowId;
            $currentNama = $isOpen ? old('nama_vendor', $s->{'nama_vendor'}) : $s->{'nama_vendor'};
            $currentBadanHukum = $isOpen ? (bool) old('badan_hukum', (int) $s->{'badan_hukum'}) : (bool) $s->{'badan_hukum'};
            $currentStatus = $isOpen ? old('status', $s->{'status'}) : $s->{'status'};
        @endphp

        <dialog id="edit-vendor-{{ $rowId }}" class="modal">
            <div class="modal-box rounded-box">
                <h3 class="text-lg font-bold text-[#0F172A]">
                    Edit Vendor
                </h3>
                <p class="text-sm text-[#475569]">
                    Perbarui data vendor lalu simpan.
                </p>

                <form method="POST" action="{{ route('vendor.update', $rowId) }}" class="mt-4 flex flex-col gap-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_row" value="{{ $rowId }}">

                    <div class="flex flex-col gap-1">
                        <label for="nama-vendor-{{ $rowId }}" class="text-sm font-semibold text-[#0F172A]">Nama Vendor</label>
                        <input type="text" name="nama_vendor" id="nama-vendor-{{ $rowId }}" value="{{ $currentNama }}"
                            maxlength="100" required
                            class="input w-full @error('nama_vendor') input-error @enderror">
                        @if ($isOpen)
                            @error('nama_vendor')
                                <span class="text-sm text-error">{{ $message }}</span>
                            @enderror
                        @endif
                    </div>

                    <label class="flex cursor-pointer items-center gap-3">
                        <input type="hidden" name="badan_hukum" value="0">
                        <input type="checkbox" name="badan_hukum" value="1" id="badan-hukum-vendor-{{ $rowId }}"
                            class="checkbox checkbox-primary badan-hukum-toggle" @checked($currentBadanHukum)>
                        <span id="label-badan-hukum-vendor-{{ $rowId }}" class="text-sm font-semibold text-[#0F172A]">
                            {{ $currentBadanHukum ? 'Berbadan Hukum' : 'Tidak Berbadan Hukum' }}
                        </span>
                    </label>

                    <div class="flex flex-col gap-1">
                        <label for="status-vendor-{{ $rowId }}" class="text-sm font-semibold text-[#0F172A]">Status Vendor</label>
                        <select name="status" id="status-vendor-{{ $rowId }}"
                            class="select w-full @error('status') select-error @enderror">
                            <option value="Aktif" @selected($currentStatus === 'Aktif')>Aktif</option>
                            <option value="NonAktif" @selected($currentStatus === 'NonAktif')>Non Aktif</option>
                            <option value="Blacklist" @selected($currentStatus === 'Blacklist')>Blacklist</option>
                        </select>
                        @if ($isOpen)
                            @error('status')
                                <span class="text-sm text-error">{{ $message }}</span>
                            @enderror
                        @endif
                    </div>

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

    <dialog id="delete-dialog" class="modal" data-base="{{ url('/master-data/vendor') }}">
        <div class="modal-box rounded-box">
            <h3 class="text-lg font-bold text-[#0F172A]">
                Hapus Vendor?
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
    document.querySelectorAll('.badan-hukum-toggle').forEach(function (box) {
        const label = document.getElementById('label-' + box.id);
        const sync = function () {
            label.textContent = box.checked ? 'Berbadan Hukum' : 'Tidak Berbadan Hukum';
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
        const failedDialog = document.getElementById('edit-vendor-' + failedId);
        if (failedDialog) failedDialog.showModal();
    @endif
</script>
@endsection

@extends('layouts.app')

@section('content')
<div class="flex flex-col">
    <div class="flex flex-row flex-wrap items-center justify-between gap-2">
        <div class="flex flex-col flex-1">
            <h1 class="text-2xl font-bold text-[#0F172A]">
                Pengadaan
            </h1>
            <h2 class="text-[#475569] text-sm pb-5">
                Catatan pembelian barang dari vendor. Buka satu baris untuk mengisi barangnya.
            </h2>
        </div>
        <a href="{{ route('pengadaan.viewCreate') }}" class="shrink-0 whitespace-nowrap gap-1 flex rounded flex-row justify-center items-center py-2 px-3 hover:bg-[#093e43] bg-[#0E7C86] text-white font-bold">
            Tambah Pengadaan
        </a>
    </div>

    @include('partials.flash')

    <div class="overflow-x-auto">
    <table class="table min-w-max table-pin-row pt-1 border border-[#DCE5EA] rounded-none">
        <thead class="bg-[#F8FAFC]">
            <tr>
                <th>Id</th>
                <th>Waktu</th>
                <th>Vendor</th>
                <th>Petugas</th>
                <th class="text-right">Subtotal</th>
                <th class="text-right">PPN</th>
                <th class="text-right">Total</th>
                <th>Status</th>
                <th class="w-px text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white h-full text-[#0F172A] font-normal">
            @forelse ($pengadaan as $p)
                @php
                    $rowId = $p->{'Id'};
                    $aktif = (bool) $p->{'Status'};
                @endphp
                <tr class="h-full">
                    <td>{{ $rowId }}</td>
                    <td>{{ date('d/m/Y H:i', strtotime($p->{'Waktu'})) }}</td>
                    <td class="font-semibold">{{ $p->{'Vendor'} }}</td>
                    <td>{{ $p->{'Petugas'} }}</td>
                    <td class="text-right">{{ number_format((float) $p->{'Subtotal'}, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format((float) $p->{'PPN'}, 0, ',', '.') }}</td>
                    <td class="text-right font-semibold">{{ number_format((float) $p->{'Total'}, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge badge-outline {{ $aktif ? 'badge-success' : 'badge-neutral' }}">
                            {{ $aktif ? 'Aktif' : 'Batal' }}
                        </span>
                    </td>
                    <td class="text-right">
                        <div class="flex justify-end gap-1">
                            <a href="{{ route('pengadaan.show', $rowId) }}" class="btn btn-xs btn-ghost">
                                Detail
                            </a>
                            <form method="POST" action="{{ route('pengadaan.updateStatus', $rowId) }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="{{ $aktif ? 0 : 1 }}">
                                <button type="submit" class="btn btn-xs btn-ghost {{ $aktif ? 'text-warning' : '' }}">
                                    {{ $aktif ? 'Batalkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            <button type="button" class="btn btn-xs btn-ghost text-error"
                                data-id="{{ $rowId }}" data-name="Pengadaan #{{ $rowId }} ({{ $p->{'Vendor'} }})"
                                onclick="openDelete(this)">
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center text-[#475569]">
                        Belum ada pengadaan. Klik "Tambah Pengadaan" untuk mulai mencatat pembelian.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    <dialog id="delete-dialog" class="modal" data-base="{{ url('/transaksi/pengadaan') }}">
        <div class="modal-box rounded-box">
            <h3 class="text-lg font-bold text-[#0F172A]">
                Hapus Pengadaan?
            </h3>
            <p class="py-2 text-sm text-[#475569]">
                <span id="delete-name" class="font-semibold text-[#0F172A]"></span> akan dihapus permanen.
                Hanya pengadaan yang sudah dibatalkan dan belum pernah diterima yang bisa dihapus.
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
    const deleteDialog = document.getElementById('delete-dialog');
    const deleteForm = document.getElementById('delete-form');
    const deleteName = document.getElementById('delete-name');

    function openDelete(button) {
        deleteForm.action = deleteDialog.dataset.base + '/delete/' + button.dataset.id;
        deleteName.textContent = button.dataset.name;
        deleteDialog.showModal();
    }
</script>
@endsection

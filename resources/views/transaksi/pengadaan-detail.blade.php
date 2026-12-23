@extends('layouts.app')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex flex-row flex-wrap items-start justify-between gap-2">
        <div class="flex flex-col">
            <h1 class="text-2xl font-bold text-[#0F172A]">
                Pengadaan #{{ $header->{'Id'} }}
            </h1>
            <h2 class="text-[#475569] text-sm">
                {{ date('d/m/Y H:i', strtotime($header->{'Waktu'})) }} &middot; {{ $header->{'Vendor'} }} &middot; petugas {{ $header->{'Petugas'} }}
            </h2>
        </div>
        <a href="{{ route('pengadaan') }}" class="btn btn-sm btn-ghost">Kembali ke daftar</a>
    </div>

    @include('partials.flash')

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <div class="stat border border-[#DCE5EA] bg-white rounded-box shadow-none m-0 p-4">
            <div class="stat-title text-xs">Status</div>
            <div class="stat-value text-lg">{{ (bool) $header->{'Status'} ? 'Aktif' : 'Batal' }}</div>
        </div>
        <div class="stat border border-[#DCE5EA] bg-white rounded-box shadow-none m-0 p-4">
            <div class="stat-title text-xs">Subtotal</div>
            <div class="stat-value text-lg">{{ number_format((float) $header->{'Subtotal'}, 0, ',', '.') }}</div>
        </div>
        <div class="stat border border-[#DCE5EA] bg-white rounded-box shadow-none m-0 p-4">
            <div class="stat-title text-xs">PPN 11%</div>
            <div class="stat-value text-lg">{{ number_format((float) $header->{'PPN'}, 0, ',', '.') }}</div>
        </div>
        <div class="stat border border-[#DCE5EA] bg-white rounded-box shadow-none m-0 p-4">
            <div class="stat-title text-xs">Total</div>
            <div class="stat-value text-lg">{{ number_format((float) $header->{'Total'}, 0, ',', '.') }}</div>
        </div>
    </div>

    @if ((bool) $header->{'Status'})
        <div class="card border border-[#DCE5EA] bg-white rounded-box shadow-none">
            <div class="card-body gap-4">
                <h3 class="text-lg font-bold text-[#0F172A]">Tambah Barang</h3>
                <form method="POST" action="{{ route('pengadaan.detail.create', $header->{'Id'}) }}"
                    class="flex flex-wrap items-end gap-3">
                    @csrf
                    <div class="flex flex-col gap-1 grow min-w-64">
                        <label for="idbarang" class="text-sm font-semibold text-[#0F172A]">Barang</label>
                        <select name="idbarang" id="idbarang" required
                            class="select w-full @error('idbarang') select-error @enderror">
                            <option value="" disabled @selected(!old('idbarang'))>-- Pilih barang --</option>
                            @foreach ($barang as $b)
                                <option value="{{ $b->{'Id'} }}" @selected((string) old('idbarang') === (string) $b->{'Id'})>
                                    {{ $b->{'Nama Barang'} }} ({{ $b->{'Satuan'} }}) &mdash; Rp{{ number_format((float) $b->{'Harga'}, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        @error('idbarang')
                            <span class="text-sm text-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-1 w-40">
                        <label for="jumlah" class="text-sm font-semibold text-[#0F172A]">Jumlah</label>
                        <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah', 1) }}"
                            min="1" step="1" inputmode="numeric" required
                            class="input w-full @error('jumlah') input-error @enderror">
                        @error('jumlah')
                            <span class="text-sm text-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Tambahkan</button>
                </form>
                <p class="text-xs text-[#475569]">
                    Subtotal baris, subtotal header, PPN, dan total dihitung otomatis oleh trigger di database.
                </p>
            </div>
        </div>
    @else
        <div role="alert" class="alert alert-warning">
            <span>Pengadaan ini sudah dibatalkan, jadi itemnya tidak bisa diubah lagi.</span>
        </div>
    @endif

    <div>
        <h3 class="text-lg font-bold text-[#0F172A] pb-3">Daftar Barang</h3>
        <div class="overflow-x-auto">
        <table class="table min-w-max table-pin-row pt-1 border border-[#DCE5EA] rounded-none">
            <thead class="bg-[#F8FAFC]">
                <tr>
                    <th>Id Detail</th>
                    <th>Nama Barang</th>
                    <th>Satuan</th>
                    <th class="text-right">Harga Satuan</th>
                    <th class="text-right">Jumlah</th>
                    <th class="text-right">Subtotal</th>
                    <th class="w-px text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white h-full text-[#0F172A] font-normal">
                @forelse ($detail as $d)
                    @php
                        $rowId = $d->{'Id'};
                        $isOpen = (string) old('_row') === (string) $rowId;
                        $currentJumlah = $isOpen ? old('jumlah', $d->{'Jumlah'}) : $d->{'Jumlah'};
                    @endphp
                    <tr class="h-full">
                        <td>{{ $rowId }}</td>
                        <td class="font-semibold">{{ $d->{'Nama Barang'} }}</td>
                        <td>{{ $d->{'Satuan'} }}</td>
                        <td class="text-right">{{ number_format((float) $d->{'Harga Satuan'}, 0, ',', '.') }}</td>
                        <td class="text-right">{{ $d->{'Jumlah'} }}</td>
                        <td class="text-right font-semibold">{{ number_format((float) $d->{'Subtotal'}, 0, ',', '.') }}</td>
                        <td class="text-right">
                            <div class="flex justify-end gap-1">
                                @if ((bool) $header->{'Status'})
                                    <button type="button" class="btn btn-xs btn-ghost"
                                        onclick="document.getElementById('edit-detail-{{ $rowId }}').showModal()">
                                        Edit
                                    </button>
                                    <button type="button" class="btn btn-xs btn-ghost text-error"
                                        data-id="{{ $rowId }}" data-name="{{ $d->{'Nama Barang'} }}"
                                        onclick="openDeleteDetail(this)">
                                        Hapus
                                    </button>
                                @else
                                    <span class="text-xs text-[#475569]">-</span>
                                @endif
                            </div>
                        </td>
                    </tr>

                    @if ((bool) $header->{'Status'})
                        <dialog id="edit-detail-{{ $rowId }}" class="modal">
                            <div class="modal-box rounded-box max-w-md">
                                <h3 class="text-lg font-bold text-[#0F172A]">
                                    Ubah Jumlah &mdash; {{ $d->{'Nama Barang'} }}
                                </h3>
                                <p class="text-sm text-[#475569]">
                                    Jumlah tidak boleh lebih kecil dari barang yang sudah diterima.
                                </p>
                                <form method="POST" action="{{ route('pengadaan.detail.update', $rowId) }}" class="mt-4 flex flex-col gap-4">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="_row" value="{{ $rowId }}">
                                    <div class="flex flex-col gap-1">
                                        <label for="jumlah-{{ $rowId }}" class="text-sm font-semibold text-[#0F172A]">Jumlah</label>
                                        <input type="number" name="jumlah" id="jumlah-{{ $rowId }}" value="{{ $currentJumlah }}"
                                            min="1" step="1" inputmode="numeric" required
                                            class="input w-full @error('jumlah') input-error @enderror">
                                        @if ($isOpen)
                                            @error('jumlah')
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
                    @endif
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-[#475569]">
                            Belum ada barang pada pengadaan ini. Tambahkan lewat form di atas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>

    @if ((bool) $header->{'Status'})
        <dialog id="delete-detail-dialog" class="modal" data-base="{{ url('/transaksi/pengadaan/detail') }}">
            <div class="modal-box rounded-box">
                <h3 class="text-lg font-bold text-[#0F172A]">
                    Hapus Item Pengadaan?
                </h3>
                <p class="py-2 text-sm text-[#475569]">
                    Item <span id="delete-detail-name" class="font-semibold text-[#0F172A]"></span> akan dihapus.
                    Item yang sudah diterima sebagian tidak bisa dihapus.
                </p>
                <form id="delete-detail-form" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-action">
                        <button type="button" class="btn btn-ghost" onclick="document.getElementById('delete-detail-dialog').close()">Batal</button>
                        <button type="submit" class="btn btn-error">Hapus</button>
                    </div>
                </form>
            </div>
            <form method="dialog" class="modal-backdrop">
                <button>close</button>
            </form>
        </dialog>
    @endif
</div>

@if ((bool) $header->{'Status'})
    <script>
        const deleteDetailDialog = document.getElementById('delete-detail-dialog');
        const deleteDetailForm = document.getElementById('delete-detail-form');
        const deleteDetailName = document.getElementById('delete-detail-name');

        function openDeleteDetail(button) {
            deleteDetailForm.action = deleteDetailDialog.dataset.base + '/' + button.dataset.id;
            deleteDetailName.textContent = button.dataset.name;
            deleteDetailDialog.showModal();
        }

        @if (old('_row'))
            const failedDetail = document.getElementById('edit-detail-' + @js((string) old('_row')));
            if (failedDetail) failedDetail.showModal();
        @endif
    </script>
@endif
@endsection

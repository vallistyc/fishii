@extends('layouts.app')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex flex-row flex-wrap items-start justify-between gap-2">
        <div class="flex flex-col">
            <h1 class="text-2xl font-bold text-[#0F172A]">
                Penjualan #{{ $header->{'Id'} }}
            </h1>
            <h2 class="text-[#475569] text-sm">
                {{ date('d/m/Y H:i', strtotime($header->{'Waktu'})) }} &middot; kasir {{ $header->{'Kasir'} }} &middot; margin {{ rtrim(rtrim(number_format((float) $header->{'Margin'}, 2, ',', '.'), '0'), '.') }}%
            </h2>
        </div>
        <a href="{{ route('penjualan') }}" class="btn btn-sm btn-ghost">Kembali ke daftar</a>
    </div>

    @include('partials.flash')

    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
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

    <div class="card border border-[#DCE5EA] bg-white rounded-box shadow-none">
        <div class="card-body gap-4">
            <h3 class="text-lg font-bold text-[#0F172A]">Jual Barang</h3>
            @if (count($barang) === 0)
                <p class="text-sm text-[#475569]">Belum ada barang aktif di master data.</p>
            @else
                <form method="POST" action="{{ route('penjualan.detail.create', $header->{'Id'}) }}"
                    class="flex flex-wrap items-end gap-3">
                    @csrf
                    <div class="flex flex-col gap-1 grow min-w-64">
                        <label for="idbarang" class="text-sm font-semibold text-[#0F172A]">Barang</label>
                        <select name="idbarang" id="idbarang" required
                            class="select w-full @error('idbarang') select-error @enderror">
                            <option value="" disabled @selected(!old('idbarang'))>-- Pilih barang --</option>
                            @foreach ($barang as $b)
                                <option value="{{ $b->{'Id'} }}"
                                    @selected((string) old('idbarang') === (string) $b->{'Id'})
                                    @disabled((int) $b->{'Stok'} <= 0)>
                                    {{ $b->{'Nama Barang'} }} ({{ $b->{'Satuan'} }}) &middot; Rp{{ number_format((float) $b->{'Harga'}, 0, ',', '.') }} &middot; stok {{ $b->{'Stok'} }}
                                </option>
                            @endforeach
                        </select>
                        @error('idbarang')
                            <span class="text-sm text-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-1 w-32">
                        <label for="jumlah" class="text-sm font-semibold text-[#0F172A]">Jumlah</label>
                        <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah', 1) }}"
                            min="1" step="1" inputmode="numeric" required
                            class="input w-full @error('jumlah') input-error @enderror">
                        @error('jumlah')
                            <span class="text-sm text-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Jual</button>
                </form>
                <p class="text-xs text-[#475569]">
                    Harga jual diambil dari harga barang di master data. Database menolak kalau stok tidak cukup,
                    lalu mengurangi stok dan menghitung PPN serta total otomatis.
                </p>
            @endif
        </div>
    </div>

    <div>
        <h3 class="text-lg font-bold text-[#0F172A] pb-3">Item Penjualan</h3>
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
                </tr>
            </thead>
            <tbody class="bg-white h-full text-[#0F172A] font-normal">
                @forelse ($detail as $d)
                    <tr class="h-full">
                        <td>{{ $d->{'Id'} }}</td>
                        <td class="font-semibold">{{ $d->{'Nama Barang'} }}</td>
                        <td>{{ $d->{'Satuan'} }}</td>
                        <td class="text-right">{{ number_format((float) $d->{'Harga Satuan'}, 0, ',', '.') }}</td>
                        <td class="text-right">{{ $d->{'Jumlah'} }}</td>
                        <td class="text-right font-semibold">{{ number_format((float) $d->{'Subtotal'}, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-[#475569]">
                            Belum ada barang yang dijual pada transaksi ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
        <p class="text-xs text-[#475569] pt-2">
            Item penjualan tidak diubah atau dihapus satu per satu karena database belum punya prosedur pembalikan stok
            untuk penjualan. Kesalahan pencatatan ditutup dengan membuat transaksi koreksi baru.
        </p>
    </div>
</div>
@endsection

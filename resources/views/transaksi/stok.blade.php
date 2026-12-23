@extends('layouts.app')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex flex-row flex-wrap items-center justify-between gap-2">
        <div class="flex flex-col flex-1">
            <h1 class="text-2xl font-bold text-[#0F172A]">
                Stok
            </h1>
            <h2 class="text-[#475569] text-sm pb-2">
                Stok terkini dihitung dari saldo terakhir kartu stok. Semua perubahan stok tercatat di riwayat di bawah.
            </h2>
        </div>
    </div>

    @include('partials.flash')

    <form method="GET" action="{{ route('stok') }}" class="flex flex-wrap items-end gap-3">
        <div class="flex flex-col gap-1 w-full sm:w-72">
            <label for="barang" class="text-sm font-semibold text-[#0F172A]">Filter barang</label>
            <select name="barang" id="barang" class="select w-full">
                <option value="" @selected(!$aktifBarang)>Semua barang</option>
                @foreach ($daftarBarang as $b)
                    <option value="{{ $b->{'Id'} }}" @selected((string) $aktifBarang === (string) $b->{'Id'})>
                        {{ $b->{'Nama Barang'} }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Tampilkan</button>
        @if ($aktifBarang)
            <a href="{{ route('stok') }}" class="btn btn-ghost">Hapus filter</a>
        @endif
    </form>

    <div>
        <h3 class="text-lg font-bold text-[#0F172A] pb-3">Stok Terkini</h3>
        <div class="overflow-x-auto">
        <table class="table min-w-max table-pin-row pt-1 border border-[#DCE5EA] rounded-none">
            <thead class="bg-[#F8FAFC]">
                <tr>
                    <th>Id Barang</th>
                    <th>Nama Barang</th>
                    <th>Satuan</th>
                    <th class="text-right">Stok</th>
                </tr>
            </thead>
            <tbody class="bg-white h-full text-[#0F172A] font-normal">
                @forelse ($stok as $s)
                    <tr class="h-full">
                        <td>{{ $s->{'Id'} }}</td>
                        <td class="font-semibold">{{ $s->{'Nama Barang'} }}</td>
                        <td>{{ $s->{'Satuan'} }}</td>
                        <td class="text-right">
                            <span class="badge badge-outline {{ (int) $s->{'Stok'} <= 0 ? 'badge-error' : 'badge-success' }}">
                                {{ $s->{'Stok'} }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-[#475569]">
                            Belum ada barang di master data, jadi belum ada stok yang bisa ditampilkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-bold text-[#0F172A] pb-3">
            Riwayat Kartu Stok
            <span class="text-xs font-normal text-[#475569]">(200 baris terakhir)</span>
        </h3>
        <div class="overflow-x-auto">
        <table class="table min-w-max table-pin-row pt-1 border border-[#DCE5EA] rounded-none">
            <thead class="bg-[#F8FAFC]">
                <tr>
                    <th>Id</th>
                    <th>Waktu</th>
                    <th>Nama Barang</th>
                    <th>Jenis Transaksi</th>
                    <th>Id Transaksi</th>
                    <th class="text-right">Masuk</th>
                    <th class="text-right">Keluar</th>
                    <th class="text-right">Stok</th>
                </tr>
            </thead>
            <tbody class="bg-white h-full text-[#0F172A] font-normal">
                @forelse ($riwayat as $k)
                    <tr class="h-full">
                        <td>{{ $k->{'Id'} }}</td>
                        <td>{{ date('d/m/Y H:i', strtotime($k->{'Waktu'})) }}</td>
                        <td class="font-semibold">{{ $k->{'Nama Barang'} }}</td>
                        <td>{{ $k->{'Jenis Transaksi'} }}</td>
                        <td>{{ $k->{'Id Transaksi'} }}</td>
                        <td class="text-right text-success">{{ (int) $k->{'Masuk'} ?: '-' }}</td>
                        <td class="text-right text-error">{{ (int) $k->{'Keluar'} ?: '-' }}</td>
                        <td class="text-right font-semibold">{{ $k->{'Stok'} }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-[#475569]">
                            Belum ada transaksi yang menyentuh stok. Riwayat muncul setelah ada penerimaan, penjualan, atau retur.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex flex-col">
        <h1 class="text-2xl font-bold text-[#0F172A]">
            Halo, {{ session('auth_username') }}
        </h1>
        <h2 class="text-[#475569] text-sm">
            Ringkasan stok dan transaksi bulan ini.
        </h2>
    </div>

    @include('partials.flash')

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <div class="stat border border-[#DCE5EA] bg-white rounded-box shadow-none m-0 p-4">
            <div class="stat-title text-xs">Total stok unit</div>
            <div class="stat-value text-2xl">{{ number_format($stokTotal, 0, ',', '.') }}</div>
            <div class="stat-desc">{{ $jumlahBarangAktif }} barang aktif</div>
        </div>
        <div class="stat border border-[#DCE5EA] bg-white rounded-box shadow-none m-0 p-4">
            <div class="stat-title text-xs">Penjualan bulan ini</div>
            <div class="stat-value text-2xl">{{ number_format((float) $penjualanBulanIni->nilai, 0, ',', '.') }}</div>
            <div class="stat-desc">{{ $penjualanBulanIni->banyak }} transaksi</div>
        </div>
        <div class="stat border border-[#DCE5EA] bg-white rounded-box shadow-none m-0 p-4">
            <div class="stat-title text-xs">Nilai Pengadaan bulan ini</div>
            <div class="stat-value text-2xl">Rp{{ number_format((float) $pengadaanBulanIni->nilai, 0, ',', '.') }}</div>
            <div class="stat-desc">{{ $pengadaanBulanIni->banyak }} transaksi</div>
        </div>
    </div>

    @if (count($belumDiterima) > 0)
        <div class="card border border-[#DCE5EA] bg-white rounded-box shadow-none">
            <div class="card-body gap-3">
                <h3 class="text-lg font-bold text-[#0F172A]">Menunggu penerimaan</h3>
                <p class="text-sm text-[#475569]">
                    Pengadaan aktif berikut belum ada penerimaannya, jadi stok belum bertambah.
                </p>
                <ul class="flex flex-col gap-2">
                    @foreach ($belumDiterima as $b)
                        <li class="flex flex-row flex-wrap justify-between items-center gap-2 border-b border-[#EEF3F6] pb-2 last:border-b-0 sm:gap-3">
                            <span class="text-sm text-[#0F172A]">
                                Pengadaan #{{ $b->{'Id'} }} &middot; {{ $b->{'Vendor'} }} &middot;
                                {{ date('d/m/Y H:i', strtotime($b->{'Waktu'})) }}
                            </span>
                            <a href="{{ route('penerimaan.viewCreate') }}" class="btn btn-xs btn-outline">
                                Buat penerimaan
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="grid md:grid-cols-2 gap-4">
        <div>
            <h3 class="text-lg font-bold text-[#0F172A] pb-3">Stok paling menipis</h3>
            <div class="overflow-x-auto">
            <table class="table min-w-max pt-1 border border-[#DCE5EA] rounded-none">
                <thead class="bg-[#F8FAFC]">
                    <tr>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th class="text-right">Stok</th>
                    </tr>
                </thead>
                <tbody class="bg-white text-[#0F172A]">
                    @forelse ($stokTerendah as $s)
                        <tr>
                            <td class="font-semibold">{{ $s->{'Nama Barang'} }}</td>
                            <td>{{ $s->{'Satuan'} }}</td>
                            <td class="text-right">
                                <span class="badge badge-outline {{ (int) $s->{'Stok'} <= 0 ? 'badge-error' : 'badge-warning' }}">
                                    {{ $s->{'Stok'} }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-[#475569]">Belum ada barang di master data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
            <a href="{{ route('stok') }}" class="btn btn-xs btn-ghost mt-2">Lihat semua stok</a>
        </div>

        <div>
            <h3 class="text-lg font-bold text-[#0F172A] pb-3">Penjualan terakhir</h3>
            <div class="overflow-x-auto">
            <table class="table min-w-max pt-1 border border-[#DCE5EA] rounded-none">
                <thead class="bg-[#F8FAFC]">
                    <tr>
                        <th>Id</th>
                        <th>Waktu</th>
                        <th>Kasir</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="bg-white text-[#0F172A]">
                    @forelse ($penjualanTerakhir as $pj)
                        <tr>
                            <td>
                                <a href="{{ route('penjualan.show', $pj->{'Id'}) }}" class="link">
                                    {{ $pj->{'Id'} }}
                                </a>
                            </td>
                            <td>{{ date('d/m/Y H:i', strtotime($pj->{'Waktu'})) }}</td>
                            <td>{{ $pj->{'Kasir'} }}</td>
                            <td class="text-right font-semibold">{{ number_format((float) $pj->{'Total'}, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-[#475569]">Belum ada penjualan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
            <a href="{{ route('penjualan') }}" class="btn btn-xs btn-ghost mt-2">Lihat semua penjualan</a>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-bold text-[#0F172A] pb-3">Pengadaan terakhir</h3>
        <div class="overflow-x-auto">
        <table class="table min-w-max pt-1 border border-[#DCE5EA] rounded-none">
            <thead class="bg-[#F8FAFC]">
                <tr>
                    <th>Id</th>
                    <th>Waktu</th>
                    <th>Vendor</th>
                    <th>Petugas</th>
                    <th class="text-right">Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody class="bg-white text-[#0F172A]">
                @forelse ($pengadaanTerakhir as $p)
                    <tr>
                        <td>
                            <a href="{{ route('pengadaan.show', $p->{'Id'}) }}" class="link">
                                {{ $p->{'Id'} }}
                            </a>
                        </td>
                        <td>{{ date('d/m/Y H:i', strtotime($p->{'Waktu'})) }}</td>
                        <td class="font-semibold">{{ $p->{'Vendor'} }}</td>
                        <td>{{ $p->{'Petugas'} }}</td>
                        <td class="text-right font-semibold">{{ number_format((float) $p->{'Total'}, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge badge-outline {{ (bool) $p->{'Status'} ? 'badge-success' : 'badge-neutral' }}">
                                {{ (bool) $p->{'Status'} ? 'Aktif' : 'Batal' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-[#475569]">Belum ada pengadaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection

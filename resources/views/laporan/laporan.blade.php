@extends('layouts.app')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex flex-col">
        <h1 class="text-2xl font-bold text-[#0F172A]">
            Laporan
        </h1>
        <h2 class="text-[#475569] text-sm pb-2">
            Rekap transaksi per rentang tanggal. Angkanya dibaca langsung dari view database.
        </h2>
    </div>

    @include('partials.flash')

    <div class="tabs tabs-box bg-white border border-[#DCE5EA] w-max max-w-full">
        @foreach ($daftarLaporan as $kode => $cfg)
            <a href="{{ route('laporan', ['jenis' => $kode]) }}"
                class="tab {{ $jenis === $kode ? 'tab-active' : '' }}">
                {{ $cfg['label'] }}
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('laporan') }}" class="flex flex-wrap items-end gap-3">
        <input type="hidden" name="jenis" value="{{ $jenis }}">
        <div class="flex flex-col gap-1 w-full sm:w-48">
            <label for="mulai" class="text-sm font-semibold text-[#0F172A]">Dari tanggal</label>
            <input type="date" name="mulai" id="mulai" value="{{ $mulai }}" class="input w-full">
        </div>
        <div class="flex flex-col gap-1 w-full sm:w-48">
            <label for="sampai" class="text-sm font-semibold text-[#0F172A]">Sampai tanggal</label>
            <input type="date" name="sampai" id="sampai" value="{{ $sampai }}" class="input w-full">
        </div>
        <button type="submit" class="btn btn-primary">Tampilkan</button>
        @if ($mulai !== '' || $sampai !== '')
            <a href="{{ route('laporan', ['jenis' => $jenis]) }}" class="btn btn-ghost">Hapus filter</a>
        @endif
    </form>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
        <div class="stat border border-[#DCE5EA] bg-white rounded-box shadow-none m-0 p-4">
            <div class="stat-title text-xs">Jumlah transaksi</div>
            <div class="stat-value text-lg">{{ $ringkasan->banyak }}</div>
        </div>
        @if ($laporan['nilai'])
            <div class="stat border border-[#DCE5EA] bg-white rounded-box shadow-none m-0 p-4">
                <div class="stat-title text-xs">Total {{ $laporan['nilai'] }}</div>
                <div class="stat-value text-lg">{{ number_format((float) $ringkasan->nilai, 0, ',', '.') }}</div>
            </div>
        @endif
        <div class="stat border border-[#DCE5EA] bg-white rounded-box shadow-none m-0 p-4">
            <div class="stat-title text-xs">Rentang</div>
            <div class="stat-value text-sm">
                {{ $mulai !== '' ? date('d/m/Y', strtotime($mulai)) : 'awal' }}
                &ndash;
                {{ $sampai !== '' ? date('d/m/Y', strtotime($sampai)) : 'sekarang' }}
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="table min-w-max table-pin-row pt-1 border border-[#DCE5EA] rounded-none">
            <thead class="bg-[#F8FAFC]">
                <tr>
                    @foreach ($laporan['kolom'] as $kolom)
                        <th class="{{ in_array($kolom, ['Subtotal', 'PPN', 'Total', 'Margin', 'Harga']) ? 'text-right' : '' }}">
                            {{ $kolom }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="bg-white h-full text-[#0F172A] font-normal">
                @forelse ($baris as $r)
                    <tr class="h-full">
                        @foreach ($laporan['kolom'] as $kolom)
                            @php $isi = $r->{$kolom}; @endphp
                            <td class="{{ in_array($kolom, ['Subtotal', 'PPN', 'Total', 'Margin', 'Harga']) ? 'text-right' : '' }}">
                                @if ($kolom === 'Waktu')
                                    {{ date('d/m/Y H:i', strtotime($isi)) }}
                                @elseif ($kolom === 'Status')
                                    <span class="badge badge-outline {{ $isi ? 'badge-success' : 'badge-neutral' }}">
                                        {{ $isi ? 'Aktif' : 'Batal' }}
                                    </span>
                                @elseif ($kolom === 'Margin')
                                    {{ rtrim(rtrim(number_format((float) $isi, 2, ',', '.'), '0'), '.') }}%
                                @elseif (in_array($kolom, ['Subtotal', 'PPN', 'Total', 'Harga']))
                                    {{ number_format((float) $isi, 0, ',', '.') }}
                                @else
                                    {{ $isi }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($laporan['kolom']) }}" class="text-center text-[#475569]">
                            Tidak ada data {{ $laporan['label'] }} pada rentang tanggal ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

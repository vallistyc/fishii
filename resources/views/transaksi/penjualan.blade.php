@extends('layouts.app')

@section('content')
<div class="flex flex-col">
    <div class="flex flex-row flex-wrap items-center justify-between gap-2">
        <div class="flex flex-col flex-1">
            <h1 class="text-2xl font-bold text-[#0F172A]">
                Penjualan
            </h1>
            <h2 class="text-[#475569] text-sm pb-5">
                Penjualan memakai margin yang sedang aktif. Setiap item yang dijual langsung mengurangi stok.
            </h2>
        </div>
        <a href="{{ route('penjualan.viewCreate') }}" class="shrink-0 whitespace-nowrap gap-1 flex rounded flex-row justify-center items-center py-2 px-3 hover:bg-[#093e43] bg-[#0E7C86] text-white font-bold">
            Tambah Penjualan
        </a>
    </div>

    @include('partials.flash')

    <div class="overflow-x-auto">
    <table class="table min-w-max table-pin-row pt-1 border border-[#DCE5EA] rounded-none">
        <thead class="bg-[#F8FAFC]">
            <tr>
                <th>Id</th>
                <th>Waktu</th>
                <th>Kasir</th>
                <th class="text-right">Margin</th>
                <th class="text-right">Subtotal</th>
                <th class="text-right">PPN</th>
                <th class="text-right">Total</th>
                <th class="w-px text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white h-full text-[#0F172A] font-normal">
            @forelse ($penjualan as $pj)
                @php $rowId = $pj->{'Id'}; @endphp
                <tr class="h-full">
                    <td>{{ $rowId }}</td>
                    <td>{{ date('d/m/Y H:i', strtotime($pj->{'Waktu'})) }}</td>
                    <td>{{ $pj->{'Kasir'} }}</td>
                    <td class="text-right">{{ rtrim(rtrim(number_format((float) $pj->{'Margin'}, 2, ',', '.'), '0'), '.') }}%</td>
                    <td class="text-right">{{ number_format((float) $pj->{'Subtotal'}, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format((float) $pj->{'PPN'}, 0, ',', '.') }}</td>
                    <td class="text-right font-semibold">{{ number_format((float) $pj->{'Total'}, 0, ',', '.') }}</td>
                    <td class="text-right">
                        <div class="flex justify-end gap-1">
                            <a href="{{ route('penjualan.show', $rowId) }}" class="btn btn-xs btn-ghost">
                                Detail
                            </a>
                            <form method="POST" action="{{ route('penjualan.delete', $rowId) }}"
                                onsubmit="return confirm('Hapus penjualan #{{ $rowId }} yang belum ada itemnya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-xs btn-ghost text-error">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-[#475569]">
                        Belum ada penjualan. Klik "Tambah Penjualan" untuk mulai mencatat.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection

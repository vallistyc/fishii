@extends('layouts.app')

@section('content')
<div class="flex flex-col">
    <div class="flex flex-row flex-wrap items-center justify-between gap-2">
        <div class="flex flex-col flex-1">
            <h1 class="text-2xl font-bold text-[#0F172A]">
                Retur
            </h1>
            <h2 class="text-[#475569] text-sm pb-5">
                Pengembalian barang ke vendor. Setiap retur mengurangi stok barang.
            </h2>
        </div>
        <a href="{{ route('retur.viewCreate') }}" class="shrink-0 whitespace-nowrap gap-1 flex rounded flex-row justify-center items-center py-2 px-3 hover:bg-[#093e43] bg-[#0E7C86] text-white font-bold">
            Tambah Retur
        </a>
    </div>

    @include('partials.flash')

    <div class="overflow-x-auto">
    <table class="table min-w-max table-pin-row pt-1 border border-[#DCE5EA] rounded-none">
        <thead class="bg-[#F8FAFC]">
            <tr>
                <th>Id</th>
                <th>Waktu</th>
                <th>Id Penerimaan</th>
                <th>Vendor</th>
                <th>Petugas</th>
                <th class="w-px text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white h-full text-[#0F172A] font-normal">
            @forelse ($retur as $r)
                <tr class="h-full">
                    <td>{{ $r->{'Id'} }}</td>
                    <td>{{ date('d/m/Y H:i', strtotime($r->{'Waktu'})) }}</td>
                    <td>{{ $r->{'Id Penerimaan'} }}</td>
                    <td class="font-semibold">{{ $r->{'Vendor'} }}</td>
                    <td>{{ $r->{'Petugas'} }}</td>
                    <td class="text-right">
                        <a href="{{ route('retur.show', $r->{'Id'}) }}" class="btn btn-xs btn-ghost">
                            Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-[#475569]">
                        Belum ada retur. Retur dibuat dari penerimaan yang masih aktif.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection

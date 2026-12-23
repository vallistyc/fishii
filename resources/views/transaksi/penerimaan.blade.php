@extends('layouts.app')

@section('content')
<div class="flex flex-col">
    <div class="flex flex-row flex-wrap items-center justify-between gap-2">
        <div class="flex flex-col flex-1">
            <h1 class="text-2xl font-bold text-[#0F172A]">
                Penerimaan
            </h1>
            <h2 class="text-[#475569] text-sm pb-5">
                Pencatatan barang yang benar-benar datang dari pengadaan. Setiap penerimaan menambah stok.
            </h2>
        </div>
        <a href="{{ route('penerimaan.viewCreate') }}" class="shrink-0 whitespace-nowrap gap-1 flex rounded flex-row justify-center items-center py-2 px-3 hover:bg-[#093e43] bg-[#0E7C86] text-white font-bold">
            Tambah Penerimaan
        </a>
    </div>

    @include('partials.flash')

    <div class="overflow-x-auto">
    <table class="table min-w-max table-pin-row pt-1 border border-[#DCE5EA] rounded-none">
        <thead class="bg-[#F8FAFC]">
            <tr>
                <th>Id</th>
                <th>Waktu</th>
                <th>Id Pengadaan</th>
                <th>Vendor</th>
                <th>Petugas</th>
                <th>Status</th>
                <th class="w-px text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white h-full text-[#0F172A] font-normal">
            @forelse ($penerimaan as $pn)
                @php
                    $rowId = $pn->{'Id'};
                    $aktif = (bool) $pn->{'Status'};
                @endphp
                <tr class="h-full">
                    <td>{{ $rowId }}</td>
                    <td>{{ date('d/m/Y H:i', strtotime($pn->{'Waktu'})) }}</td>
                    <td>{{ $pn->{'Id Pengadaan'} }}</td>
                    <td class="font-semibold">{{ $pn->{'Vendor'} }}</td>
                    <td>{{ $pn->{'Petugas'} }}</td>
                    <td>
                        <span class="badge badge-outline {{ $aktif ? 'badge-success' : 'badge-neutral' }}">
                            {{ $aktif ? 'Aktif' : 'Batal' }}
                        </span>
                    </td>
                    <td class="text-right">
                        <div class="flex justify-end gap-1">
                            <a href="{{ route('penerimaan.show', $rowId) }}" class="btn btn-xs btn-ghost">
                                Detail
                            </a>
                            @if ($aktif)
                                <form method="POST" action="{{ route('penerimaan.updateStatus', $rowId) }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="0">
                                    <button type="submit" class="btn btn-xs btn-ghost text-warning">
                                        Batalkan
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('penerimaan.delete', $rowId) }}"
                                    onsubmit="return confirm('Hapus penerimaan #{{ $rowId }} yang sudah batal?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-ghost text-error">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-[#475569]">
                        Belum ada penerimaan. Buat penerimaan dari pengadaan yang sudah dibuat.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection

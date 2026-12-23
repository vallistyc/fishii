@extends('layouts.app')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex flex-row flex-wrap items-start justify-between gap-2">
        <div class="flex flex-col">
            <h1 class="text-2xl font-bold text-[#0F172A]">
                Retur #{{ $header->{'Id'} }}
            </h1>
            <h2 class="text-[#475569] text-sm">
                {{ date('d/m/Y H:i', strtotime($header->{'Waktu'})) }} &middot; penerimaan #{{ $header->{'Id Penerimaan'} }} &middot; {{ $header->{'Vendor'} }} &middot; petugas {{ $header->{'Petugas'} }}
            </h2>
        </div>
        <a href="{{ route('retur') }}" class="btn btn-sm btn-ghost">Kembali ke daftar</a>
    </div>

    @include('partials.flash')

    <div class="card border border-[#DCE5EA] bg-white rounded-box shadow-none">
        <div class="card-body gap-4">
            <h3 class="text-lg font-bold text-[#0F172A]">Tambah Barang Retur</h3>
            @if (count($barisditerima) === 0)
                <p class="text-sm text-[#475569]">
                    Penerimaan ini belum punya barang yang bisa diretur. Catat penerimaan lebih dulu.
                </p>
            @else
                <form method="POST" action="{{ route('retur.detail.create', $header->{'Id'}) }}"
                    class="flex flex-wrap items-end gap-3">
                    @csrf
                    <div class="flex flex-col gap-1 grow min-w-64">
                        <label for="iddetail_penerimaan" class="text-sm font-semibold text-[#0F172A]">Barang</label>
                        <select name="iddetail_penerimaan" id="iddetail_penerimaan" required
                            class="select w-full @error('iddetail_penerimaan') select-error @enderror">
                            <option value="" disabled @selected(!old('iddetail_penerimaan'))>-- Pilih barang --</option>
                            @foreach ($barisditerima as $b)
                                @php $sisa = (int) $b->{'Diterima'} - (int) $b->{'Sudah Retur'}; @endphp
                                <option value="{{ $b->{'Id'} }}"
                                    @selected((string) old('iddetail_penerimaan') === (string) $b->{'Id'})
                                    @disabled($sisa <= 0)>
                                    {{ $b->{'Nama Barang'} }} ({{ $b->{'Satuan'} }}) &middot; diterima {{ $b->{'Diterima'} }}, sudah diretur {{ $b->{'Sudah Retur'} }}
                                </option>
                            @endforeach
                        </select>
                        @error('iddetail_penerimaan')
                            <span class="text-sm text-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-1 w-32">
                        <label for="jumlah" class="text-sm font-semibold text-[#0F172A]">Jumlah Retur</label>
                        <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah', 1) }}"
                            min="1" step="1" inputmode="numeric" required
                            class="input w-full @error('jumlah') input-error @enderror">
                        @error('jumlah')
                            <span class="text-sm text-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-1 grow min-w-64">
                        <label for="alasan" class="text-sm font-semibold text-[#0F172A]">Alasan</label>
                        <input type="text" name="alasan" id="alasan" value="{{ old('alasan') }}"
                            maxlength="200" required placeholder="mis. kemasan rusak"
                            class="input w-full @error('alasan') input-error @enderror">
                        @error('alasan')
                            <span class="text-sm text-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Retur</button>
                </form>
                <p class="text-xs text-[#475569]">
                    Jumlah retur tidak boleh melebihi barang yang diterima, dan stok harus masih tersedia.
                    Pengurangan stok dicatat otomatis oleh trigger pada kartu stok.
                </p>
            @endif
        </div>
    </div>

    <div>
        <h3 class="text-lg font-bold text-[#0F172A] pb-3">Barang yang Diretur</h3>
        <div class="overflow-x-auto">
        <table class="table min-w-max table-pin-row pt-1 border border-[#DCE5EA] rounded-none">
            <thead class="bg-[#F8FAFC]">
                <tr>
                    <th>Id Detail</th>
                    <th>Nama Barang</th>
                    <th class="text-right">Jumlah Retur</th>
                    <th>Alasan</th>
                </tr>
            </thead>
            <tbody class="bg-white h-full text-[#0F172A] font-normal">
                @forelse ($detail as $d)
                    <tr class="h-full">
                        <td>{{ $d->{'Id'} }}</td>
                        <td class="font-semibold">{{ $d->{'Nama Barang'} }}</td>
                        <td class="text-right">{{ $d->{'Jumlah Retur'} }}</td>
                        <td>{{ $d->{'Alasan'} ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-[#475569]">
                            Belum ada barang yang diretur pada retur ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection

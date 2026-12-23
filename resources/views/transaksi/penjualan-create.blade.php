@extends('layouts.app')

@section('content')
<div class="flex flex-col max-w-xl">
    <div class="flex flex-col">
        <h1 class="text-2xl font-bold text-[#0F172A]">
            Tambah Penjualan
        </h1>
        <h2 class="text-[#475569] text-sm pb-5">
            Pilih margin yang dipakai. Harga jual barang tetap mengikuti harga di master data barang.
        </h2>
    </div>

    @include('partials.flash')

    @if (count($margin) === 0)
        <div role="alert" class="alert alert-warning">
            <span>Belum ada margin penjualan yang aktif. Aktifkan satu margin dulu di Master Data &rsaquo; Margin Penjualan.</span>
        </div>
        <a href="{{ route('margin') }}" class="btn btn-outline btn-sm mt-4 w-max">Ke daftar Margin Penjualan</a>
    @else
        <form method="POST" action="{{ route('penjualan.create') }}" class="flex flex-col gap-4">
            @csrf

            <div class="flex flex-col gap-1">
                <label for="idmargin" class="text-sm font-semibold text-[#0F172A]">Margin Penjualan</label>
                <select name="idmargin" id="idmargin" required
                    class="select w-full @error('idmargin') select-error @enderror">
                    <option value="" disabled @selected(!old('idmargin'))>-- Pilih margin --</option>
                    @foreach ($margin as $m)
                        <option value="{{ $m->{'Id'} }}" @selected((string) old('idmargin') === (string) $m->{'Id'})>
                            {{ rtrim(rtrim(number_format((float) $m->{'Persen'}, 2, ',', '.'), '0'), '.') }}% &middot; dibuat {{ $m->{'Dibuat Oleh'} }}
                        </option>
                    @endforeach
                </select>
                @error('idmargin')
                    <span class="text-sm text-error">{{ $message }}</span>
                @enderror
                <p class="text-xs text-[#475569]">
                    Hanya margin berstatus aktif yang bisa dipakai, dan itu diperiksa ulang oleh database.
                </p>
            </div>

            <div class="flex gap-2 pt-2">
                <button type="submit" class="btn btn-primary">Buat Penjualan</button>
                <a href="{{ route('penjualan') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    @endif
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="flex flex-col max-w-xl">
    <div class="flex flex-col">
        <h1 class="text-2xl font-bold text-[#0F172A]">
            Tambah Retur
        </h1>
        <h2 class="text-[#475569] text-sm pb-5">
            Pilih penerimaan yang barangnya akan dikembalikan ke vendor. Barang dan jumlahnya dipilih di halaman berikutnya.
        </h2>
    </div>

    @include('partials.flash')

    @if (count($penerimaan) === 0)
        <div role="alert" class="alert alert-warning">
            <span>Belum ada penerimaan aktif yang bisa diretur. Catat penerimaan lebih dulu.</span>
        </div>
        <a href="{{ route('penerimaan.viewCreate') }}" class="btn btn-outline btn-sm mt-4 w-max">Ke buat Penerimaan</a>
    @else
        <form method="POST" action="{{ route('retur.create') }}" class="flex flex-col gap-4">
            @csrf

            <div class="flex flex-col gap-1">
                <label for="idpenerimaan" class="text-sm font-semibold text-[#0F172A]">Penerimaan</label>
                <select name="idpenerimaan" id="idpenerimaan" required
                    class="select w-full @error('idpenerimaan') select-error @enderror">
                    <option value="" disabled @selected(!old('idpenerimaan'))>-- Pilih penerimaan --</option>
                    @foreach ($penerimaan as $pn)
                        <option value="{{ $pn->{'Id'} }}" @selected((string) old('idpenerimaan') === (string) $pn->{'Id'})>
                            #{{ $pn->{'Id'} }} &middot; {{ date('d/m/Y', strtotime($pn->{'Waktu'})) }} &middot; {{ $pn->{'Vendor'} }} &middot; dari pengadaan #{{ $pn->{'Id Pengadaan'} }}
                        </option>
                    @endforeach
                </select>
                @error('idpenerimaan')
                    <span class="text-sm text-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex gap-2 pt-2">
                <button type="submit" class="btn btn-primary">Buat Retur</button>
                <a href="{{ route('retur') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    @endif
</div>
@endsection

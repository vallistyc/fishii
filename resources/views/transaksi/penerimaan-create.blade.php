@extends('layouts.app')

@section('content')
<div class="flex flex-col max-w-xl">
    <div class="flex flex-col">
        <h1 class="text-2xl font-bold text-[#0F172A]">
            Tambah Penerimaan
        </h1>
        <h2 class="text-[#475569] text-sm pb-5">
            Pilih pengadaan yang barangnya sedang diterima. Jumlah barang yang datang dicatat di halaman berikutnya.
        </h2>
    </div>

    @include('partials.flash')

    @if (count($pengadaan) === 0)
        <div role="alert" class="alert alert-warning">
            <span>Belum ada pengadaan aktif yang bisa diterima. Buat pengadaan dulu, atau aktifkan kembali pengadaan yang dibatalkan.</span>
        </div>
        <a href="{{ route('pengadaan.viewCreate') }}" class="btn btn-outline btn-sm mt-4 w-max">Ke buat Pengadaan</a>
    @else
        <form method="POST" action="{{ route('penerimaan.create') }}" class="flex flex-col gap-4">
            @csrf

            <div class="flex flex-col gap-1">
                <label for="idpengadaan" class="text-sm font-semibold text-[#0F172A]">Pengadaan</label>
                <select name="idpengadaan" id="idpengadaan" required
                    class="select w-full @error('idpengadaan') select-error @enderror">
                    <option value="" disabled @selected(!old('idpengadaan'))>Pilih pengadaan</option>
                    @foreach ($pengadaan as $p)
                        <option value="{{ $p->{'Id'} }}" @selected((string) old('idpengadaan') === (string) $p->{'Id'})>
                            #{{ $p->{'Id'} }} &middot; {{ date('d/m/Y', strtotime($p->{'Waktu'})) }} &middot; {{ $p->{'Vendor'} }} &middot; Rp{{ number_format((float) $p->{'Total'}, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
                @error('idpengadaan')
                    <span class="text-sm text-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex gap-2 pt-2">
                <button type="submit" class="btn btn-primary">Buat Penerimaan</button>
                <a href="{{ route('penerimaan') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    @endif
</div>
@endsection

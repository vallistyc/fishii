@extends('layouts.app')

@section('content')
<div class="flex flex-col max-w-xl">
    <div class="flex flex-col">
        <h1 class="text-2xl font-bold text-[#0F172A]">
            Tambah Pengadaan
        </h1>
        <h2 class="text-[#475569] text-sm pb-5">
            Pilih vendor tempat membeli. Setelah header dibuat, barangnya diisi di halaman detail.
        </h2>
    </div>

    @include('partials.flash')

    @if (count($vendor) === 0)
        <div role="alert" class="alert alert-warning">
            <span>Belum ada vendor aktif. Tambahkan atau aktifkan vendor dulu di Master Data &rsaquo; Vendor.</span>
        </div>
        <a href="{{ route('vendor') }}" class="btn btn-outline btn-sm mt-4 w-max">Ke daftar Vendor</a>
    @else
        <form method="POST" action="{{ route('pengadaan.create') }}" class="flex flex-col gap-4">
            @csrf

            <div class="flex flex-col gap-1">
                <label for="idvendor" class="text-sm font-semibold text-[#0F172A]">Vendor</label>
                <select name="idvendor" id="idvendor" required
                    class="select w-full @error('idvendor') select-error @enderror">
                    <option value="" disabled @selected(!old('idvendor'))>-- Pilih vendor --</option>
                    @foreach ($vendor as $v)
                        <option value="{{ $v->{'Id'} }}" @selected((string) old('idvendor') === (string) $v->{'Id'})>
                            {{ $v->{'Nama Vendor'} }}{{ $v->{'Badan Hukum'} ? '' : ' (tidak berbadan hukum)' }}
                        </option>
                    @endforeach
                </select>
                @error('idvendor')
                    <span class="text-sm text-error">{{ $message }}</span>
                @enderror
                <p class="text-xs text-[#475569]">
                    Hanya vendor berstatus Aktif yang muncul di daftar ini.
                </p>
            </div>

            <div class="flex gap-2 pt-2">
                <button type="submit" class="btn btn-primary">Buat Pengadaan</button>
                <a href="{{ route('pengadaan') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    @endif
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex flex-row flex-wrap items-start justify-between gap-2">
        <div class="flex flex-col">
            <h1 class="text-2xl font-bold text-[#0F172A]">
                Penerimaan #{{ $header->{'Id'} }}
            </h1>
            <h2 class="text-[#475569] text-sm">
                {{ date('d/m/Y H:i', strtotime($header->{'Waktu'})) }} &middot; pengadaan #{{ $header->{'Id Pengadaan'} }} &middot; {{ $header->{'Vendor'} }} &middot; petugas {{ $header->{'Petugas'} }}
            </h2>
        </div>
        <a href="{{ route('penerimaan') }}" class="btn btn-sm btn-ghost">Kembali ke daftar</a>
    </div>

    @include('partials.flash')

    <div class="flex flex-row flex-wrap items-end gap-2">
        <form method="POST" action="{{ route('penerimaan.petugas', $header->{'Id'}) }}" class="flex flex-row flex-wrap items-end gap-2">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-1 w-56">
                <label for="iduser" class="text-sm font-semibold text-[#0F172A]">Ganti Petugas</label>
                <select name="iduser" id="iduser" required class="select select-sm w-full">
                    @foreach ($petugas as $u)
                        <option value="{{ $u->uid }}" @selected($u->username === $header->{'Petugas'})>
                            {{ $u->username }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-sm btn-outline">Simpan</button>
        </form>
    </div>

    @if ((bool) $header->{'Status'})
        <div class="card border border-[#DCE5EA] bg-white rounded-box shadow-none">
            <div class="card-body gap-4">
                <h3 class="text-lg font-bold text-[#0F172A]">Catat Barang Diterima</h3>
                <form method="POST" action="{{ route('penerimaan.detail.create', $header->{'Id'}) }}"
                    class="flex flex-wrap items-end gap-3">
                    @csrf
                    <div class="flex flex-col gap-1 grow min-w-64">
                        <label for="idbarang" class="text-sm font-semibold text-[#0F172A]">Barang</label>
                        <select name="idbarang" id="idbarang" required
                            class="select w-full @error('idbarang') select-error @enderror">
                            <option value="" disabled @selected(!old('idbarang'))>Pilih barang</option>
                            @foreach ($barang as $b)
                                <option value="{{ $b->{'Id'} }}" @selected((string) old('idbarang') === (string) $b->{'Id'})>
                                    {{ $b->{'Nama Barang'} }} ({{ $b->{'Satuan'} }}) &middot; dipesan {{ $b->{'Dipesan'} }}
                                </option>
                            @endforeach
                        </select>
                        @error('idbarang')
                            <span class="text-sm text-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-1 w-32">
                        <label for="jumlah" class="text-sm font-semibold text-[#0F172A]">Jumlah Diterima</label>
                        <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah', 1) }}"
                            min="1" step="1" inputmode="numeric" required
                            class="input w-full @error('jumlah') input-error @enderror">
                        @error('jumlah')
                            <span class="text-sm text-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-1 w-40">
                        <label for="harga" class="text-sm font-semibold text-[#0F172A]">Harga Satuan</label>
                        <input type="number" name="harga" id="harga" value="{{ old('harga', 0) }}"
                            min="0" step="1" inputmode="numeric" required
                            class="input w-full @error('harga') input-error @enderror">
                        @error('harga')
                            <span class="text-sm text-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Catat</button>
                </form>
                <p class="text-xs text-[#475569]">
                    Total yang diterima tidak boleh melebihi jumlah pesanan. Kalau valid, stok barang langsung bertambah
                    karena kartu stok diisi oleh trigger. Harga satuan perlu diinput lagi secara manual untuk mengantisipasi apabila terjadi kenaikan harga barang dikarenakan alasan tertentu.
                </p>
            </div>
        </div>
    @else
        <div role="alert" class="alert alert-warning">
            <span>
                Penerimaan ini sudah dibatalkan, jadi stoknya sudah dikurangi kembali dan tidak bisa diaktifkan ulang.
                Kalau masih ada barang yang harus dicatat, buat penerimaan baru.
            </span>
        </div>
    @endif

    <div>
        <h3 class="text-lg font-bold text-[#0F172A] pb-3">Barang yang Diterima</h3>
        <div class="overflow-x-auto">
        <table class="table min-w-max table-pin-row pt-1 border border-[#DCE5EA] rounded-none">
            <thead class="bg-[#F8FAFC]">
                <tr>
                    <th>Id Detail</th>
                    <th>Nama Barang</th>
                    <th>Satuan</th>
                    <th class="text-right">Harga Satuan</th>
                    <th class="text-right">Jumlah Diterima</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="bg-white h-full text-[#0F172A] font-normal">
                @forelse ($detail as $d)
                    <tr class="h-full">
                        <td>{{ $d->{'Id'} }}</td>
                        <td class="font-semibold">{{ $d->{'Nama Barang'} }}</td>
                        <td>{{ $d->{'Satuan'} }}</td>
                        <td class="text-right">{{ number_format((float) $d->{'Harga Satuan'}, 0, ',', '.') }}</td>
                        <td class="text-right">{{ $d->{'Jumlah Diterima'} }}</td>
                        <td class="text-right font-semibold">{{ number_format((float) $d->{'Subtotal'}, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-[#475569]">
                            Belum ada barang yang dicatat diterima pada penerimaan ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
        <p class="text-xs text-[#475569] pt-2">
            Baris penerimaan tidak diubah atau dihapus satu per satu. Kalau ada pencatatan yang salah, batalkan penerimaan
            ini lewat tombol di bawah lalu buat penerimaan baru yang benar.
        </p>
    </div>

    @if ((bool) $header->{'Status'})
        <div class="flex gap-2">
            <form method="POST" action="{{ route('penerimaan.updateStatus', $header->{'Id'}) }}"
                onsubmit="return confirm('Batalkan penerimaan #{{ $header->{'Id'} }}? Stok barang yang sudah tercatat akan dikurangi kembali.')">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="0">
                <button type="submit" class="btn btn-warning btn-sm">Batalkan Penerimaan</button>
            </form>
        </div>
    @endif
</div>
@endsection

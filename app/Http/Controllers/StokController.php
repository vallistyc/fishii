<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokController extends Controller
{
    // Stok terkini per barang + riwayat kartu stok (view v_stok_barang dan v_kartu_stok)
    public function index(Request $req)
    {
        $idbarang = $req->query('barang');

        if ($idbarang !== null && $idbarang !== '') {
            $stok = DB::select('SELECT * FROM v_stok_barang WHERE "Id" = ?', [$idbarang]);
            $riwayat = DB::select('SELECT * FROM v_kartu_stok WHERE "Id Barang" = ? ORDER BY "Id" DESC LIMIT 200', [$idbarang]);
        } else {
            $stok = DB::select('SELECT * FROM v_stok_barang ORDER BY "Nama Barang"');
            $riwayat = DB::select('SELECT * FROM v_kartu_stok ORDER BY "Id" DESC LIMIT 200');
        }

        $daftarBarang = DB::select('SELECT "Id", "Nama Barang" FROM v_barang ORDER BY "Nama Barang"');

        return view('transaksi.stok', [
            'page_title' => 'Stok',
            'stok' => $stok,
            'riwayat' => $riwayat,
            'daftarBarang' => $daftarBarang,
            'aktifBarang' => $idbarang,
        ]);
    }
}

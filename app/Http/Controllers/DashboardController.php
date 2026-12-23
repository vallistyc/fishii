<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Semua angka diambil dengan SQL mentah dari view database, tanpa query builder.
        $stok = DB::selectOne('SELECT COALESCE(SUM("Stok"), 0) AS total FROM v_stok_barang');
        $barangAktif = DB::selectOne('SELECT COUNT(*) AS banyak FROM v_barang WHERE "Status"');
        $vendorAktif = DB::selectOne("SELECT COUNT(*) AS banyak FROM vendor WHERE status = 'Aktif'");
        $marginAktif = DB::selectOne('SELECT "Persen" FROM v_marginpenjualan WHERE "Status" ORDER BY "Id" DESC LIMIT 1');

        $penjualanBulanIni = DB::selectOne(
            'SELECT COUNT(*) AS banyak, COALESCE(SUM("Total"), 0) AS nilai
             FROM v_penjualan
             WHERE date_trunc(\'month\', "Waktu") = date_trunc(\'month\', NOW())'
        );
        $pengadaanBulanIni = DB::selectOne(
            'SELECT COUNT(*) AS banyak, COALESCE(SUM("Total"), 0) AS nilai
             FROM v_pengadaan
             WHERE date_trunc(\'month\', "Waktu") = date_trunc(\'month\', NOW())'
        );

        $stokTerendah = DB::select(
            'SELECT * FROM v_stok_barang ORDER BY "Stok" ASC, "Nama Barang" ASC LIMIT 5'
        );
        $penjualanTerakhir = DB::select('SELECT * FROM v_penjualan ORDER BY "Waktu" DESC LIMIT 5');
        $pengadaanTerakhir = DB::select('SELECT * FROM v_pengadaan ORDER BY "Waktu" DESC LIMIT 5');

        // Pengadaan aktif yang belum punya penerimaan aktif: inilah antrean kerja petugas gudang
        $belumDiterima = DB::select(
            'SELECT p."Id", p."Waktu", p."Vendor"
             FROM v_pengadaan p
             WHERE p."Status"
               AND NOT EXISTS (
                   SELECT 1 FROM penerimaan pn
                   WHERE pn.idpengadaan = p."Id" AND pn.status
               )
             ORDER BY p."Waktu" DESC
             LIMIT 5'
        );

        return view('dashboard', [
            'page_title' => 'Dashboard',
            'stokTotal' => (int) $stok->total,
            'jumlahBarangAktif' => (int) $barangAktif->banyak,
            'jumlahVendorAktif' => (int) $vendorAktif->banyak,
            'marginAktif' => $marginAktif?->{'Persen'},
            'penjualanBulanIni' => $penjualanBulanIni,
            'pengadaanBulanIni' => $pengadaanBulanIni,
            'stokTerendah' => $stokTerendah,
            'penjualanTerakhir' => $penjualanTerakhir,
            'pengadaanTerakhir' => $pengadaanTerakhir,
            'belumDiterima' => $belumDiterima,
        ]);
    }
}

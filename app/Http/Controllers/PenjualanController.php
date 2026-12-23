<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    // Daftar seluruh penjualan (lewat view v_penjualan)
    public function index()
    {
        $penjualan = DB::select('SELECT * FROM v_penjualan ORDER BY "Waktu" DESC');

        return view('transaksi.penjualan', [
            'page_title' => 'Penjualan',
            'penjualan' => $penjualan,
        ]);
    }

    // Form pembuatan header penjualan: pilih margin yang sedang aktif
    public function viewCreate()
    {
        $margin = DB::select('SELECT * FROM v_marginpenjualan WHERE "Status" ORDER BY "Persen"');

        return view('transaksi.penjualan-create', [
            'page_title' => 'Penjualan',
            'margin' => $margin,
        ]);
    }

    // SP 1: buat header penjualan. Margin harus aktif, kalau tidak SP menolak.
    public function create(Request $req)
    {
        $data = $req->validate([
            'idmargin' => ['required', 'integer', 'min:1'],
        ]);

        $iduser = (int) $req->session()->get('auth_id');

        try {
            $hasil = DB::selectOne(
                'CALL sp_buat_penjualan(?, ?, NULL)',
                [$iduser, $data['idmargin']]
            );
        } catch (QueryException $e) {
            return to_route('penjualan.viewCreate')->with('error', $this->dbErrorMessage($e));
        }

        return to_route('penjualan.show', $hasil->p_idpenjualan)
            ->with('success', 'Penjualan berhasil dibuat. Sekarang tambahkan barangnya.');
    }

    // Halaman detail penjualan: header + item + daftar barang beserta stoknya
    public function show(string $id)
    {
        $header = DB::selectOne('SELECT * FROM v_penjualan WHERE "Id" = ?', [$id]);

        if (!$header) {
            return to_route('penjualan')->with('error', 'Penjualan tidak ditemukan');
        }

        $detail = DB::select('SELECT * FROM v_detail_penjualan WHERE "Id Penjualan" = ? ORDER BY "Id"', [$id]);

        $barang = DB::select(
            'SELECT ba."Id", ba."Nama Barang", ba."Satuan", ba."Harga",
                    COALESCE(st."Stok", 0) AS "Stok"
             FROM v_barang_aktif ba
             LEFT JOIN v_stok_barang st ON st."Id" = ba."Id"
             ORDER BY ba."Nama Barang"'
        );

        return view('transaksi.penjualan-detail', [
            'page_title' => 'Penjualan',
            'header' => $header,
            'detail' => $detail,
            'barang' => $barang,
        ]);
    }

    // SP 2: tambah item penjualan. Harga satuan diambil dari tabel barang oleh SP,
    // pengurangan stok dan penghitungan PPN/total dilakukan trigger.
    public function createDetail(Request $req, string $id)
    {
        $data = $req->validate([
            'idbarang' => ['required', 'integer', 'min:1'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        try {
            DB::statement(
                'CALL sp_tambah_detail_penjualan(?, ?, ?)',
                [$id, $data['idbarang'], $data['jumlah']]
            );
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->dbErrorMessage($e));
        }

        return back()->with('success', 'Barang berhasil dijual. Stok dan total sudah diperbarui.');
    }

    // Menghapus header penjualan hanya boleh selama belum ada itemnya.
    // Tidak ada prosedur pembalikan stok untuk penjualan, jadi header yang sudah
    // berisi item dibiarkan apa adanya sebagai riwayat.
    public function delete(string $id)
    {
        $jumlahItem = DB::selectOne(
            'SELECT COUNT(*) AS banyak FROM detail_penjualan WHERE penjualan_idpenjualan = ?',
            [$id]
        );

        if ((int) $jumlahItem->banyak > 0) {
            return to_route('penjualan')->with(
                'error',
                'Penjualan ini sudah punya item. Pembatalan penjualan belum tersedia di database, jadi riwayat tetap disimpan.'
            );
        }

        try {
            DB::delete('DELETE FROM penjualan WHERE idpenjualan = ?', [$id]);
        } catch (QueryException $e) {
            return to_route('penjualan')->with('error', $this->dbErrorMessage($e));
        }

        return to_route('penjualan')->with('success', 'Penjualan kosong berhasil dihapus');
    }
}

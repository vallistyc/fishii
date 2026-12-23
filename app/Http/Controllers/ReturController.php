<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturController extends Controller
{
    // Daftar seluruh retur (lewat view v_retur)
    public function index()
    {
        $retur = DB::select('SELECT * FROM v_retur ORDER BY "Waktu" DESC');

        return view('transaksi.retur', [
            'page_title' => 'Retur',
            'retur' => $retur,
        ]);
    }

    // Form pembuatan header retur: pilih penerimaan aktif
    public function viewCreate()
    {
        $penerimaan = DB::select('SELECT * FROM v_penerimaan WHERE "Status" ORDER BY "Waktu" DESC');

        return view('transaksi.retur-create', [
            'page_title' => 'Retur',
            'penerimaan' => $penerimaan,
        ]);
    }

    // SP 7: buat retur dari sebuah penerimaan (penerimaan batal ditolak SP)
    public function create(Request $req)
    {
        $data = $req->validate([
            'idpenerimaan' => ['required', 'integer', 'min:1'],
        ]);

        $iduser = (int) $req->session()->get('auth_id');

        try {
            $hasil = DB::selectOne(
                'CALL sp_buat_retur(?, ?, NULL)',
                [$data['idpenerimaan'], $iduser]
            );
        } catch (QueryException $e) {
            return to_route('retur.viewCreate')->with('error', $this->dbErrorMessage($e));
        }

        return to_route('retur.show', $hasil->p_idretur)
            ->with('success', 'Retur berhasil dibuat. Sekarang pilih barang yang akan diretur.');
    }

    // Halaman detail retur: header + barang yang sudah diretur + baris penerimaan yang masih bisa diretur
    public function show(string $id)
    {
        $header = DB::selectOne('SELECT * FROM v_retur WHERE "Id" = ?', [$id]);

        if (!$header) {
            return to_route('retur')->with('error', 'Retur tidak ditemukan');
        }

        $detail = DB::select('SELECT * FROM v_detail_retur WHERE "Id Retur" = ? ORDER BY "Id"', [$id]);

        // Hanya baris penerimaan milik retur ini yang boleh dipilih (SP 8 juga menolaknya)
        $barisditerima = DB::select(
            'SELECT dp.iddetail_penerimaan AS "Id", b.nama AS "Nama Barang", s.nama_satuan AS "Satuan",
                    dp.jumlah_terima AS "Diterima", COALESCE(r.sudah_retur, 0) AS "Sudah Retur"
             FROM detail_penerimaan dp
             JOIN barang b ON b.idbarang = dp.barang_idbarang
             JOIN satuan s ON s.idsatuan = b.idsatuan
             LEFT JOIN (
                 SELECT iddetail_penerimaan, SUM(jumlah) AS sudah_retur
                 FROM detail_retur
                 GROUP BY iddetail_penerimaan
             ) r ON r.iddetail_penerimaan = dp.iddetail_penerimaan
             WHERE dp.idpenerimaan = ?
             ORDER BY b.nama',
            [$header->{'Id Penerimaan'}]
        );

        return view('transaksi.retur-detail', [
            'page_title' => 'Retur',
            'header' => $header,
            'detail' => $detail,
            'barisditerima' => $barisditerima,
        ]);
    }

    // SP 8: tambah item retur. Pengurangan stok dilakukan trigger tg_stok_retur.
    public function createDetail(Request $req, string $id)
    {
        $data = $req->validate([
            'iddetail_penerimaan' => ['required', 'integer', 'min:1'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'alasan' => ['required', 'string', 'max:200'],
        ]);

        try {
            DB::statement(
                'CALL sp_tambah_detail_retur(?, ?, ?, ?)',
                [$id, $data['iddetail_penerimaan'], $data['jumlah'], $data['alasan']]
            );
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->dbErrorMessage($e));
        }

        return back()->with('success', 'Item retur berhasil dicatat. Stok sudah berkurang.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    // Daftar seluruh penerimaan (lewat view v_penerimaan)
    public function index()
    {
        $penerimaan = DB::select('SELECT * FROM v_penerimaan ORDER BY "Waktu" DESC');

        return view('transaksi.penerimaan', [
            'page_title' => 'Penerimaan',
            'penerimaan' => $penerimaan,
        ]);
    }

    // Form pembuatan header penerimaan: pilih pengadaan aktif
    public function viewCreate()
    {
        $pengadaan = DB::select('SELECT * FROM v_pengadaan WHERE "Status" ORDER BY "Waktu" DESC');

        return view('transaksi.penerimaan-create', [
            'page_title' => 'Penerimaan',
            'pengadaan' => $pengadaan,
        ]);
    }

    // SP 5: buat penerimaan dari sebuah pengadaan (pengadaan batal ditolak SP)
    public function create(Request $req)
    {
        $data = $req->validate([
            'idpengadaan' => ['required', 'integer', 'min:1'],
        ]);

        $iduser = (int) $req->session()->get('auth_id');

        try {
            $hasil = DB::selectOne(
                'CALL sp_buat_penerimaan(?, ?, NULL)',
                [$data['idpengadaan'], $iduser]
            );
        } catch (QueryException $e) {
            return to_route('penerimaan.viewCreate')->with('error', $this->dbErrorMessage($e));
        }

        return to_route('penerimaan.show', $hasil->p_idpenerimaan)
            ->with('success', 'Penerimaan berhasil dibuat. Sekarang catat barang yang diterima.');
    }

    // Halaman detail penerimaan: header + barang yang sudah diterima + kandidat barang
    public function show(string $id)
    {
        $header = DB::selectOne('SELECT * FROM v_penerimaan WHERE "Id" = ?', [$id]);

        if (!$header) {
            return to_route('penerimaan')->with('error', 'Penerimaan tidak ditemukan');
        }

        $detail = DB::select('SELECT * FROM v_detail_penerimaan WHERE "Id Penerimaan" = ? ORDER BY "Id"', [$id]);

        // Barang yang boleh diterima hanya yang ada di pengadaan asal penerimaan ini (SP 6 juga menolaknya)
        $barang = DB::select(
            'SELECT DISTINCT b.idbarang AS "Id", b.nama AS "Nama Barang", s.nama_satuan AS "Satuan",
                    b.harga AS "Harga", COALESCE(SUM(d.jumlah), 0) AS "Dipesan"
             FROM detail_pengadaan d
             JOIN pengadaan p ON p.idpengadaan = d.idpengadaan
             JOIN barang b ON b.idbarang = d.idbarang
             JOIN satuan s ON s.idsatuan = b.idsatuan
             WHERE p.idpengadaan = ?
             GROUP BY b.idbarang, b.nama, s.nama_satuan, b.harga
             ORDER BY b.nama',
            [$header->{'Id Pengadaan'}]
        );

        $petugas = DB::select('SELECT uid, username FROM v_user ORDER BY username');

        return view('transaksi.penerimaan-detail', [
            'page_title' => 'Penerimaan',
            'header' => $header,
            'detail' => $detail,
            'barang' => $barang,
            'petugas' => $petugas,
        ]);
    }

    // SP 6: tambah item penerimaan. sub_total_terima dan kartu_stok diisi oleh trigger.
    public function createDetail(Request $req, string $id)
    {
        $data = $req->validate([
            'idbarang' => ['required', 'integer', 'min:1'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'harga' => ['required', 'integer', 'min:0'],
        ]);

        try {
            DB::statement(
                'CALL sp_tambah_detail_penerimaan(?, ?, ?, ?)',
                [$id, $data['idbarang'], $data['jumlah'], $data['harga']]
            );
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->dbErrorMessage($e));
        }

        return back()->with('success', 'Barang berhasil diterima. Stok sudah bertambah.');
    }

    // SP 13: ganti petugas penerimaan
    public function updatePetugas(Request $req, string $id)
    {
        $data = $req->validate([
            'iduser' => ['required', 'integer', 'min:1'],
        ]);

        try {
            DB::statement('CALL sp_ubah_iduser_penerimaan(?, ?)', [$id, $data['iduser']]);
        } catch (QueryException $e) {
            return back()->with('error', $this->dbErrorMessage($e));
        }

        return back()->with('success', 'Petugas penerimaan berhasil diubah');
    }

    // SP 15: hanya membatalkan penerimaan (SP menolak kalau diaktifkan lagi)
    public function updateStatus(Request $req, string $id)
    {
        $data = $req->validate([
            'status' => ['required', 'in:0,1'],
        ]);

        try {
            DB::statement(
                'CALL sp_ubah_status_penerimaan(?, ?)',
                [$id, $data['status'] ? 'true' : 'false']
            );
        } catch (QueryException $e) {
            return back()->with('error', $this->dbErrorMessage($e));
        }

        return back()->with('success', 'Penerimaan dibatalkan dan stok sudah dikurangi kembali');
    }

    // SP 17: hapus fisik penerimaan (hanya yang sudah batal dan tidak punya retur)
    public function delete(string $id)
    {
        try {
            DB::statement('CALL sp_hapus_penerimaan(?)', [$id]);
        } catch (QueryException $e) {
            return to_route('penerimaan')->with('error', $this->dbErrorMessage($e));
        }

        return to_route('penerimaan')->with('success', 'Penerimaan berhasil dihapus');
    }
}

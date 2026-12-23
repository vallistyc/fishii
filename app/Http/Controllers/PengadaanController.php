<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    // Daftar seluruh pengadaan (lewat view v_pengadaan)
    public function index()
    {
        $pengadaan = DB::select('SELECT * FROM v_pengadaan ORDER BY "Waktu" DESC');

        return view('transaksi.pengadaan', [
            'page_title' => 'Pengadaan',
            'pengadaan' => $pengadaan,
        ]);
    }

    // Form pembuatan header pengadaan
    public function viewCreate()
    {
        $vendor = DB::select('SELECT * FROM v_vendor_aktif ORDER BY "Nama Vendor"');

        return view('transaksi.pengadaan-create', [
            'page_title' => 'Pengadaan',
            'vendor' => $vendor,
        ]);
    }

    // Header pengadaan baru lewat SP 3 (vendor harus Aktif)
    public function create(Request $req)
    {
        $data = $req->validate([
            'idvendor' => ['required', 'integer', 'min:1'],
        ]);

        $iduser = (int) $req->session()->get('auth_id');

        try {
            // sp_buat_pengadaan punya OUT parameter, jadi wajib diberi placeholder NULL
            $hasil = DB::selectOne(
                'CALL sp_buat_pengadaan(?, ?, NULL)',
                [$iduser, $data['idvendor']]
            );
        } catch (QueryException $e) {
            return to_route('pengadaan.viewCreate')->with('error', $this->dbErrorMessage($e));
        }

        return to_route('pengadaan.show', $hasil->p_idpengadaan)
            ->with('success', 'Pengadaan berhasil dibuat. Sekarang tambahkan barangnya.');
    }

    // Halaman detail pengadaan: header + daftar item
    public function show(string $id)
    {
        $header = DB::selectOne('SELECT * FROM v_pengadaan WHERE "Id" = ?', [$id]);

        if (!$header) {
            return to_route('pengadaan')->with('error', 'Pengadaan tidak ditemukan');
        }

        $detail = DB::select('SELECT * FROM v_detail_pengadaan WHERE "Id Pengadaan" = ? ORDER BY "Id"', [$id]);
        $barang = DB::select('SELECT * FROM v_barang_aktif ORDER BY "Nama Barang"');

        return view('transaksi.pengadaan-detail', [
            'page_title' => 'Pengadaan',
            'header' => $header,
            'detail' => $detail,
            'barang' => $barang,
        ]);
    }

    // SP 12: aktifkan (TRUE) atau batalkan (FALSE) pengadaan
    public function updateStatus(Request $req, string $id)
    {
        $data = $req->validate([
            'status' => ['required', 'in:0,1'],
        ]);

        try {
            DB::statement(
                'CALL sp_ubah_status_pengadaan(?, ?)',
                [$id, $data['status'] ? 'true' : 'false']
            );
        } catch (QueryException $e) {
            return back()->with('error', $this->dbErrorMessage($e));
        }

        return back()->with('success', 'Status pengadaan berhasil diubah');
    }

    // SP 16: hapus fisik pengadaan (hanya yang sudah batal dan belum punya penerimaan)
    public function delete(string $id)
    {
        try {
            DB::statement('CALL sp_hapus_pengadaan(?)', [$id]);
        } catch (QueryException $e) {
            return to_route('pengadaan')->with('error', $this->dbErrorMessage($e));
        }

        return to_route('pengadaan')->with('success', 'Pengadaan berhasil dihapus');
    }

    // SP 4: tambah item pengadaan. sub_total, subtotal_nilai, ppn, dan total_nilai
    // dihitung oleh trigger, jadi di sini tidak ada penghitungan apa pun.
    public function createDetail(Request $req, string $id)
    {
        $data = $req->validate([
            'idbarang' => ['required', 'integer', 'min:1'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        try {
            DB::statement(
                'CALL sp_tambah_detail_pengadaan(?, ?, ?, NULL)',
                [$id, $data['idbarang'], $data['jumlah']]
            );
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->dbErrorMessage($e));
        }

        return back()->with('success', 'Item pengadaan berhasil ditambahkan');
    }

    // SP 18: ubah jumlah item pengadaan
    public function updateDetail(Request $req, string $iddetail)
    {
        $data = $req->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        try {
            DB::statement('CALL sp_ubah_detail_pengadaan(?, ?)', [$iddetail, $data['jumlah']]);
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->dbErrorMessage($e));
        }

        return back()->with('success', 'Item pengadaan berhasil diubah');
    }

    // SP 19: hapus item pengadaan
    public function deleteDetail(string $iddetail)
    {
        try {
            DB::statement('CALL sp_hapus_detail_pengadaan(?)', [$iddetail]);
        } catch (QueryException $e) {
            return back()->with('error', $this->dbErrorMessage($e));
        }

        return back()->with('success', 'Item pengadaan berhasil dihapus');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Barang extends Controller
{
    public function index() {
        $sql='SELECT * FROM v_barang';
        $barang=DB::select($sql);

        $satuan = DB::select('SELECT idsatuan, nama_satuan FROM satuan ORDER BY nama_satuan');

        return view('master-data.barang', ['barang' => $barang, 'satuan' => $satuan, 'page_title'=>'Barang']);
    }

    public function viewCreate() {
        $sql= 'SELECT idsatuan, nama_satuan FROM satuan WHERE status = true ORDER BY nama_satuan';
        $satuan = DB::select($sql);

        return view('master-data.barang-create', ['satuan' => $satuan]);
    }

    /**
     * Memastikan idsatuan benar-benar ada dan aktif memakai SQL mentah.
     * Rule validasi 'exists' sengaja tidak dipakai karena Laravel membangun query
     * sendiri di baliknya, sedangkan proyek ini wajib memakai SQL mentah.
     */
    private function satuanValid(int $idsatuan): bool
    {
        return DB::selectOne(
            'SELECT idsatuan FROM satuan WHERE idsatuan = ? AND status = TRUE',
            [$idsatuan]
        ) !== null;
    }

    public function create(Request $req) {
        $data = $req->validate([
            'nama' => ['required', 'string', 'max:45'],
            'harga' => ['required', 'integer', 'min:0'],
            'jenis' => ['required', 'string', 'in:Makanan,NonMakanan'],
            'satuan' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'boolean']
        ]);

        if (!$this->satuanValid((int) $data['satuan'])) {
            return back()->withInput()->withErrors(['satuan' => 'Satuan tidak ditemukan atau sedang nonaktif.']);
        }

        $sql = 'INSERT INTO barang(nama, harga, jenis, idsatuan, "status") values(?,?,?,?,?)';
        $response = DB::insert($sql, [$data['nama'], $data['harga'], $data['jenis'], $data['satuan'], $data['status']]);

        if ($response === false) {
            return to_route('barang')->with('error', 'Gagal menambahhkan barang');
        }

        return to_route('barang')->with('success', 'Barang berhasil ditambahkan');
    }

    public function update(Request $req, string $id) {
        $data = $req->validate([
            'nama' => ['required', 'string', 'max:45'],
            'harga' => ['required', 'integer', 'min:0'],
            'jenis' => ['required', 'string', 'in:Makanan,NonMakanan'],
            'satuan' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'boolean']
        ]);

        if (!$this->satuanValid((int) $data['satuan'])) {
            return back()->withInput()->withErrors(['satuan' => 'Satuan tidak ditemukan atau sedang nonaktif.']);
        }

        $sql = 'UPDATE barang SET nama = ?, harga = ?, jenis = ?, idsatuan = ?, status = ? WHERE idbarang = ?';
        DB::update($sql, [
            $data['nama'],
            $data['harga'],
            $data['jenis'],
            $data['satuan'],
            $data['status'],
            $id
        ]);

        return to_route('barang')->with('success', 'Barang berhasil diperbarui');
    }

    public function delete(string $id) {
        try {
            DB::delete('DELETE FROM barang WHERE idbarang = ?', [$id]);
        } catch (QueryException $e) {
            if ($e->getCode() === '23503') {
                return to_route('barang')->with('error', 'Barang sudah dipakai transaksi, tidak bisa dihapus.');
            }

            throw $e;
        }

        return to_route('barang')->with('success', 'Barang berhasil dihapus');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Satuan extends Controller
{
    public function index() {
        $sql = 'SELECT * FROM satuan ORDER BY idsatuan';
        $satuan = DB::select($sql);

        return view('master-data.satuan', ['satuan'=>$satuan, 'page_title'=>'Satuan']);
    }

    public function viewCreate() {
        return view('master-data.satuan-create');
    }

    public function create(Request $req) {
        $data = $req->validate([
            'nama_satuan' => ['required', 'max:45'],
            'status' => ['required', 'boolean']
        ]);

        $sql = 'INSERT INTO satuan(nama_satuan, status) values(?,?)';
        $response = DB::insert($sql, [$data['nama_satuan'], $data['status']]);

        return to_route('satuan');
    }

    public function update(Request $req, string $id) {
        $data = $req->validate([
            'nama_satuan' => ['required', 'max:45'],
            'status' => ['required', 'in:0,1']
        ]);

        $sql = 'UPDATE satuan SET nama_satuan = ?, status = ? WHERE idsatuan = ?';
        DB::update($sql, [$data['nama_satuan'], $data['status'], $id]);

        return to_route('satuan')->with('success', 'Satuan berhasil diperbarui');
    }

    public function delete(string $id) {
        try {
            DB::delete('DELETE FROM satuan WHERE idsatuan = ?', [$id]);
        } catch (QueryException $e) {
            if ($e->getCode() === '23503') {
                return to_route('satuan')->with('error', 'Satuan masih dipakai barang, tidak bisa dihapus.');
            }

            throw $e;
        }

        return to_route('satuan')->with('success', 'Satuan berhasil dihapus');
    }
}

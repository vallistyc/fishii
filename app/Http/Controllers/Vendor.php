<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Vendor extends Controller
{
    public function index() {
        $sql = 'SELECT * FROM vendor';
        $vendor = DB::select($sql);

        return view('master-data.vendor', ['page_title'=>'Vendor', 'vendor' => $vendor]);
    }

    public function viewCreate() {
        return view('master-data.vendor-create');
    }

    public function create(Request $req) {
        $data = $req->validate([
            'nama_vendor' => ['required', 'string', 'max:100'],
            'badan_hukum' => ['required', 'boolean'],
            'status' => ['required', 'string', 'in:Aktif,NonAktif,Blacklist']
        ]);

        $sql = 'INSERT INTO vendor(nama_vendor, badan_hukum, "status") values(?,?,?)';
        $response = DB::insert($sql, [$data['nama_vendor'], $data['badan_hukum'], $data['status']]);

        return to_route('vendor');
    }

    public function update(Request $req, string $id) {
        $data = $req->validate([
            'nama_vendor' => ['required', 'string', 'max:100'],
            'badan_hukum' => ['required', 'in:0,1'],
            'status' => ['required', 'string', 'in:Aktif,NonAktif,Blacklist']
        ]);

        $sql = 'UPDATE vendor SET nama_vendor = ?, badan_hukum = ?, "status" = ? WHERE idvendor = ?';
        DB::update($sql, [$data['nama_vendor'], $data['badan_hukum'], $data['status'], $id]);

        return to_route('vendor')->with('success', 'Vendor berhasil diperbarui');
    }

    public function delete(string $id) {
        try {
            DB::delete('DELETE FROM vendor WHERE idvendor = ?', [$id]);
        } catch (QueryException $e) {
            if ($e->getCode() === '23503') {
                return to_route('vendor')->with('error', 'Vendor sudah dipakai pengadaan, tidak bisa dihapus.');
            }

            throw $e;
        }

        return to_route('vendor')->with('success', 'Vendor berhasil dihapus');
    }
}

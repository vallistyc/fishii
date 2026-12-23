<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Margin extends Controller
{
    public function index() {
        $sql = 'SELECT * from v_marginpenjualan';
        $margin = DB::select($sql);

        return view('master-data.margin', ['margin' => $margin, 'page_title'=>'Margin Penjualan']);
    }

    public function viewCreate() {
        return view('master-data.margin-create');
    }

    public function create(Request $req) {
        $data = $req->validate([
            'persen' => ['required', 'numeric', 'between:0,100']
        ]);

        DB::select(
            'CALL sp_tambah_margin_penjualan(?, ?, NULL)',
            [$req->session()->get('auth_id'), $data['persen']]
        );

        return to_route('margin')->with('success', 'Margin berhasil ditambahkan');
    }

    public function update(Request $req, string $id) {
        $data = $req->validate([
            'persen' => ['required', 'numeric', 'between:0,100'],
            'status' => ['required', 'in:0,1']
        ]);

        $current = DB::selectOne('SELECT status FROM margin_penjualan WHERE idmargin_penjualan = ?', [$id]);
        if (!$current) {
            return to_route('margin')->with('error', 'Margin tidak ditemukan');
        }

        DB::update('UPDATE margin_penjualan SET persen = ?, updated_at = NOW() WHERE idmargin_penjualan = ?', [$data['persen'], $id]);

        $newStatus = (bool) $data['status'];
        if ((bool) $current->status !== $newStatus) {
            DB::select('CALL sp_ubah_status_margin_penjualan(?, ?)', [$id, $newStatus ? 'true' : 'false']);
        }

        return to_route('margin')->with('success', 'Margin berhasil diperbarui');
    }

    public function delete(string $id) {
        try {
            $current = DB::selectOne('SELECT status FROM margin_penjualan WHERE idmargin_penjualan = ?', [$id]);
            if (!$current) {
                return to_route('margin')->with('error', 'Margin tidak ditemukan');
            }

            if ((bool) $current->status) {
                DB::select('CALL sp_ubah_status_margin_penjualan(?, ?)', [$id, 'false']);
            }

            DB::select('CALL sp_hapus_margin_penjualan(?)', [$id]);
        } catch (QueryException $e) {
            if ($e->getCode() === 'P0001' || $e->getCode() === '23503') {
                return to_route('margin')->with('error', 'Margin masih dipakai penjualan, tidak bisa dihapus.');
            }

            throw $e;
        }

        return to_route('margin')->with('success', 'Margin berhasil dihapus');
    }
}

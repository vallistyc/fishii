<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    // Daftar laporan yang tersedia. Nama view dan kolom diambil dari sini (nilainya tetap),
    // jadi input pengguna tidak pernah masuk ke struktur SQL, hanya ke binding.
    private const LAPORAN = [
        'penjualan' => [
            'label' => 'Penjualan',
            'view' => 'v_penjualan',
            'kolom' => ['Id', 'Waktu', 'Kasir', 'Margin', 'Subtotal', 'PPN', 'Total'],
            'nilai' => 'Total',
        ],
        'pengadaan' => [
            'label' => 'Pengadaan',
            'view' => 'v_pengadaan',
            'kolom' => ['Id', 'Waktu', 'Vendor', 'Petugas', 'Subtotal', 'PPN', 'Total', 'Status'],
            'nilai' => 'Total',
        ],
        'penerimaan' => [
            'label' => 'Penerimaan',
            'view' => 'v_penerimaan',
            'kolom' => ['Id', 'Waktu', 'Id Pengadaan', 'Vendor', 'Petugas', 'Status'],
            'nilai' => null,
        ],
        'retur' => [
            'label' => 'Retur',
            'view' => 'v_retur',
            'kolom' => ['Id', 'Waktu', 'Id Penerimaan', 'Vendor', 'Petugas'],
            'nilai' => null,
        ],
    ];

    public function index(Request $req)
    {
        $jenis = (string) $req->query('jenis', 'penjualan');

        if (!array_key_exists($jenis, self::LAPORAN)) {
            $jenis = 'penjualan';
        }

        $laporan = self::LAPORAN[$jenis];

        $mulai = trim((string) $req->query('mulai', ''));
        $sampai = trim((string) $req->query('sampai', ''));

        $sql = 'SELECT * FROM ' . $laporan['view'];
        $bind = [];
        $kondisi = [];

        if ($mulai !== '') {
            $kondisi[] = '"Waktu" >= ?::timestamp';
            $bind[] = $mulai;
        }
        if ($sampai !== '') {
            // Batas akhir dihitung sampai akhir hari tanggal yang dipilih
            $kondisi[] = '"Waktu" < (?::date + INTERVAL \'1 day\')';
            $bind[] = $sampai;
        }

        if ($kondisi) {
            $sql .= ' WHERE ' . implode(' AND ', $kondisi);
        }
        $sql .= ' ORDER BY "Waktu" DESC';

        $baris = DB::select($sql, $bind);

        // Ringkasan jumlah transaksi dan nilainya (kalau view punya kolom total rupiah)
        $selectNilai = $laporan['nilai']
            ? ', COALESCE(SUM("' . $laporan['nilai'] . '"), 0) AS nilai'
            : '';
        $sqlRingkas = 'SELECT COUNT(*) AS banyak' . $selectNilai . ' FROM ' . $laporan['view'];
        if ($kondisi) {
            $sqlRingkas .= ' WHERE ' . implode(' AND ', $kondisi);
        }
        $ringkasan = DB::selectOne($sqlRingkas, $bind);

        return view('laporan.laporan', [
            'page_title' => 'Laporan',
            'jenis' => $jenis,
            'daftarLaporan' => self::LAPORAN,
            'laporan' => $laporan,
            'baris' => $baris,
            'ringkasan' => $ringkasan,
            'mulai' => $mulai,
            'sampai' => $sampai,
        ]);
    }
}

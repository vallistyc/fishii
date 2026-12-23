<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;

abstract class Controller
{
    /**
     * Mengubah pesan error PostgreSQL menjadi kalimat yang layak ditampilkan ke pengguna.
     *
     * Seluruh business rule proyek ini berada di database (RAISE EXCEPTION di stored
     * procedure dan trigger), jadi controller hanya perlu meneruskan pesan tersebut.
     * Yang dibuang: prefix SQLSTATE, baris CONTEXT/HINT/DETAIL dari PL/pgSQL.
     */
    protected function dbErrorMessage(QueryException $e): string
    {
        $raw = (string) ($e->errorInfo[2] ?? $e->getMessage());

        // Ambil baris pertama saja ("ERROR:  <pesan kita>") dan buang label ERROR:
        $firstLine = preg_split('/\r\n|\r|\n/', trim($raw))[0] ?? '';
        $pesan = preg_replace('/^(?:SQLSTATE\[[^\]]+\]:\s*)?(?:[^:]*:\s*)?ERROR:\s*/i', '', $firstLine);

        $pesan = trim((string) $pesan);

        if ($pesan !== '') {
            return $pesan;
        }

        // Fallback untuk error tanpa pesan penguna (mis. pelanggaran constraint)
        return match ($e->getCode()) {
            '23503' => 'Data masih dipakai oleh data lain, tidak bisa diubah atau dihapus.',
            '23505' => 'Data sudah terdaftar.',
            '23514' => 'Nilai yang dikirim tidak memenuhi aturan database.',
            default => 'Terjadi kesalahan pada database.',
        };
    }
}

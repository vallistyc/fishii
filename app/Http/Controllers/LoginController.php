<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Ada 2 Method :
// 1. create() : untuk menampilkan halaman login
// 2. store() : untuk memproses login

class LoginController extends Controller
{
    public function create() {
        return view('login');
    }

    public function store(Request $req) {
        // Memvalidasi Apakah Filed username dan password diisi
        $data = $req->validate([
            'username' => 'required|string',
            'password' => 'required'
        ]);

        // Mencocokan Login dengan data di database
        $sql = 'SELECT iduser, username FROM "user" WHERE username = ? AND password = crypt(?, password)';
        $user = DB::selectOne($sql, [$data['username'], $data['password']]);

        // Cek hasil pencocokan database
        // Mengembalikan ke return view sebelumnya
        // Menyimpan pesan error di $error dengan key "username"
        // Pesan error ditampilkan di view dengan menuliskan @error('username)
        // Hanya menyimpan inputan username, inputan password dihilangkan
        if ($user == null) {
            return back()->withErrors(['username'=>'Username atau Password tidak sesuai.'])->onlyInput('username');
        }

        // Menegenerate Session ID Baru untuk Menghindari Peretasan tanpa Menghapus data yang sudah ada di Session
        $req->session()->regenerate();
        // Menyimpan key auth_id dengan value iduser untuk Menyimpan Informasi mengenai 'Siapa yang Sedang Log In'
        $req->session()->put('auth_id', $user->iduser);
        // Menyimpan username ke session
        $req->session()->put('auth_username', $user->username);
        // Redirect ke Dashboard apabila Auth Valid
        return to_route('dashboard');
    }
}

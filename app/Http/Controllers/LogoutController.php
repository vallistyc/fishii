<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LogoutController extends Controller
{
    public function logout(Request $req) {
        // Menghapus semua data session yang tersimpan
        $req->session()->invalidate();
        // Membuat token CSRF baru
        $req->session()->regenerateToken();

        // Redirect ke halaman login
        return to_route("login");
    }
}

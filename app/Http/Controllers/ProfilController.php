<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function show()
    {
        $user = auth()->user(); // Mendapatkan informasi pengguna yang sedang login
        return view('profil', compact('user'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function tamu() {
        return view('tamu');
    }

    public function hasiltamu(Request $request) {
        $nama = $request->input('nama');
        $umur = $request->input('umur');
        $alamat = $request->input('alamat');
        $lamapenginapan = $request->input('lamapenginapan');

        return view('hasiltamu', compact ('nama', 'umur', 'alamat', 'lamapenginapan'));
    }
}

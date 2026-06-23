<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index()
    {
        // Mengambil semua data obat dari database
        $obatList = Obat::all();

        // Menampilkan view 'stok_obat' dengan membawa data
        return view('stok_obat', compact('obatList'));
    }
}
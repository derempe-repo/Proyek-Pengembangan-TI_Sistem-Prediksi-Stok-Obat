<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $supplierList = Supplier::orderBy('created_at', 'desc')->get();
        return view('supplier', compact('supplierList'));
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:100',
            'kontak' => 'nullable|string|max:50',
            'alamat' => 'nullable|string'
        ]);

        Supplier::create([
            'nama_supplier' => $request->nama_supplier,
            'kontak' => $request->kontak,
            'alamat' => $request->alamat
        ]);

        return back()->with('success', 'Data Supplier berhasil ditambahkan!');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Supplier;
use App\Models\Pembelian;
use App\Services\DataReferenceDate;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    public function index(DataReferenceDate $dataReferenceDate)
    {
        $obatList = Obat::all();
        // Ambil data supplier untuk ditampilkan di dropdown form
        $supplierList = Supplier::all();
        $tanggalDefault = $dataReferenceDate->get()->format('Y-m-d');

        return view('barang_masuk', compact('obatList', 'supplierList', 'tanggalDefault'));
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'obat_id' => 'required|exists:obat,id',
            'supplier_id' => 'required|exists:supplier,id', // Validasi supplier baru
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date'
        ]);

        $obat = Obat::findOrFail($request->obat_id);

        // 1. Tambah stok di tabel obat
        $obat->stok_sekarang += $request->jumlah;
        $obat->save();

        // 2. Catat riwayat ke tabel pembelian (Sebagai Invoice/Faktur)
        Pembelian::create([
            'obat_id' => $obat->id,
            'supplier_id' => $request->supplier_id,
            'tanggal' => $request->tanggal,
            'jumlah' => $request->jumlah
        ]);

        return back()->with('success', 'Restock berhasil! Tercatat dari supplier dan stok ' . $obat->nama_obat . ' bertambah.');
    }
}

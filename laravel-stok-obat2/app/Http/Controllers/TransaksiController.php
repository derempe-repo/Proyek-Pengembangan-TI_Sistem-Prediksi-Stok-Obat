<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Penjualan;
use App\Services\DataReferenceDate;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    // Menampilkan halaman kasir
    public function index(DataReferenceDate $dataReferenceDate)
    {
        $obatList = Obat::all();
        $tanggalDefault = $dataReferenceDate->get()->format('Y-m-d');

        return view('kasir', compact('obatList', 'tanggalDefault'));
    }

    // Memproses form penjualan
    public function simpan(Request $request)
    {
        $request->validate([
            'obat_id' => 'required|exists:obat,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date'
        ]);

        $obat = Obat::findOrFail($request->obat_id);

        // 1. Validasi Stok (Tetap dilakukan setiap kali input)
        if ($request->jumlah > $obat->stok_sekarang) {
            return back()->with('error', 'Gagal! Sisa stok tidak mencukupi. Sisa: ' . $obat->stok_sekarang);
        }

        // 2. Kurangi stok utama di tabel obat (Setiap input manual tetap memotong stok)
        $obat->stok_sekarang -= $request->jumlah;
        $obat->save();

        // 3. LOGIKA AGREGASI (Satu baris per hari per obat)
        // Cari apakah sudah ada data penjualan untuk obat ini di tanggal yang diinputkan
        $penjualanHarian = Penjualan::where('obat_id', $obat->id)
            ->where('tanggal', $request->tanggal)
            ->first();

        if ($penjualanHarian) {
            // Jika SUDAH ADA, maka kita cukup menambahkan jumlahnya (Akumulasi)
            $penjualanHarian->jumlah += $request->jumlah;
            $penjualanHarian->save();
        } else {
            // Jika BELUM ADA, baru kita buat baris baru
            Penjualan::create([
                'obat_id' => $obat->id,
                'tanggal' => $request->tanggal,
                'jumlah' => $request->jumlah
            ]);
        }

        return back()->with('success', 'Transaksi berhasil dicatat dan diakumulasi ke penjualan harian.');
    }

    // Fungsi untuk mengimpor data CSV sekaligus
    public function importCsv(Request $request)
    {
        $request->validate([
            'file_csv' => 'required|file|mimes:csv,txt|max:2048'
        ]);

        $file = $request->file('file_csv');
        $handle = fopen($file->getPathname(), "r");

        // Lewati header (tanggal, nama_obat, jumlah)
        fgetcsv($handle, 1000, ",");

        $berhasil = 0;
        $gagal = 0;

        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            if (isset($data[0]) && isset($data[1]) && isset($data[2])) {

                $tanggal = trim($data[0]);
                $nama_obat = trim($data[1]);
                $jumlahBaru = (int) trim($data[2]);

                // 1. Cari ID Obat berdasarkan Nama
                $obat = \App\Models\Obat::where('nama_obat', $nama_obat)->first();

                if ($obat) {
                    // 2. LOGIKA AGREGASI: Cek apakah sudah ada data di tanggal tersebut
                    $penjualanEksis = \App\Models\Penjualan::where('obat_id', $obat->id)
                        ->where('tanggal', $tanggal)
                        ->first();

                    if ($penjualanEksis) {
                        // Jika sudah ada, tambahkan jumlahnya (Akumulasi)
                        $penjualanEksis->jumlah += $jumlahBaru;
                        $penjualanEksis->save();
                    } else {
                        // Jika belum ada, buat baris baru
                        \App\Models\Penjualan::create([
                            'obat_id' => $obat->id,
                            'tanggal' => $tanggal,
                            'jumlah' => $jumlahBaru
                        ]);
                    }
                    $berhasil++;
                } else {
                    $gagal++;
                }
            }
        }

        fclose($handle);

        $pesan = "Proses selesai! $berhasil baris data diproses dengan sistem agregasi harian.";
        if ($gagal > 0) {
            $pesan .= " Ada $gagal data yang dilewati karena nama obat tidak terdaftar.";
        }

        return back()->with('success', $pesan);
    }
}

<?php

namespace App\Services;

use App\Models\Penjualan;
use Carbon\Carbon;

class DataReferenceDate
{
    /**
     * Mengembalikan tanggal transaksi penjualan terbaru sebagai acuan sistem.
     * Jika belum ada penjualan, gunakan tanggal aktual agar aplikasi baru tetap dapat dipakai.
     */
    public function get()
    {
        $tanggalTerakhir = Penjualan::max('tanggal');

        return $tanggalTerakhir
            ? Carbon::parse($tanggalTerakhir)->startOfDay()
            : Carbon::today();
    }
}

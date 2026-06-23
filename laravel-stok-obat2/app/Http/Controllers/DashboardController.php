<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Penjualan;
use App\Models\LogPrediksi;
use App\Services\DataReferenceDate;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private $dataReferenceDate;

    public function __construct(DataReferenceDate $dataReferenceDate)
    {
        $this->dataReferenceDate = $dataReferenceDate;
    }

    public function index()
    {
        $today = $this->dataReferenceDate->get();

        // 1. Menghitung KPI Cards
        $totalPenjualanHariIni = Penjualan::where('tanggal', $today->format('Y-m-d'))->sum('jumlah');
        $obatKritis = Obat::where('stok_sekarang', '<', 10)->count();
        $totalObat = Obat::count();
        $prediksiTerkunci = LogPrediksi::count();

        // 2. Daftar Obat Kritis untuk Quick Action
        $daftarObatKritis = Obat::where('stok_sekarang', '<', 10)->take(5)->get();

        // 3. Aktivitas Terbaru
        $penjualanTerbaru = Penjualan::with('obat')->orderBy('tanggal', 'desc')->take(5)->get();
        $logAI = LogPrediksi::with('obat')->orderBy('created_at', 'desc')->take(5)->get();

        return view('dashboard', compact(
            'totalPenjualanHariIni',
            'obatKritis',
            'totalObat',
            'prediksiTerkunci',
            'daftarObatKritis',
            'penjualanTerbaru',
            'logAI',
            'today'
        ));
    }

    // Endpoint API untuk Grafik ala Crypto (Dinamis)
    public function chartData(Request $request)
    {
        $filter = $request->get('filter', '7D');
        $today = $this->dataReferenceDate->get();
        $data = [];
        $labels = [];

        if ($filter == '7D') {
            for ($i = 6; $i >= 0; $i--) {
                $date = $today->copy()->subDays($i);
                $labels[] = $date->format('d M');
                $data[] = (int) Penjualan::where('tanggal', $date->format('Y-m-d'))->sum('jumlah');
            }
        } elseif ($filter == '7M') {
            for ($i = 6; $i >= 0; $i--) {
                $date = $today->copy()->subMonths($i);
                $labels[] = $date->format('M Y');
                $data[] = (int) Penjualan::whereMonth('tanggal', $date->month)
                    ->whereYear('tanggal', $date->year)
                    ->sum('jumlah');
            }
        } elseif ($filter == '7Y') {
            for ($i = 6; $i >= 0; $i--) {
                $date = $today->copy()->subYears($i);
                $labels[] = $date->format('Y');
                $data[] = (int) Penjualan::whereYear('tanggal', $date->year)->sum('jumlah');
            }
        }

        return response()->json(['labels' => $labels, 'data' => $data]);
    }
}

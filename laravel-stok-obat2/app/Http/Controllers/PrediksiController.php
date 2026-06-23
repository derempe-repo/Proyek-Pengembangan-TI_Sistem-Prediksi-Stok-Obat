<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\LogPrediksi;
use App\Models\Penjualan;
use App\Services\DataReferenceDate;
use Illuminate\Http\Request;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class PrediksiController extends Controller
{
    private $dataReferenceDate;

    public function __construct(DataReferenceDate $dataReferenceDate)
    {
        $this->dataReferenceDate = $dataReferenceDate;
    }

    public function prediksiStok($id)
    {
        // Ambil data obat berdasarkan ID
        $obat = Obat::findOrFail($id);

        // 1. Gunakan transaksi penjualan terakhir sebagai acuan prediksi.
        // Setelah CSV diimpor, prediksi otomatis dimulai pada hari berikutnya.
        $hariIni = $this->dataReferenceDate->get();

        // Tanggal mulai prediksi adalah besoknya
        $startDate = $hariIni->copy()->addDay()->format('Y-m-d');

        // 2. Ambil riwayat 7 hari TERAKHIR
        $history = [];
        $historyLengkap = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = $hariIni->copy()->subDays($i)->format('Y-m-d');

            $penjualan = Penjualan::where('obat_id', $obat->id)
                ->where('tanggal', $date)
                ->sum('jumlah');

            $history[] = (int) $penjualan;

            $historyLengkap[] = [
                'tanggal' => $date,
                'aktual' => (int) $penjualan
            ];
        }

        // 3. Eksekusi Python
        $pythonScript = storage_path('app/ml/predict_all.py');
        $historyJson = json_encode($history);

        // Gunakan Absolute Path Python kamu di sini
        $jalurPython = 'C:\\Users\\ASUS\\AppData\\Local\\Programs\\Python\\Python312\\python.exe';

        $process = new Process(
            [$jalurPython, $pythonScript, $obat->nama_obat, $startDate, $historyJson],
            null,
            [
                'SystemRoot' => getenv('SystemRoot') ?: 'C:\\Windows',
                'PATH' => getenv('PATH')
            ]
        );
        $process->run();

        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        $output = $process->getOutput();
        $hasilPrediksi = json_decode($output, true);

        $hasilPrediksi['historis'] = $historyLengkap;

        return response()->json($hasilPrediksi);
    }

    /**
     * Simpan / kunci hasil prediksi ke tabel log_prediksi.
     *
     * Menggunakan updateOrCreate sebagai proteksi ganda sehingga
     * meskipun request terduplikasi, tidak akan ada baris ganda di database.
     */
    public function simpanLog(Request $request)
    {
        $request->validate([
            'obat_id' => 'required|exists:obat,id',
            'tanggal_prediksi' => 'required|date',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'required|date',
            'total_prediksi' => 'required|integer',
        ]);

        LogPrediksi::updateOrCreate(
            // Kunci unik: hanya obat_id saja.
            // Satu obat hanya boleh punya SATU log aktif.
            // Jika sudah ada, record lama di-update — tidak pernah duplikat.
            ['obat_id' => $request->obat_id],
            [
                'tanggal_prediksi' => $request->tanggal_prediksi,
                'periode_mulai' => $request->periode_mulai,
                'periode_selesai' => $request->periode_selesai,
                'total_prediksi' => $request->total_prediksi,
            ]
        );

        return response()->json(['status' => 'success']);
    }

    /**
     * Buka kunci: hapus SEMUA log prediksi milik obat ini.
     *
     * Filter hanya berdasarkan obat_id — tanpa filter tanggal —
     * agar tidak ada log lama yang tersisa dan menyebabkan
     * state tombol di frontend tidak sinkron dengan database.
     */
    public function hapusLog(Request $request)
    {
        $request->validate([
            'obat_id' => 'required|exists:obat,id',
        ]);

        LogPrediksi::where('obat_id', $request->obat_id)->delete();

        return response()->json(['status' => 'success']);
    }
}

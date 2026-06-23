<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Obat;
use App\Models\Penjualan;
use Illuminate\Support\Facades\File;

class ImportCsvSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan path file CSV sudah benar
        $csvFile = storage_path('app/penjualan_apotek_2024_2025_realistis.csv');

        if (!File::exists($csvFile)) {
            $this->command->error("File CSV tidak ditemukan di storage/app/ !");
            return;
        }

        // Membaca file CSV
        $file = fopen($csvFile, 'r');
        $header = fgetcsv($file); // Melewati baris pertama (header)

        $this->command->info("Mulai mengimpor data CSV...");

        while (($data = fgetcsv($file)) !== FALSE) {
            $tanggal = $data[0];
            $namaObat = $data[1];
            $jumlah = (int) $data[2];

            // 1. Cek apakah obat sudah ada di tabel 'obat', jika belum buat baru
            $obat = Obat::firstOrCreate(
                ['nama_obat' => $namaObat],
                ['stok_sekarang' => 0, 'satuan' => 'Pcs'] // Default nilai
            );

            // 2. Masukkan data ke tabel 'penjualan'
            Penjualan::create([
                'obat_id' => $obat->id,
                'tanggal' => $tanggal,
                'jumlah' => $jumlah
            ]);
        }

        fclose($file);
        $this->command->info("Data penjualan berhasil diimpor!");
    }
}
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLogPrediksisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('log_prediksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('obat_id')->constrained('obat')->onDelete('cascade');
            $table->date('tanggal_prediksi'); // Kapan user memencet tombol
            $table->date('periode_mulai');    // Prediksi untuk tanggal berapa (awal)
            $table->date('periode_selesai');  // Prediksi untuk tanggal berapa (akhir)
            $table->integer('total_prediksi'); // Angka total hasil AI
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('log_prediksis');
    }
}

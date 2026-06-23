<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    use HasFactory;
    protected $table = 'pembelian';
    protected $fillable = ['obat_id', 'supplier_id', 'tanggal', 'jumlah'];

    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
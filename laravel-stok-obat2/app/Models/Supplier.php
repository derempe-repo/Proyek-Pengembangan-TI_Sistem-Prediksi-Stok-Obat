<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;
    protected $table = 'supplier';
    protected $fillable = ['nama_supplier', 'kontak', 'alamat'];

    // Satu supplier bisa memiliki banyak riwayat pembelian
    public function pembelian()
    {
        return $this->hasMany(Pembelian::class);
    }
}
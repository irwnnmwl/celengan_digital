<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tabungan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_tabungan',
        'target',
        'terkumpul',
        'target_tanggal',
        'catatan'
    ];

    // Method untuk menghitung progress (fitur unik)
    public function getProgressAttribute(): float
    {
        if ($this->target <= 0) {
            return 0;
        }
        return round(($this->terkumpul / $this->target) * 100, 2);
    }

    // Method untuk menentukan warna progress bar
    public function getWarnaProgressAttribute(): string
    {
        $progress = $this->progress;
        if ($progress >= 80) return 'success';  // Hijau
        if ($progress >= 50) return 'warning';  // Kuning
        return 'danger';                        // Merah
    }
    // Relasi ke Transaksi
    public function transaksis()
    {
    return $this->hasMany(Transaksi::class);
    }
}
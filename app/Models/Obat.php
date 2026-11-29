<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Obat extends Model
{
    use HasFactory;

    protected $table = 'obats';

    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'jenis_obat',
        'stok',
        'satuan',
        'tanggal_kadaluarsa',
        'deskripsi',
        'indikasi',
        'gambar',
    ];

    protected $casts = [
        'tanggal_kadaluarsa' => 'date',
        'stok' => 'integer',
    ];

    /**
     * Relasi ke model Kunjungan (1 Obat dapat diberikan pada banyak Kunjungan)
     */
    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'obat_id');
    }

    /**
     * Accessor URL Gambar
     */
    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar && Storage::disk('public')->exists($this->gambar)) {
            return asset('storage/' . $this->gambar);
        }
        return asset('images/default-medicine.svg');
    }

    /**
     * Status stok obat
     */
    public function getStatusStokAttribute(): string
    {
        if ($this->stok <= 0) {
            return 'Habis';
        }
        if ($this->stok <= 5) {
            return 'Menipis';
        }
        return 'Tersedia';
    }

    /**
     * Cek apakah sudah kadaluarsa
     */
    public function getIsExpiredAttribute(): bool
    {
        return $this->tanggal_kadaluarsa && $this->tanggal_kadaluarsa->isPast();
    }
}

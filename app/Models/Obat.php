<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Obat extends Model
{
    use HasFactory;

    protected $table = 'obat';

    protected $fillable = [
        'nama_obat',
        'kategori',
        'jumlah_stok',
        'satuan',
        'tanggal_kadaluarsa',
        'gambar',
    ];

    protected $casts = [
        'tanggal_kadaluarsa' => 'date',
        'jumlah_stok' => 'integer',
    ];

    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'obat_id');
    }

    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar) {
            if (str_starts_with($this->gambar, 'data:image/')) {
                return $this->gambar;
            }

            if (Storage::disk('public')->exists($this->gambar)) {
                return asset('storage/'.$this->gambar);
            }
        }

        return asset('images/default-medicine.svg');
    }

    public function getStatusStokAttribute(): string
    {
        if ($this->jumlah_stok <= 0) {
            return 'Habis';
        }
        if ($this->jumlah_stok <= 5) {
            return 'Menipis';
        }

        return 'Tersedia';
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->tanggal_kadaluarsa && $this->tanggal_kadaluarsa->isPast();
    }
}

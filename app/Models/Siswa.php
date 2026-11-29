<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswas';

    protected $fillable = [
        'nis',
        'nama',
        'jenis_kelamin',
        'kelas',
        'jurusan',
        'tanggal_lahir',
        'no_telepon',
        'golongan_darah',
        'alergi',
        'alamat',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    /**
     * Relasi ke model Kunjungan (1 Siswa memiliki banyak Kunjungan)
     */
    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'siswa_id');
    }
}

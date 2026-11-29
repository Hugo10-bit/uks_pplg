<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kunjungan extends Model
{
    use HasFactory;

    protected $table = 'kunjungans';

    protected $fillable = [
        'siswa_id',
        'obat_id',
        'user_id',
        'tanggal_kunjungan',
        'keluhan',
        'diagnosa',
        'tindakan',
        'jumlah_obat',
        'keterangan_dosis',
        'status',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'datetime',
        'jumlah_obat' => 'integer',
    ];

    /**
     * Relasi ke Siswa
     */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    /**
     * Relasi ke Obat
     */
    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }

    /**
     * Relasi ke Petugas (User)
     */
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

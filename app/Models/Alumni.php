<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasFactory;

    protected $table = 'alumni';

    protected $fillable = [
        'user_id',
        'nis',
        'nisn',
        'nama',
        'jk',
        'kelas_id',
        'konke_id',
        'angkatan',
        'tahun_lulus',
        'no_hp',
        'email',
        'alamat',
        'status',
        'nama_instansi',
        'posisi',
        'keterangan',
        'foto',
    ];

    /**
     * Relasi ke User (opsional jika alumni memiliki akun user)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Kelas terakhir alumni
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Relasi ke Konsentrasi Keahlian (Konke)
     */
    public function konke()
    {
        return $this->belongsTo(Konke::class, 'konke_id');
    }
}

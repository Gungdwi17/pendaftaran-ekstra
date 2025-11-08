<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendaftarEkstra extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama',
        'kelas',
        'ekstrakurikuler',
        'alasan',
        'status',
        'catatan_guru'
    ];

    /**
     * Relasi: Pendaftaran dimiliki oleh User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope untuk mendapatkan pendaftaran yang pending
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope untuk mendapatkan pendaftaran yang terverifikasi
     */
    public function scopeTerverifikasi($query)
    {
        return $query->where('status', 'terverifikasi');
    }

    /**
     * Scope untuk mendapatkan pendaftaran yang ditolak
     */
    public function scopeDitolak($query)
    {
        return $query->where('status', 'ditolak');
    }
}

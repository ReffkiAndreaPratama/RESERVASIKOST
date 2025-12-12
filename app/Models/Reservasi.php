<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    use HasFactory;

    protected $table = 'reservasi';

    protected $fillable = [
        'user_id',
        'kamar_id',
        'tanggal_reservasi',
        'status_reservasi',
    ];

    // ✨ Tambahkan casting
    protected $casts = [
        'tanggal_reservasi' => 'datetime',
    ];

    // Relasi ke model User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke model Kamar
   public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }
}

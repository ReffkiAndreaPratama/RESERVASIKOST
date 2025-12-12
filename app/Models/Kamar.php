<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    use HasFactory;

    // TABELNYA bernama 'kamar', bukan 'kamars'
    protected $table = 'kamar';

    protected $fillable = [
    'nama_kamar',
    'harga',
    'fasilitas',   // tambahkan ini
    'kapasitas',   // tambahkan ini
    'keterangan',  // tambahkan ini
    'status',
];

}

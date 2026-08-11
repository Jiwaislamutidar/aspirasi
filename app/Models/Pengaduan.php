<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    // Kolom yang diizinkan untuk diisi data secara langsung
    protected $fillable = [
        'judul',
        'kategori',
        'lokasi',
        'deskripsi',
        'foto',
        'is_anonim',
        'status',
    ];
}
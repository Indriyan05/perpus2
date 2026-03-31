<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
  protected $fillable = [
    'judul',
    'penulis',
    'penerbit',
    'tahun', // sebelumnya tahun_terbit
    'stok',
    'kategori_id',
    'cover'
];

    // Relasi ke Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; // Pastikan ini ada

class Surah extends Model
{
    use HasFactory;

    // Nama tabel di database (karena Anda menamainya 'surah', bukan 'surahs')
    protected $table = 'surah';

    protected $fillable = ['nama_surah', 'jumlah_ayat'];

    public function tahfidz()
    {
        return $this->hasMany(Tahfidz::class, 'surah_id');
    }
}

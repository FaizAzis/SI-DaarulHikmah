<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Santri extends Model
{
    protected $table = 'santris';
    protected $fillable = [
        'namaLengkap', 'kelas', 'angkatan', 'nis', 'jenisKelamin',
        'tempatLahir', 'tanggalLahir', 'alamat', 'statusSantri', 'tahunMasuk', 'user_id'
    ];

    public function waliSantri()
    {
        // Relasi ke tabel users
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tahfidzs()
    {
        return $this->hasMany(Tahfidz::class, 'santris_id');
    }

}


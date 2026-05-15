<?php

namespace App\Models;

use App\Models\Surah;
use Illuminate\Database\Eloquent\Model;

class Tahfidz extends Model
{
    protected $table = 'tahfidz';

    protected $fillable = [
        'santris_id',
        'tanggal',
        'surah_id',
        'ayat_mulai',
        'ayat_akhir',
        'predikat',
        'tipe_setoran',
        'catatan',
        'input_by',
    ];


    public function santri()
    {
        return $this->belongsTo(Santri::class, 'santris_id');
    }

    public function surah()
    {
        return $this->belongsTo(Surah::class, 'surah_id');
    }

    public function penginput()
    {
        return $this->belongsTo(User::class, 'input_by');
    }

}

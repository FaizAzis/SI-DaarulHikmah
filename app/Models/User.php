<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'santri_id', // WAJIB TAMBAHKAN INI agar bisa di-update
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi ke Santri
     * Pastikan nama kolom 'santri_id' sesuai dengan yang ada di database
     */
    // app/Models/User.php
    public function santri() // Pastikan nama method ini tunggal
    {
        // Gunakan 'santri_id' sebagai foreign key yang konsisten
        return $this->belongsTo(Santri::class, 'santris_id');
    }

}

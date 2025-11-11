<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Ini kunci sukses — WAJIB ADA
    protected $table = 'user';
    protected $primaryKey = 'iduser';
    public $timestamps = false;

    // Field harus sesuai dengan tabel mu
    protected $fillable = [
        'nama',      // <-- bukan "name", sesuai field di database!
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * Jika perlu relasi ke Pemilik
     */
    public function pemilik()
    {
        return $this->hasOne(Pemilik::class, 'iduser', 'iduser');
    }
}

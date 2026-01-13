<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pelanggan extends Authenticatable
{
    use Notifiable;

    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';

    public $timestamps = false; // Ini WAJIB ADA

    protected $fillable = [
        'nama_pelanggan', 'email', 'no_hp', 'password',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];
}

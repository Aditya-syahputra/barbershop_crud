<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';
    protected $primaryKey = 'id_pemesanan';
    protected $fillable = [
        'id_pelanggan',
        'id_layanan',
        'id_tukang',
        'tanggal_pesan',
        'jam_pesan',
        'status',
        'bukti_pembayaran'
    ];
    public $timestamps = false;

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'id_layanan');
    }

    public function tukang()
    {
        return $this->belongsTo(TukangPangkas::class, 'id_tukang');
    }
}
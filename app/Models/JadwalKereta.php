<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKereta extends Model
{
    protected $fillable = [
        'id_jadwal',
        'gambar',
        'nama_kereta',
        'stasiun_awal',
        'stasiun_tujuan',
        'harga',
        'waktu_keberangkatan',
        'waktu_kedatangan',
    ];

    protected $casts = [
        'harga' => 'integer',
        'waktu_keberangkatan' => 'datetime',
        'waktu_kedatangan' => 'datetime',
    ];
}
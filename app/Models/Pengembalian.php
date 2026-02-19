<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    use HasFactory;

    protected $fillable =[
        'id_kostum',
        'jenis_kostum',
        'namaPeminjam',
        'email',
        'jenis_pengiriman',
        'status_kostum',
        'bukti_kostum',
    ];
}

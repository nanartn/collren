<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Costumes extends Model
{
    use HasFactory;
    protected $fillable =[
        'namaKostum',
        'size',
        'deskripsi',
        'hargaKostum',
        'stokAwal',
        'stokAkhir',
        'foto',
    ];
    protected $casts = [
        'size' => 'json',
    ];
}

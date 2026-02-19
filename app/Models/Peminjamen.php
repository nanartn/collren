<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjamen extends Model
{
    use HasFactory;

    protected $table = 'Peminjamen';
    protected $fillable =[
        'id_kostum',
        'namaPeminjam',
        'email',
        'tlp',
        'size',
        'alamat',
        'struk',
    ];
    protected $casts = [
        'size' => 'json',
    ];
}

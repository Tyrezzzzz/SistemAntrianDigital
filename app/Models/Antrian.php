<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    use HasFactory;

    protected $table = 'antrian';

    protected $primaryKey = 'antrian_id';

    public $timestamps = false;

    // Tambahkan kolom baru ke fillable agar bisa diisi menggunakan create()
    protected $fillable = [
        'antrian_id',
        'nomor_antrian', // Kolom baru
        'status',        // Kolom baru
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    // Opsional: Definisikan nama tabel jika tidak menggunakan plural default 'suppliers'
    protected $table = 'suppliers'; 

    // Field/kolom apa saja yang diizinkan untuk diisi data
    protected $fillable = [
        'name',
        'telp',
        'address',
    ];
}
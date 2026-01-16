<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    
    // Ini kuncinya: membolehkan semua kolom di gambar kamu diisi
    protected $guarded = []; 
}
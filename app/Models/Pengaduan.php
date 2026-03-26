<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $fillable = [
        'nama', 
        'unit_lapor', 
        'detail_laporan', 
        'foto', 
        'status'
    ];
}

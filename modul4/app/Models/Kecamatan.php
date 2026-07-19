<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    use HasFactory;

    protected $table = 'kecamatan';

    protected $fillable = ['nama', 'kota_id'];

    // Relasi many-to-one ke Kota
    public function kota()
    {
        return $this->belongsTo(Kota::class, 'kota_id');
    }

    // Relasi one-to-many ke Kelurahan
    public function kelurahan()
    {
        return $this->hasMany(Kelurahan::class, 'kecamatan_id');
    }
}
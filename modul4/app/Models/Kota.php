<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kota extends Model
{
    use HasFactory;

    protected $table = 'kota';

    protected $fillable = ['nama', 'provinsi_id'];

    // Relasi many-to-one ke Provinsi
    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class, 'provinsi_id');
    }

    // Relasi one-to-many ke Kecamatan
    public function kecamatan()
    {
        return $this->hasMany(Kecamatan::class, 'kota_id');
    }
}
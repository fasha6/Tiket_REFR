<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    protected $fillable = ['judul','genre','durasi_menit','rating_usia','sinopsis','poster','status_film'];
    public function schedules(){ return $this->hasMany(Schedule::class, 'id_film'); }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Studio extends Model
{
    protected $fillable = ['nama_studio','kapasitas','status_studio'];
    public function schedules(){ return $this->hasMany(Schedule::class, 'id_studio'); }
    public function seats(){ return $this->hasMany(Seat::class, 'id_studio'); }
}

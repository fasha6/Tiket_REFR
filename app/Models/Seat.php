<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    protected $fillable = ['id_studio','kode_kursi','baris','nomor','status_kursi'];
    public function studio(){ return $this->belongsTo(Studio::class, 'id_studio'); }
    public function bookingDetails(){ return $this->hasMany(BookingDetail::class, 'id_kursi'); }
}

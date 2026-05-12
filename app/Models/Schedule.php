<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = ['id_film','id_studio','tanggal_tayang','jam_mulai','jam_selesai','harga_tiket','status_jadwal'];
    public function film(){ return $this->belongsTo(Film::class, 'id_film'); }
    public function studio(){ return $this->belongsTo(Studio::class, 'id_studio'); }
    public function bookings(){ return $this->hasMany(Booking::class, 'id_jadwal'); }
}

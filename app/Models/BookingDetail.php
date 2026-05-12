<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingDetail extends Model
{
    protected $fillable = ['id_booking','id_kursi','harga'];
    public function booking(){ return $this->belongsTo(Booking::class, 'id_booking'); }
    public function seat(){ return $this->belongsTo(Seat::class, 'id_kursi'); }
}

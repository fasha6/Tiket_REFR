<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = ['kode_tiket','id_booking','qr_code','status_tiket','checkin_at','checkin_by'];
    public function booking(){ return $this->belongsTo(Booking::class, 'id_booking'); }
    public function officer(){ return $this->belongsTo(User::class, 'checkin_by'); }
}

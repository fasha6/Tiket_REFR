<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['kode_booking','id_user','id_jadwal','tanggal_booking','total_bayar','status_booking','status_pembayaran'];
    public function user(){ return $this->belongsTo(User::class, 'id_user'); }
    public function schedule(){ return $this->belongsTo(Schedule::class, 'id_jadwal'); }
    public function details(){ return $this->hasMany(BookingDetail::class, 'id_booking'); }
    public function payment(){ return $this->hasOne(Payment::class, 'id_booking'); }
    public function ticket(){ return $this->hasOne(Ticket::class, 'id_booking'); }
    public function cancelRequests(){ return $this->hasMany(CancelRequest::class, 'id_booking'); }
    public function rescheduleRequests(){ return $this->hasMany(RescheduleRequest::class, 'id_booking'); }
}

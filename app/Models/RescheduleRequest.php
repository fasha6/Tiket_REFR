<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RescheduleRequest extends Model
{
    protected $fillable = ['id_booking','id_jadwal_baru','alasan','status_pengajuan','approved_by'];
    public function booking(){ return $this->belongsTo(Booking::class, 'id_booking'); }
    public function newSchedule(){ return $this->belongsTo(Schedule::class, 'id_jadwal_baru'); }
}

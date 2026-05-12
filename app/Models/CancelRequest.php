<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CancelRequest extends Model
{
    protected $fillable = ['id_booking','alasan','status_pengajuan','approved_by'];
    public function booking(){ return $this->belongsTo(Booking::class, 'id_booking'); }
    public function approver(){ return $this->belongsTo(User::class, 'approved_by'); }
}

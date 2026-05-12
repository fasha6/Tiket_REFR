<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['id_booking','id_metode','bukti_pembayaran','catatan_pembeli','catatan_verifikasi','tanggal_upload','verified_by','status_pembayaran'];
    public function booking(){ return $this->belongsTo(Booking::class, 'id_booking'); }
    public function method(){ return $this->belongsTo(PaymentMethod::class, 'id_metode'); }
    public function verifier(){ return $this->belongsTo(User::class, 'verified_by'); }
}

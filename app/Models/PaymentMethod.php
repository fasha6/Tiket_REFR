<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = ['nama_metode','nomor_tujuan','atas_nama','status_metode'];
    public function payments(){ return $this->hasMany(Payment::class, 'id_metode'); }
}

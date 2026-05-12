<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = ['id_user','judul','pesan','status_baca'];
    public function user(){ return $this->belongsTo(User::class, 'id_user'); }
}

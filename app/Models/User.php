<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['id_role','nama_lengkap','email','no_hp','password','status_user'];
    protected $hidden = ['password','remember_token'];
    public function role(){ return $this->belongsTo(Role::class, 'id_role'); }
    public function bookings(){ return $this->hasMany(Booking::class, 'id_user'); }
}

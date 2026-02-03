<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    //
    protected $fillable=['name','email','password','role','avatar','phone'];
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}

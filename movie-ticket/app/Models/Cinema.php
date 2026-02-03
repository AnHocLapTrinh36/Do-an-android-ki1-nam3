<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cinema extends Model
{
    //
    protected $fillable=['name','address','city','phone','image'];
    public function showtimes()
    {
        return $this->hasMany(Showtime::class);
    }
}

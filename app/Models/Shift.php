<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $fillable = ['restaurant_id', 'name', 'start_time', 'end_time'];

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function attendances()
    {
        return $this->hasMany(StaffAttendance::class);
    }
}
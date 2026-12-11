<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = ['restaurant_id', 'title', 'category', 'amount', 'date'];

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
}
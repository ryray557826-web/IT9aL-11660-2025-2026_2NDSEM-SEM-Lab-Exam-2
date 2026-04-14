<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
protected $fillable = ['user_id', 'rice_id', 'quantity', 'total_price', 'status'];

public function rice() {
    return $this->belongsTo(Rice::class);
}

public function user() {
    return $this->belongsTo(User::class);
}}

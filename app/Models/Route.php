<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model {
    protected $fillable = ['start_point', 'end_point', 'distance', 'price']; // VD: Hà Nội, Hải Phòng, 120km, 200000
}

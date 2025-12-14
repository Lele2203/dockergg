<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bus extends Model {
    protected $fillable = ['license_plate', 'name', 'total_seats', 'type']; // VD: 29H-12345, Xe Limousine, 30, Giường nằm
}

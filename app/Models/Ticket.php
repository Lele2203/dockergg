<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model {
    protected $fillable = ['schedule_id', 'customer_name', 'phone', 'seat_number', 'status']; // status: pending/paid
}
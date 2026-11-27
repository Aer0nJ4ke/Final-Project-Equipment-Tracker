<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
    {
    protected $fillable = [
        'equipment_code',
        'name',
        'category',
        'authority_level',
        'total_quantity',
        'available_quantity',
    ];
}

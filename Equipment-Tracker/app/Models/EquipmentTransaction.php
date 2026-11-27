<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentTransaction extends Model
{
    protected $table = 'equipment_transactions';

    protected $fillable = [
        'employee_id',
        'equipment_id',
        'employee_name',
        'employee_number',
        'equipment_name',
        'equipment_code',
        'quantity',
        'checked_out_at',
        'returned_at',
        'status',
    ];

    protected $casts = [
        'checked_out_at' => 'datetime',
        'returned_at' => 'datetime',
    ];
}

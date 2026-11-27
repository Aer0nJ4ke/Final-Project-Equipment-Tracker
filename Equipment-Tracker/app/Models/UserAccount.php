<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class UserAccount extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'user_acount';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'employee_id',
        'department',
        'position',
        'contact_number',
        'authority_level',
        'qr_code',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
   protected static function booted(): void
    {
        static::creating(function ($user) {

            if (empty($user->employee_id)) {

                $prefix = $user->role === 'admin' ? 'ADM' : 'EMP';

                $existingIds = self::where('role', $user->role)
                    ->pluck('employee_id')
                    ->toArray();

                $number = 1;

                while (in_array($prefix . '-' . str_pad($number, 4, '0', STR_PAD_LEFT), $existingIds)) {
                    $number++;
                }

                $user->employee_id = $prefix . '-' . str_pad(
                    $number,
                    4,
                    '0',
                    STR_PAD_LEFT
                );
            }

        });
    }
}
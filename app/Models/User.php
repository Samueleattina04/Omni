<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Campi assegnabili in massa
    protected $fillable = [
        'first_name', 'last_name', 'email', 'password', 'status', 'is_admin',
    ];

    // Campi da non mostrare mai in array/json
    protected $hidden = [
        'password', 'remember_token',
    ];
}

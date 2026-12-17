<?php

namespace App\Models;

use CodeIgniter\Model;

class User extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'id',
        'username',
        'email',
        'full_name',
        'status',
        'registration_token',
        'password_reset_token',
        'password_reset_expires_at',
    ];

    protected $useTimestamps = true;
}

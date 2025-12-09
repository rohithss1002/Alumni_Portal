<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasFactory;

    // Prevent Eloquent from pluralizing "Alumni" -> "alumnis"
    protected $table = 'alumni';

    protected $fillable = [
        'institution_id',
        'department_id',
        'name',
        'email',
        'phone',
        'batch',
        'roll_no',
        'status',
        'user_id',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Userdata extends Model
{
    protected $table = 'userdata';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
    ];
}

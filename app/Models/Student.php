<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    //JJJK: Protection
    protected $fillable = [
    'name',
    'email',
    'course',
    ];
}

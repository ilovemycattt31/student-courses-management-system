<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';
    protected $primaryKey = 'id'; // or 'sid' if that’s your PK
    public $timestamps = false;

    //Only allow these fields to be mass assigned
    protected $fillable = ['name', 'email', 'phone'];
}

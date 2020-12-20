<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genders extends Model
{
    protected $table = 'genders';

    public $timestamps = false;

    protected $fillable = [
        'name'
    ];
}

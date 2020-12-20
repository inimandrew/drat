<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OptionMessages extends Model
{
    protected $table = 'option_messages';
    public $timestamps = false;

    public $fillable = [
        'option_id','message'
    ];
}

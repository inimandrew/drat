<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Results extends Model
{
    protected $table = 'results';
    public $timestamps = false;
    protected $fillable = [
        'user_id','question_id','option_id'
    ];

    public function option(){
        return $this->belongsTo(Options::class,'option_id');
    }
}

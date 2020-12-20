<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Options extends Model
{
    protected $table = 'options';
    public $timestamps = false;

    public $fillable = [
        'question_id','score','option'
    ];

    public function message(){
        return $this->hasOne(OptionMessages::class,'option_id');
    }

    public function question(){
        return $this->belongsTo(Questions::class);
    }

    public function sequence(){
        return $this->hasOne(QuestionSequences::class,'option_id','id');
    }
}

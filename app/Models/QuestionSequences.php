<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionSequences extends Model
{
    protected $table = "question_sequences";
    public $timestamps = false;
    protected $fillable = [
        'previous_question_id','option_id','next_question_id'
    ];

    public function next_question(){
        return $this->hasOne(Questions::class,'id','next_question_id');
    }
}

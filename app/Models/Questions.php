<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Questions extends Model
{
    protected $table = 'questions';
    public $timestamps = false;

    public $fillable = [
        'question','question_type_id','category_id'
    ];

    public function option(){
        return $this->hasMany(Options::class,'question_id','id');
    }

    public function question_type(){
        return $this->belongsTo(QuestionTypes::class,'question_type_id');
    }

    public function sequence(){
        return $this->hasMany(QuestionSequences::class,'previous_question_id','id');
    }

    public function next_question(){
        return $this->hasMany(QuestionSequences::class,'next_question_id','id');
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }
}

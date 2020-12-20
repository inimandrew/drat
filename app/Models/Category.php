<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = "categories";
    protected $fillable = [
        'name','active','default'
    ];

    public function questions(){
        return $this->hasMany(Questions::class,'category_id','id');
    }
}

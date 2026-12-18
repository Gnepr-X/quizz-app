<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model {
    protected $fillable = ['quiz_id','title'];
    public function quiz() { return $this->belongsTo(Quiz::class); }
    public function questions() { return $this->hasMany(Question::class); }
}

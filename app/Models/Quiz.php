<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model {
    protected $fillable = ['title','description','role_id','duration','is_active','thank_you_message'];
    public function role() { return $this->belongsTo(Role::class); }
    public function categories() { return $this->hasMany(Category::class); }
    public function questions() { return $this->hasManyThrough(Question::class, Category::class); }
    public function attempts() { return $this->hasMany(Attempt::class); }
}

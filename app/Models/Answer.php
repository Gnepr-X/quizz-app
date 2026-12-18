<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;

    protected $fillable = [
        'attempt_id',
        'question_id',
        'option_id',
        'is_correct',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    /**
     * La tentative à laquelle cette réponse appartient
     */
    public function attempt()
    {
        return $this->belongsTo(Attempt::class);
    }

    /**
     * La question concernée
     */
    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    /**
     * L'option choisie par le participant
     */
    public function option()
    {
        return $this->belongsTo(Option::class);
    }
}
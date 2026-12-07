<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model {
    protected $fillable = [
        'questionnaire_id',
        'question_text',
        'sort_order',
    ];

    public function questionnaire() {
        return $this->belongsTo(Questionnaire::class);
    }

    public function options() {
        return $this->hasMany(Option::class)->orderBy('sort_order');
    }

    public function answers() {
        return $this->hasMany(Answer::class);
    }
}

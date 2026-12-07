<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attempt extends Model {
    protected $fillable = [
        'user_id',
        'questionnaire_id',
        'status',
        'started_at',
        'submitted_at',
    ];

    protected function casts(): array {
        return [
            'started_at' => 'datetime',
            'submitted_at' => 'datetime',
        ];
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function questionnaire() {
        return $this->belongsTo(Questionnaire::class);
    }

    public function answers() {
        return $this->hasMany(Answer::class);
    }

    public function isSubmitted(): bool {
        return $this->status === 'submitted';
    }
}

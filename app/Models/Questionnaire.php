<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Questionnaire extends Model {
    protected $fillable = [
        'title',
        'description',
        'duration_minutes',
        'is_active',
    ];

    protected function casts(): array {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function questions() {
        return $this->hasMany(Question::class)->orderBy('sort_order');
    }

    public function attempts() {
        return $this->hasMany(Attempt::class);
    }
}

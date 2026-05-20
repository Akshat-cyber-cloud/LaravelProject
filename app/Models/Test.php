<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Test extends Model
{
    protected $fillable = [
        'title',
        'subject',
        'total_questions',
        'class_avg_time',
        'test_date',
    ];

    protected $casts = [
        'test_date' => 'datetime',
    ];

    public function results(): HasMany
    {
        return $this->hasMany(TestResult::class);
    }
}

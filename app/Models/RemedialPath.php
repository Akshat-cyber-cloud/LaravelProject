<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RemedialPath extends Model
{
    protected $fillable = [
        'user_id',
        'risk_score_at_generation',
        'learning_style',
        'path_data',
        'completed_steps',
    ];

    protected $casts = [
        'path_data' => 'array',
        'completed_steps' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

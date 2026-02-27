<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transcript extends Model
{
    use HasFactory;

    protected $fillable = [
        'call_id',
        'speaker_type',
        'audio_url',
        'text_content',
        'sentiment_score',
    ];

    protected $casts = [
        'sentiment_score' => 'float',
    ];

    public function call(): BelongsTo
    {
        return $this->belongsTo(Call::class);
    }
}

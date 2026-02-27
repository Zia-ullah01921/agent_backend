<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OutboundFollowup extends Model
{
    use HasFactory;

    protected $fillable = [
        'original_call_id',
        'status',
        'retry_count',
    ];

    public function call(): BelongsTo
    {
        return $this->belongsTo(Call::class, 'original_call_id');
    }
}

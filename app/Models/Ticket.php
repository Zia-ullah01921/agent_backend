<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'call_id',
        'triage_engine_id',
        'status',
        'priority',
        'category',
        'description',
        'assigned_agent_id',
    ];

    public function call(): BelongsTo
    {
        return $this->belongsTo(Call::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Caller extends Model
{
    use HasFactory;

    protected $fillable = [
        'phone_number',
        'name',
        'preferred_language',
        'last_location',
    ];

    public function calls(): HasMany
    {
        return $this->hasMany(Call::class);
    }
}

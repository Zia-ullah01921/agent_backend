<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceRoute extends Model
{
    use HasFactory;

    protected $fillable = [
        'area_name',
        'status',
        'scheduled_date',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
    ];
}

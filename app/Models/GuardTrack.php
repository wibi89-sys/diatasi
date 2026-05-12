<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuardTrack extends Model
{
    use HasFactory;

    protected $fillable = [
        'guard_id',
        'lat',
        'lng',
        'accuracy',
        'recorded_at',
    ];

    protected $casts = [
        'recorded_at' => 'datetime',
        'lat' => 'float',
        'lng' => 'float',
        'accuracy' => 'float',
    ];

    public function guard()
    {
        return $this->belongsTo(Guard::class);
    }
}

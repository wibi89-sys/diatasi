<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guard extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'avatar',
        'current_lat',
        'current_lng',
        'accuracy',
        'status',
        'last_seen_at',
        'upt_id',
    ];

    public function upt()
    {
        return $this->belongsTo(UPT::class, 'upt_id');
    }

    protected $casts = [
        'last_seen_at' => 'datetime',
        'current_lat' => 'float',
        'current_lng' => 'float',
        'accuracy' => 'float',
    ];

    public function tracks()
    {
        return $this->hasMany(GuardTrack::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PanicAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'lat',
        'lng',
        'status',
        'notes',
        'resolved_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

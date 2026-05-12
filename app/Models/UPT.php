<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UPT extends Model
{
    use HasFactory;

    protected $table = 'upts';

    protected $fillable = [
        'name',
        'code',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function guards()
    {
        return $this->hasMany(Guard::class);
    }
}

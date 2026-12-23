<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Researcher extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nidn',
        'expertise',
        'email',
        'photo',
        'bio',
    ];

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class);
    }
}

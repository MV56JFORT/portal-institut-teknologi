<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Publication extends Model
{
    use HasFactory;

    protected $fillable = [
        'researcher_id',
        'title',
        'slug',
        'type',
        'journal_name',
        'year',
        'doi_url',
        'abstract',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
        ];
    }

    public function researcher(): BelongsTo
    {
        return $this->belongsTo(Researcher::class);
    }
}

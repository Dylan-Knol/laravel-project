<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    protected $fillable = [
        'naam',
        'beschrijving',
        'taal',
        'niveau',
        'afgerond',
        'category_id'
    ];

    protected function casts(): array
    {
        return [
            'afgerond' => 'boolean'
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
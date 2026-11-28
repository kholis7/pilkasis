<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidate extends Model
{
    protected $fillable = ['number', 'chairman_name', 'vice_chairman_name', 'photo', 'vision', 'mission', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }
}

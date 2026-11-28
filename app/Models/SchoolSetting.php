<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSetting extends Model
{
    protected $fillable = ['school_name', 'logo'];

    public static function current(): self
    {
        return static::query()->firstOrCreate([], ['school_name' => 'Nama Sekolah']);
    }
}

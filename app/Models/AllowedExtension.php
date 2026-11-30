<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AllowedExtension extends Model
{
    protected $fillable = [
        'name',
        'mime_type',
        'icon',
    ];

    public function files(): HasMany
    {
        return $this->hasMany(File::class);
    }
}

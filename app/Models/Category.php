<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'default_install_fee',
    ];

    protected $casts = [
        'default_install_fee' => 'decimal:2',
    ];

    public function spareparts(): HasMany
    {
        return $this->hasMany(Sparepart::class);
    }
}
<?php

namespace App\Models;

use App\Models\Mclass;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Academic_year extends Model
{
    protected $fillable = [
        'name',
        'active',
    ];

    public function classes(): BelongsTo {
        return $this->belongsTo(Mclass::class);
    }
}

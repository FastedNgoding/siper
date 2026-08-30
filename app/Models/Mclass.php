<?php

namespace App\Models;

use App\Models\Academic_year;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mclass extends Model
{
    protected $table = 'classes';

    protected $fillable = [
        'name',
        'user_id',
        'academic_year_id',
    ];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function academic_year(): HasMany {
        return $this->hasMany(Academic_year::class);
    }

    public function student(): BelongsTo {
        return $this->belongsTo(Student::class);
    }
}

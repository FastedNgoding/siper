<?php

namespace App\Models;

use App\Models\Mclass;
use App\Models\Student_guardian;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'class_id',
        'nis',
        'nisn',
        'name',
        'birth_place',
        'birth_date',
        'address',
    ];

    public function classes(): HasMany {
        return $this->hasMany(Mclass::class);
    }

    public function student_guardian(): BelongsToMany {
        return $this->belongsToMany(Student_guardian::class);
    }
}

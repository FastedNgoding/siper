<?php

namespace App\Models;

use App\Models\User;
use App\Models\Student;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Student_guardian extends Model
{
    protected $fillable = [
        'student_id',
        'user_id',
        'message',
    ];

    public function student(): BelongsToMany {
        return $this->belongsToMany(Student::class);
    }

    public function user(): BelongsToMany {
        return $this->belongsToMany(User::class);
    }
}

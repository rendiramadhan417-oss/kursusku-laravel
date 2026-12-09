<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'photo',
    ];

    // Relasi ke Enrollment
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // Relasi ke Course melalui Enrollment
    public function courses()
    {
        return $this->belongsToMany(
            Course::class,
            'enrollments'
        )->withPivot('status')
         ->withTimestamps();
    }
}

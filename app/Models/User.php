<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'theme_preference', 'role',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function isTeacher()
    {
        return $this->role === 'teacher';
    }

    /**
     * Define the relationship to the StudentProgress model.
     * A user (student) has many progress entries.
     */
    public function studentProgress()
    {
        return $this->hasMany(StudentProgress::class, 'student_id');
    }
}
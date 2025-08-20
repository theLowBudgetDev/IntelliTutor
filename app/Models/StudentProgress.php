<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentProgress extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'content_id', 'quiz_score', 'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    /**
     * Define the relationship to the User model.
     * A progress entry belongs to a user (student).
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Define the relationship to the Content model.
     * A progress entry belongs to a content item.
     */
    public function content()
    {
        return $this->belongsTo(Content::class, 'content_id');
    }
}
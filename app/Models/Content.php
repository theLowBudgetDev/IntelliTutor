<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    protected $fillable = ['title', 'description', 'file_paths', 'quiz_data', 'created_by'];

    protected $casts = [
        'quiz_data' => 'json',
        'file_paths' => 'array',
    ];

    /**
     * The creator of the content.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * A content item can have progress tracked by a student.
     */
    public function progress()
    {
        return $this->hasMany(StudentProgress::class, 'content_id');
    }
}
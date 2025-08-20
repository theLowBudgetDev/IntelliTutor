<?php

namespace App\Services;

use App\Models\Content;
use App\Models\StudentProgress;
use App\Models\User;

class LearningService
{
    public function recommendContent(User $student): array
    {
        $progress = $student->studentProgress()->latest()->get();
        $averageScore = $progress->avg('quiz_score') ?? 50;

        // Simple recommendation logic: suggest content based on performance
        if ($averageScore < 60) {
            // Recommend beginner content for struggling students
            $contents = Content::where('title', 'like', '%Introduction%')->get();
        } else {
            // Recommend advanced content for proficient students
            $contents = Content::where('title', 'like', '%Advanced%')->get();
        }

        return $contents->toArray();
    }

    public function updateProgress(User $student, int $score): void
    {
        StudentProgress::create([
            'student_id' => $student->id,
            'quiz_score' => $score,
            'completed_at' => now(),
        ]);
    }
}
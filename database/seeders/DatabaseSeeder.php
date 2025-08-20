<?php

namespace Database\Seeders;

use App\Models\Content;
use App\Models\StudentProgress;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create a teacher
        $teacher = User::factory()->create([
            'name' => 'Teacher One',
            'email' => 'teacher@example.com',
            'role' => 'teacher',
        ]);

        // Create a student
        $student = User::factory()->create([
            'name' => 'Student One',
            'email' => 'student@example.com',
            'role' => 'student',
        ]);

        // Create sample content
        Content::create([
            'title' => 'Introduction to Algebra',
            'description' => 'Learn the basics of algebra.',
            'created_by' => $teacher->id,
        ]);

        // Create sample progress
        StudentProgress::create([
            'student_id' => $student->id,
            'quiz_score' => 85,
            'completed_at' => now(),
        ]);
    }
}
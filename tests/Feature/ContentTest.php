<?php

namespace Tests\Feature;

use App\Models\Content;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_upload_content()
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $this->actingAs($teacher);

        $response = $this->post(route('content.store'), [
            'title' => 'Test Content',
            'description' => 'This is a test content.',
        ]);

        $response->assertRedirect(route('content.index'));
        $this->assertDatabaseHas('content', [
            'title' => 'Test Content',
            'created_by' => $teacher->id,
        ]);
    }

    public function test_student_cannot_upload_content()
    {
        $student = User::factory()->create(['role' => 'student']);
        $this->actingAs($student);

        $response = $this->post(route('content.store'), [
            'title' => 'Test Content',
            'description' => 'This is a test content.',
        ]);

        $response->assertStatus(403);
    }
}
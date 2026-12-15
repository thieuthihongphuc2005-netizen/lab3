<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_tasks(): void
    {
        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200);
    }

    public function test_can_create_task(): void
    {
        $response = $this->postJson('/api/tasks', [
            'title' => 'Test Laravel API',
            'description' => 'Testing task creation',
            'assignee' => 'student01',
            'status' => 'todo'
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Laravel API'
        ]);
    }

    public function test_task_title_is_required(): void
    {
        $response = $this->postJson('/api/tasks', [
            'description' => 'Missing title'
        ]);

        $response->assertStatus(422);

        $response->assertJsonValidationErrors(['title']);
    }
	public function test_task_not_found(): void
	{
	    $response = $this->getJson('/api/tasks/999');

	    $response->assertStatus(404);
	}
	

}


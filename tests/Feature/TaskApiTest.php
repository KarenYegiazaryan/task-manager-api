<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Mail;
use App\Mail\TaskAssignedMail;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate:fresh');

        $this->user = User::factory()->create([
            'role' => 'creator'
        ]);

        $this->token = $this->user->createToken('test-token')->plainTextToken;
    }

    /** @test */
    public function authenticated_user_can_create_task()
    {
        Mail::fake();

        $category = Category::factory()->create();
        $assignee = User::factory()->create(['role' => 'assignee']);
        $tags = Tag::factory(3)->create();

        $data = [
            'title' => 'Test Task',
            'description' => 'This is a test',
            'category_id' => $category->id,
            'assignee_id' => $assignee->id,
            'tags_ids' => $tags->pluck('id')->toArray(),
            'status' => 'pending'
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/tasks', $data);

        $response->assertStatus(201)
                 ->assertJsonFragment(['title' => 'Test Task']);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'creator_id' => $this->user->id
        ]);

        Mail::assertQueued(TaskAssignedMail::class, function ($mail) use ($assignee) {
            return $mail->hasTo($assignee->email);
        });
    }

    /** @test */
    public function unauthenticated_user_cannot_create_task()
    {
        $response = $this->postJson('/api/tasks', []);
        $response->assertStatus(401);
    }
}


<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkspaceTest extends TestCase
{
    use RefreshDatabase;

    private function project(User $user): Project
    {
        return Project::create(['name' => 'مشروع الاختبار', 'priority' => 'high', 'color' => '#819c69', 'user_id' => $user->id]);
    }

    private function task(Project $project): Task
    {
        return Task::create(['project_id' => $project->id, 'title' => 'مهمة واضحة', 'stage' => 'todo', 'position' => 1]);
    }

    public function test_guest_sees_login_and_cannot_access_projects(): void
    {
        $this->get('/login')->assertOk()->assertSee('أهلًا بعودتك.');
        $this->get('/projects')->assertRedirect('/login');
    }

    public function test_dashboard_counts_only_owned_projects_and_tasks(): void
    {
        $user = User::factory()->create(); $project = $this->project($user); $this->task($project);
        $other = $this->project(User::factory()->create()); $other->update(['name' => 'مشروع خاص آخر']);
        $this->actingAs($user)->get('/projects')->assertOk()->assertSee('مشروع الاختبار')->assertDontSee('مشروع خاص آخر');
        $this->get('/projects/'.$project->id)->assertOk()->assertSee('مهمة واضحة');
    }

    public function test_task_can_be_edited_and_moved(): void
    {
        $user = User::factory()->create(); $project = $this->project($user); $task = $this->task($project);
        $this->actingAs($user)->patch(route('tasks.update', [$project, $task]), ['title' => 'عنوان جديد', 'stage' => 'done'])->assertRedirect(route('projects.show', $project));
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'عنوان جديد', 'stage' => 'done']);
    }

    public function test_reorder_accepts_an_empty_column_and_saves_order(): void
    {
        $user = User::factory()->create(); $project = $this->project($user); $task = $this->task($project);
        $this->actingAs($user)->postJson(route('tasks.reorder', $project), ['stage' => 'todo', 'task_ids' => []])->assertOk();
        $this->postJson(route('tasks.reorder', $project), ['stage' => 'done', 'task_ids' => [$task->id]])->assertOk();
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'stage' => 'done', 'position' => 1]);
    }

    public function test_other_users_cannot_view_edit_or_delete_tasks(): void
    {
        $project = $this->project(User::factory()->create()); $task = $this->task($project);
        $this->actingAs(User::factory()->create())->get(route('projects.show', $project))->assertForbidden();
        $this->patch(route('tasks.update', [$project, $task]), ['title' => 'x', 'stage' => 'done'])->assertForbidden();
        $this->deleteJson(route('tasks.destroy', [$project, $task]))->assertForbidden();
    }

    public function test_reorder_rejects_tasks_from_another_project(): void
    {
        $user = User::factory()->create(); $project = $this->project($user); $other = $this->project($user); $task = $this->task($other);
        $this->actingAs($user)->postJson(route('tasks.reorder', $project), ['stage' => 'done', 'task_ids' => [$task->id]])->assertUnprocessable();
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'stage' => 'todo']);
    }

    public function test_validation_rejects_invalid_task_title_and_stage(): void
    {
        $user = User::factory()->create(); $project = $this->project($user); $task = $this->task($project);
        $this->actingAs($user)->patchJson(route('tasks.update', [$project, $task]), ['title' => '', 'stage' => 'invalid'])->assertUnprocessable()->assertJsonValidationErrors(['title', 'stage']);
    }

    public function test_uploaded_image_is_stored_and_removed_with_task(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $user = User::factory()->create(); $project = $this->project($user);
        $image = \Illuminate\Http\UploadedFile::fake()->createWithContent('image.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jHZkAAAAASUVORK5CYII='));
        $this->actingAs($user)->post(route('tasks.store', $project), ['title' => 'مهمة بصورة', 'stage' => 'todo', 'image' => $image])->assertRedirect(route('projects.show', $project));
        $task = $project->tasks()->firstOrFail();
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($task->image_path);
        $this->deleteJson(route('tasks.destroy', [$project, $task]))->assertOk();
        \Illuminate\Support\Facades\Storage::disk('public')->assertMissing($task->image_path);
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}

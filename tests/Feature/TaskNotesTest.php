<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskNotesTest extends TestCase
{
    use RefreshDatabase;

    public function test_notes_are_saved_displayed_escaped_updated_and_cleared(): void
    {
        $user = User::factory()->create();
        $project = Project::create(['user_id'=>$user->id,'name'=>'Notes','priority'=>'medium','color'=>'#819c69']);
        $notes = "تفاصيل المهمة\n<script>alert('test')</script>";
        $this->actingAs($user)->post(route('tasks.store', $project), ['title'=>'مهمة بملاحظة','notes'=>$notes,'stage'=>'todo'])->assertRedirect();
        $task = $project->tasks()->firstOrFail();
        $this->assertSame($notes, $task->notes);
        $this->get(route('projects.show', $project))->assertOk()->assertSee('عرض الملاحظات')->assertSee(e($notes), false)->assertDontSee("<script>alert('test')</script>", false);
        $this->patch(route('tasks.update', [$project, $task]), ['title'=>$task->title,'stage'=>'todo','notes'=>'تفاصيل جديدة'])->assertRedirect();
        $this->assertSame('تفاصيل جديدة', $task->fresh()->notes);
        $this->patch(route('tasks.update', [$project, $task]), ['title'=>$task->title,'stage'=>'todo','notes'=>''])->assertRedirect();
        $this->assertNull($task->fresh()->notes);
    }

    public function test_notes_are_optional_and_have_a_length_limit(): void
    {
        $user = User::factory()->create();
        $project = Project::create(['user_id'=>$user->id,'name'=>'Notes','priority'=>'medium','color'=>'#819c69']);
        $this->actingAs($user)->post(route('tasks.store', $project), ['title'=>'بدون ملاحظات','stage'=>'todo'])->assertRedirect();
        $this->assertNull($project->tasks()->firstOrFail()->notes);
        $this->postJson(route('tasks.store', $project), ['title'=>'نص طويل','stage'=>'todo','notes'=>str_repeat('x',10001)])->assertUnprocessable()->assertJsonValidationErrors('notes');
    }
}

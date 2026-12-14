<?php
namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectEditTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_change_name_and_color_without_changing_priority(): void
    {
        $user = User::factory()->create();
        $project = Project::create(['user_id'=>$user->id,'name'=>'قديم','color'=>'#819c69','priority'=>'high']);
        $this->actingAs($user)->patch(route('projects.update',$project),['name'=>'اسم جديد','color'=>'#123ABC'])->assertRedirect(route('projects.show',$project));
        $this->assertDatabaseHas('projects',['id'=>$project->id,'name'=>'اسم جديد','color'=>'#123ABC','priority'=>'high']);
        $this->get(route('projects.show',$project))->assertOk()->assertSee('اسم جديد')->assertSee('edit-project-dialog');
    }

    public function test_other_users_cannot_edit_project(): void
    {
        $owner = User::factory()->create();
        $project = Project::create(['user_id'=>$owner->id,'name'=>'خاص','color'=>'#819c69','priority'=>'high']);
        $this->actingAs(User::factory()->create())->patch(route('projects.update',$project),['name'=>'تغيير','color'=>'#123ABC'])->assertForbidden();
        $this->assertSame('خاص',$project->fresh()->name);
    }

    public function test_invalid_name_and_color_are_rejected(): void
    {
        $user = User::factory()->create();
        $project = Project::create(['user_id'=>$user->id,'name'=>'قديم','color'=>'#819c69','priority'=>'high']);
        $this->actingAs($user)->patchJson(route('projects.update',$project),['name'=>'','color'=>'invalid'])->assertUnprocessable()->assertJsonValidationErrors(['name','color']);
        $this->assertSame('#819c69',$project->fresh()->color);
    }
}

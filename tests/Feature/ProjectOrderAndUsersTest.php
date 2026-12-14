<?php
namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProjectOrderAndUsersTest extends TestCase
{
    use RefreshDatabase;
    private function project(User $user, string $name): Project
    {
        return Project::create(['user_id'=>$user->id,'name'=>$name,'color'=>'#819c69','priority'=>'medium']);
    }
    public function test_order_is_saved_for_both_dashboard_and_sidebar(): void
    {
        $user=User::factory()->create();$a=$this->project($user,'Project A');$b=$this->project($user,'Project B');
        $this->actingAs($user)->postJson(route('projects.reorder'),['project_ids'=>[$b->id,$a->id]])->assertOk();
        $this->assertSame(1,$b->fresh()->position);$this->assertSame(2,$a->fresh()->position);
        $this->get('/projects')->assertOk()->assertSeeInOrder(['Project B','Project A']);
        $this->get(route('projects.show',$a))->assertOk()->assertSeeInOrder(['Project B','Project A']);
        $this->get('/profile')->assertOk()->assertSeeInOrder(['Project B','Project A']);
    }
    public function test_order_rejects_foreign_duplicate_and_incomplete_lists_without_mutations(): void
    {
        $user=User::factory()->create();$a=$this->project($user,'A');$b=$this->project($user,'B');$other=$this->project(User::factory()->create(),'Other');
        $this->actingAs($user);
        foreach ([[$other->id,$a->id],[$a->id,$a->id],[$a->id]] as $ids) $this->postJson(route('projects.reorder'),['project_ids'=>$ids])->assertUnprocessable();
        $this->assertSame(0,$a->fresh()->position);$this->assertSame(0,$other->fresh()->position);
    }
    public function test_admin_creates_regular_user_who_can_login_to_separate_workspace(): void
    {
        $admin=User::factory()->create(['is_admin'=>true]);$this->project($admin,'Private admin project');
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->post(route('admin.users.store'),['name'=>'New user','email'=>'NEW@example.test','password'=>'new-password','password_confirmation'=>'new-password','is_admin'=>true])->assertRedirect(route('admin.users.index'));
        $new=User::where('email','new@example.test')->firstOrFail();$this->assertFalse($new->is_admin);$this->assertTrue(Hash::check('new-password',$new->password));$this->assertAuthenticatedAs($admin);
        Auth::logout();
        $this->post('/login',['email'=>'new@example.test','password'=>'new-password'])->assertRedirect('/projects');
        $this->assertAuthenticatedAs($new);
        $this->get('/projects')->assertOk()->assertDontSee('Private admin project');
        $this->get(route('admin.users.index'))->assertForbidden();
    }
    public function test_regular_user_cannot_create_accounts_or_list_them(): void
    {
        $user=User::factory()->create(['is_admin'=>false]);$count=User::count();
        $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
        $this->post(route('admin.users.store'),['name'=>'Bad','email'=>'bad@example.test','password'=>'new-password','password_confirmation'=>'new-password'])->assertForbidden();
        $this->assertSame($count,User::count());
    }
    public function test_admin_cannot_create_duplicate_email_or_mismatched_password(): void
    {
        $admin=User::factory()->create(['is_admin'=>true]);
        $this->actingAs($admin)->post(route('admin.users.store'),['name'=>'Duplicate','email'=>$admin->email,'password'=>'new-password','password_confirmation'=>'different'])->assertSessionHasErrors(['email','password']);
        $this->assertSame(1,User::count());
    }
}

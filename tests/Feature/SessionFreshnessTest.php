<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SessionFreshnessTest extends TestCase
{
    use RefreshDatabase;

    private function enforceCsrf(): void
    {
        $this->app->bind(ValidateCsrfToken::class, fn ($app) => new class($app,$app['encrypter']) extends ValidateCsrfToken {
            protected function runningUnitTests() { return false; }
        });
    }

    public function test_session_token_and_login_pages_are_not_cacheable(): void
    {
        $this->withSession(['_token'=>'current-token'])->get('/session/csrf')->assertOk()->assertJson(['token'=>'current-token']);
        $this->assertStringContainsString('no-store',$this->get('/login')->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-store',$this->get('/session/csrf')->headers->get('Cache-Control'));
    }

    public function test_login_still_rejects_invalid_csrf_and_accepts_current_token(): void
    {
        $this->enforceCsrf();
        $user=User::factory()->create(['password'=>'test-password']);
        $this->withSession(['_token'=>'fresh-token'])->post('/login',['email'=>$user->email,'password'=>'test-password','_token'=>'expired-token'])->assertStatus(419);
        $this->assertGuest();
        $this->withSession(['_token'=>'fresh-token'])->post('/login',['email'=>$user->email,'password'=>'test-password','_token'=>'fresh-token'])->assertRedirect('/projects');
        $this->assertAuthenticatedAs($user);
    }

    public function test_logout_remains_csrf_protected(): void
    {
        $this->enforceCsrf();
        $user=User::factory()->create();
        $this->actingAs($user)->withSession(['_token'=>'fresh-token'])->post('/logout',['_token'=>'expired-token'])->assertStatus(419);
        $this->assertAuthenticatedAs($user);
        $this->withSession(['_token'=>'fresh-token'])->post('/logout',['_token'=>'fresh-token'])->assertRedirect('/');
        $this->assertGuest();
    }
}

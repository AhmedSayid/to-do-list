<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_view_or_change_profile(): void
    {
        $this->get('/profile')->assertRedirect('/login');
        $this->patch('/profile', ['name' => 'x'])->assertRedirect('/login');
        $this->put('/profile/password')->assertRedirect('/login');
    }

    public function test_user_can_view_and_change_only_their_name(): void
    {
        $user = User::factory()->create(); $other = User::factory()->create(); $original = $other->name;
        $this->actingAs($user)->get('/profile')->assertOk()->assertSee('الملف الشخصي');
        $this->patch('/profile', ['name' => 'أحمد', 'id' => $other->id, 'email' => 'change@example.com'])->assertRedirect('/profile');
        $this->assertSame('أحمد', $user->fresh()->name);
        $this->assertSame($original, $other->fresh()->name);
        $this->assertSame($user->email, $user->fresh()->email);
        $this->patch('/profile', ['name' => ''])->assertSessionHasErrors('name');
    }

    public function test_password_requires_current_password_and_matching_confirmation(): void
    {
        $user = User::factory()->create(['password' => 'old-password']); $hash = $user->password;
        $this->actingAs($user)->put('/profile/password', ['current_password' => 'incorrect', 'password' => 'new-password', 'password_confirmation' => 'new-password'])->assertSessionHasErrors('current_password');
        $this->assertSame($hash, $user->fresh()->password);
        $this->put('/profile/password', ['current_password' => 'old-password', 'password' => 'new-password', 'password_confirmation' => 'mismatch'])->assertSessionHasErrors('password');
        $this->assertSame($hash, $user->fresh()->password);
    }

    public function test_password_is_hashed_and_user_stays_signed_in(): void
    {
        $user = User::factory()->create(['password' => 'old-password']);
        $this->actingAs($user)->put('/profile/password', ['current_password' => 'old-password', 'password' => 'new-password', 'password_confirmation' => 'new-password'])->assertRedirect('/profile')->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
        $this->assertFalse(Hash::check('old-password', $user->fresh()->password));
        $this->assertAuthenticatedAs($user);
    }
}

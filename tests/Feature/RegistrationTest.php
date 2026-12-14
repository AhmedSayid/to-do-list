<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_redirects_to_the_projects_page(): void
    {
        $this->post('/register', ['name'=>'اختبار','email'=>'registration@example.test','password'=>'test-password','password_confirmation'=>'test-password'])->assertRedirect('/projects');
        $this->assertAuthenticated();
        $this->get('/projects')->assertOk();
    }
}

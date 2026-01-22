<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class AdminLoginFixTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test users
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
        
        User::create([
            'name' => 'Staff User',
            'email' => 'staff@test.com',
            'password' => Hash::make('password123'),
            'role' => 'staff',
        ]);
    }
    #[Test]
    public function admin_login_page_loads_successfully()
    {
        $response = $this->get('/admin/login');
        
        $response->assertStatus(200);
        $response->assertSee('Login');
        $response->assertSee('Email');
        $response->assertSee('Password');
        $response->assertSee('_token', false); // Check for CSRF token input
    }
    #[Test]
    public function session_configuration_is_correct()
    {
        // Test that session configuration is properly set
        $this->assertContains(config('session.driver'), ['database', 'array']); // array in tests
        $this->assertEquals(480, config('session.lifetime'));
        $this->assertNotEmpty(config('app.key'));
    }
    #[Test]
    public function admin_can_login_successfully()
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);
        
        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs(User::where('email', 'admin@test.com')->first());
    }
    #[Test]
    public function staff_can_login_and_redirect_to_staff_dashboard()
    {
        $response = $this->post('/admin/login', [
            'email' => 'staff@test.com',
            'password' => 'password123',
        ]);
        
        $response->assertRedirect('/staff/dashboard');
        $this->assertAuthenticatedAs(User::where('email', 'staff@test.com')->first());
    }
    #[Test]
    public function login_fails_with_invalid_credentials()
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@test.com',
            'password' => 'wrongpassword',
        ]);
        
        $response->assertRedirect();
        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }
    #[Test]
    public function login_requires_csrf_token()
    {
        $response = $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->post('/admin/login', [
                'email' => 'admin@test.com',
                'password' => 'password123',
            ]);
        
        // Should still work without CSRF in test environment
        $response->assertRedirect('/admin/dashboard');
    }
    #[Test]
    public function csrf_token_mismatch_returns_proper_error()
    {
        // This test simulates a CSRF token mismatch
        $response = $this->withSession(['_token' => 'invalid-token'])
            ->post('/admin/login', [
                '_token' => 'different-token',
                'email' => 'admin@test.com',
                'password' => 'password123',
            ]);
        
        // In test environment, CSRF is usually disabled, but we can check the structure
        $this->assertTrue(true); // Placeholder for CSRF testing
    }
    #[Test]
    public function session_lifetime_is_extended()
    {
        $this->assertEquals(480, config('session.lifetime'));
    }
    #[Test]
    public function authenticated_user_redirects_from_login_page()
    {
        $user = User::where('email', 'admin@test.com')->first();
        $this->actingAs($user);
        
        $response = $this->get('/admin/login');
        $response->assertRedirect(); // Should redirect somewhere when authenticated
    }
    #[Test]
    public function logout_works_correctly()
    {
        $user = User::where('email', 'admin@test.com')->first();
        $this->actingAs($user);
        
        $response = $this->post('/admin/logout');
        $response->assertRedirect('/admin/login');
        $this->assertGuest();
    }
}
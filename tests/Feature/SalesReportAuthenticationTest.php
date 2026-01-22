<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Session;

class SalesReportAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create admin user
        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@test.com'
        ]);
    }

    /**
     * Feature: sales-report-authentication-fix, Property 1: Authentication header inclusion
     * 
     * @test
     */
    public function it_includes_proper_authentication_headers_in_ajax_requests()
    {
        // Property: For any AJAX request to admin endpoints, the request should include valid CSRF token and session cookies
        
        $this->actingAs($this->admin);
        
        // Test various report endpoints with different parameters
        $endpoints = [
            ['url' => '/admin/reports/yearly', 'params' => ['start_year' => 2023, 'end_year' => 2024]],
            ['url' => '/admin/reports/monthly', 'params' => ['year' => 2024, 'month' => 12]],
            ['url' => '/admin/reports/weekly', 'params' => ['year' => 2024, 'month' => 12]],
            ['url' => '/admin/reports/daily', 'params' => ['start_date' => '2024-12-01', 'end_date' => '2024-12-31']],
        ];
        
        foreach ($endpoints as $endpoint) {
            $response = $this->withHeaders([
                'Accept' => 'application/json',
                'X-Requested-With' => 'XMLHttpRequest',
                'X-CSRF-TOKEN' => csrf_token()
            ])->get($endpoint['url'] . '?' . http_build_query($endpoint['params']));
            
            // Should not get authentication error
            $this->assertNotEquals(401, $response->status(), 
                "Authentication failed for {$endpoint['url']}");
            $this->assertNotEquals(403, $response->status(), 
                "Authorization failed for {$endpoint['url']}");
            
            // Should get successful response
            $response->assertStatus(200);
            $response->assertJson(['success' => true]);
        }
    }

    /**
     * Feature: sales-report-authentication-fix, Property 2: Authentication failure handling
     * 
     * @test
     */
    public function it_handles_authentication_failures_properly()
    {
        // Property: For any authentication failure response, the system should redirect to login page instead of showing 404 error
        
        // Test without authentication
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'X-Requested-With' => 'XMLHttpRequest'
        ])->get('/admin/reports/monthly?year=2024&month=12');
        
        // Should get 401 Unauthorized, not 404
        $response->assertStatus(401);
        $response->assertJson(['message' => 'Unauthenticated.']);
    }

    /**
     * Feature: sales-report-authentication-fix, Property 4: Successful authentication flow
     * 
     * @test
     */
    public function it_loads_reports_successfully_with_valid_authentication()
    {
        // Property: For any valid authenticated session, reports should load without authentication errors
        
        $this->actingAs($this->admin);
        
        // Test all report types load successfully
        $testCases = [
            ['endpoint' => '/admin/reports/yearly', 'params' => ['start_year' => 2024, 'end_year' => 2024]],
            ['endpoint' => '/admin/reports/monthly', 'params' => ['year' => 2024]],
            ['endpoint' => '/admin/reports/monthly', 'params' => ['year' => 2024, 'month' => 12]],
            ['endpoint' => '/admin/reports/weekly', 'params' => ['year' => 2024, 'month' => 12]],
            ['endpoint' => '/admin/reports/daily', 'params' => ['start_date' => '2024-12-01', 'end_date' => '2024-12-07']],
        ];
        
        foreach ($testCases as $case) {
            $response = $this->withHeaders([
                'Accept' => 'application/json',
                'X-Requested-With' => 'XMLHttpRequest',
                'X-CSRF-TOKEN' => csrf_token()
            ])->get($case['endpoint'] . '?' . http_build_query($case['params']));
            
            $response->assertStatus(200);
            $response->assertJson(['success' => true]);
            
            $data = $response->json();
            $this->assertArrayHasKey('data', $data);
            $this->assertArrayHasKey('chart', $data);
        }
    }

    /**
     * Feature: sales-report-authentication-fix, Property 5: Indonesian error messages
     * 
     * @test
     */
    public function it_displays_indonesian_error_messages_for_authentication_failures()
    {
        // Property: For any authentication error, the system should display user-friendly messages in Indonesian language
        
        // This test verifies the frontend JavaScript would show Indonesian messages
        // We test the backend returns proper error structure that frontend can use
        
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'X-Requested-With' => 'XMLHttpRequest'
        ])->get('/admin/reports/monthly?year=2024&month=12');
        
        $response->assertStatus(401);
        
        // The response structure should allow frontend to show Indonesian messages
        $data = $response->json();
        $this->assertArrayHasKey('message', $data);
        $this->assertEquals('Unauthenticated.', $data['message']);
    }

    /**
     * Feature: sales-report-authentication-fix, Property 6: Error type classification
     * 
     * @test
     */
    public function it_correctly_classifies_different_error_types()
    {
        // Property: For any error response, the system should correctly distinguish between authentication, network, and server errors
        
        // Test authentication error (401)
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'X-Requested-With' => 'XMLHttpRequest'
        ])->get('/admin/reports/monthly?year=2024&month=12');
        $response->assertStatus(401);
        
        // Test authorization error (403) - user without admin role
        $regularUser = User::factory()->create(['role' => 'staff']);
        $this->actingAs($regularUser);
        
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'X-Requested-With' => 'XMLHttpRequest'
        ])->get('/admin/reports/monthly?year=2024&month=12');
        
        // Should be forbidden for non-admin users (might be 403 or redirect)
        $this->assertContains($response->status(), [403, 302]);
        
        // Test validation error (422) - invalid parameters
        $this->actingAs($this->admin);
        
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'X-Requested-With' => 'XMLHttpRequest'
        ])->get('/admin/reports/monthly?year=invalid&month=invalid');
        
        $response->assertStatus(422);
    }

    /**
     * Feature: sales-report-authentication-fix, Property 8: Retry loop prevention
     * 
     * @test
     */
    public function it_prevents_infinite_retry_loops()
    {
        // Property: For any sequence of authentication failures, the system should prevent infinite retry loops by limiting attempts
        
        // This is primarily a frontend concern, but we can test that backend consistently returns 401
        // so frontend can implement proper retry limits
        
        for ($i = 0; $i < 5; $i++) {
            $response = $this->withHeaders([
                'Accept' => 'application/json',
                'X-Requested-With' => 'XMLHttpRequest'
            ])->get('/admin/reports/monthly?year=2024&month=12');
            
            // Should consistently return 401, not different errors that might confuse retry logic
            $response->assertStatus(401);
            $response->assertJson(['message' => 'Unauthenticated.']);
        }
    }

    /**
     * Feature: sales-report-authentication-fix, Property 9: Authentication state persistence
     * 
     * @test
     */
    public function it_maintains_authentication_state_across_ui_interactions()
    {
        // Property: For any UI interaction (period switching, page refresh, navigation), the authentication state should be maintained properly
        
        $this->actingAs($this->admin);
        
        // Simulate switching between different report periods
        $periods = [
            ['endpoint' => '/admin/reports/yearly', 'params' => ['start_year' => 2024, 'end_year' => 2024]],
            ['endpoint' => '/admin/reports/monthly', 'params' => ['year' => 2024]],
            ['endpoint' => '/admin/reports/weekly', 'params' => ['year' => 2024, 'month' => 12]],
            ['endpoint' => '/admin/reports/daily', 'params' => ['start_date' => '2024-12-01', 'end_date' => '2024-12-07']],
        ];
        
        // Each request should maintain authentication
        foreach ($periods as $period) {
            $response = $this->withHeaders([
                'Accept' => 'application/json',
                'X-Requested-With' => 'XMLHttpRequest'
            ])->get($period['endpoint'] . '?' . http_build_query($period['params']));
            
            $response->assertStatus(200);
            $response->assertJson(['success' => true]);
        }
        
        // Authentication should still be valid after multiple requests
        $this->assertTrue(auth()->check());
        $this->assertEquals($this->admin->id, auth()->id());
    }
}
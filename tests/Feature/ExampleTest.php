<?php

namespace Tests\Feature;

use App\Models\SpecialistRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_a_specialist_request_can_be_submitted(): void
    {
        $response = $this->post('/requests', [
            'role' => 'Software developer',
            'name' => 'Alex Morgan',
            'contact' => 'alex@example.com',
            'need' => 'We need to build a customer portal.',
        ]);

        $response->assertRedirect(route('home').'#request');
        $response->assertSessionHas('status', 'Request sent. We will contact you.');
        $this->assertDatabaseHas('specialist_requests', [
            'role' => 'Software developer',
            'name' => 'Alex Morgan',
            'contact' => 'alex@example.com',
        ]);
    }

    public function test_a_request_requires_all_fields_and_a_supported_role(): void
    {
        $this->post('/requests', [
            'role' => 'Unknown role',
            'name' => '',
            'contact' => '',
            'need' => '',
        ])
            ->assertSessionHasErrors(['role', 'name', 'contact', 'need']);

        $this->assertSame(0, SpecialistRequest::count());
    }
}

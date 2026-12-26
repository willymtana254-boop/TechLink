<?php

namespace Tests\Feature;

use App\Models\SpecialistRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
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
            'idempotency_key' => '123e4567-e89b-12d3-a456-426614174000',
        ]);

        $response->assertRedirect(route('home').'#request');
        $response->assertSessionHas('status', 'Request sent. We will contact you.');
        $this->assertDatabaseHas('specialist_requests', [
            'role' => 'Software developer',
            'name' => 'Alex Morgan',
            'contact' => 'alex@example.com',
        ]);
        $this->assertDatabaseHas('status_histories', [
            'specialist_request_id' => SpecialistRequest::first()->id,
            'to_status' => 'new',
            'from_status' => null,
        ]);
    }

    public function test_a_request_requires_all_fields_and_a_supported_role(): void
    {
        $this->post('/requests', [
            'role' => 'Unknown role',
            'name' => '',
            'contact' => '',
            'need' => '',
            'idempotency_key' => '123e4567-e89b-12d3-a456-426614174000',
        ])
            ->assertSessionHasErrors(['role', 'name', 'contact', 'need']);

        $this->assertSame(0, SpecialistRequest::count());
    }

    public function test_retried_request_submission_does_not_create_duplicates(): void
    {
        $data = [
            'role' => 'Software developer',
            'name' => 'Alex Morgan',
            'contact' => 'alex@example.com',
            'need' => 'We need to build a customer portal.',
            'idempotency_key' => '123e4567-e89b-12d3-a456-426614174000',
        ];

        $this->post('/requests', $data)->assertRedirect(route('home').'#request');
        $this->post('/requests', $data)->assertRedirect(route('home').'#request');

        $this->assertSame(1, SpecialistRequest::count());
        $this->assertDatabaseCount('status_histories', 1);
    }

    public function test_admin_can_update_a_request_and_record_status_history(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('secret'),
        ]);
        $item = SpecialistRequest::create([
            'role' => 'Software developer',
            'name' => 'Alex Morgan',
            'contact' => 'alex@example.com',
            'need' => 'Build a customer portal.',
        ]);

        $this->withBasicAuth($admin->email, 'secret')
            ->get(route('admin.requests.index'))
            ->assertOk()
            ->assertSee('Requests');

        $this->withBasicAuth($admin->email, 'secret')
            ->get(route('admin.requests.show', $item))
            ->assertOk()
            ->assertSee('Status history');

        $this->withBasicAuth($admin->email, 'secret')
            ->patch(route('admin.requests.update', $item), [
                'status' => 'assigned',
                'assigned_to' => 'Jordan Lee',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('specialist_requests', [
            'id' => $item->id,
            'status' => 'assigned',
            'assigned_to' => 'Jordan Lee',
        ]);
        $this->assertDatabaseHas('status_histories', [
            'specialist_request_id' => $item->id,
            'from_status' => 'new',
            'to_status' => 'assigned',
            'assigned_to' => 'Jordan Lee',
            'changed_by' => $admin->email,
        ]);
    }

    public function test_admin_cannot_skip_request_lifecycle_states(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('secret'),
        ]);
        $item = SpecialistRequest::create([
            'role' => 'Software developer',
            'name' => 'Alex Morgan',
            'contact' => 'alex@example.com',
            'need' => 'Build a customer portal.',
        ]);

        $this->withBasicAuth($admin->email, 'secret')
            ->patch(route('admin.requests.update', $item), [
                'status' => 'completed',
            ])
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('specialist_requests', [
            'id' => $item->id,
            'status' => 'new',
        ]);
        $this->assertDatabaseCount('status_histories', 0);
    }
}

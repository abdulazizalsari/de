<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_message_can_be_submitted(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Example Customer',
            'email' => 'customer@example.com',
            'subject' => 'Automation project',
            'message' => 'We need help automating our sales workflow.',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', ['email' => 'customer@example.com']);
    }

    public function test_demo_request_can_be_submitted(): void
    {
        $product = Product::factory()->create();

        $response = $this->post(route('demo.store'), [
            'product_id' => $product->id,
            'name' => 'Example Customer',
            'email' => 'demo@example.com',
            'phone' => '+90 555 000 00 00',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('demo_requests', ['email' => 'demo@example.com']);
    }
}

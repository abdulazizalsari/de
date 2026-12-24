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
            'phone' => '+90 555 000 00 00',
            'business_type' => 'Online store',
            'message' => 'We need help automating our sales workflow.',
            'consent' => '1',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Example Customer',
            'phone' => '+90 555 000 00 00',
            'business_type' => 'Online store',
            'message' => 'We need help automating our sales workflow.',
        ]);
    }

    public function test_contact_message_requires_consent(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Example Customer',
            'phone' => '+90 555 000 00 00',
            'business_type' => 'Online store',
            'message' => 'We need help automating our sales workflow.',
        ]);

        $response->assertSessionHasErrors('consent');
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_service_landing_page_shows_illustrative_disclaimer(): void
    {
        $service = \App\Models\Service::query()->create([
            'title' => 'AI Sales Assistants',
            'title_ar' => 'مساعدو المبيعات بالذكاء الاصطناعي',
            'slug' => 'ai-sales-assistants',
            'summary' => 'An assistant that answers your customers at any time.',
            'summary_ar' => 'مساعد يرد على عملائك في أي وقت.',
            'problem' => 'Slow replies.',
            'problem_ar' => 'ردود متأخرة.',
            'solution' => 'An assistant answers instantly.',
            'solution_ar' => 'مساعد يجيب فوراً.',
            'example' => 'A store receives a night-time question.',
            'example_ar' => 'متجر يستقبل سؤالاً ليلاً.',
            'audience' => 'Stores.',
            'audience_ar' => 'المتاجر.',
            'is_published' => true,
        ]);

        $this->get(route('services.show', $service))
            ->assertOk()
            ->assertSee('مساعد يرد على عملائك في أي وقت.')
            ->assertSee('ردود متأخرة.')
            ->assertSee('مثال توضيحي')
            ->assertSee('ليست مشاريع لعملاء');
    }

    public function test_demo_request_can_be_submitted(): void
    {
        $product = Product::factory()->create();

        $response = $this->post(route('demo.store'), [
            'product_id' => $product->id,
            'name' => 'Example Customer',
            'email' => 'demo@example.com',
            'phone' => '+90 555 000 00 00',
            'consent' => '1',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('demo_requests', ['email' => 'demo@example.com']);
    }
}

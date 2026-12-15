<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $services = [
            ['title' => 'AI Sales Assistants', 'slug' => 'ai-sales-assistants', 'icon' => '✦', 'summary' => 'AI assistants that qualify leads, answer questions, and keep sales conversations moving.'],
            ['title' => 'WhatsApp & Chat Automation', 'slug' => 'whatsapp-chat-automation', 'icon' => '◉', 'summary' => 'Fast, consistent customer conversations connected to real business workflows.'],
            ['title' => 'CRM & Sales Automation', 'slug' => 'crm-sales-automation', 'icon' => '↗', 'summary' => 'Organize leads, follow-ups, quotations, and pipeline activity from one system.'],
            ['title' => 'Business Process Automation', 'slug' => 'business-process-automation', 'icon' => '⚙', 'summary' => 'Replace repetitive manual tasks with reliable, trackable automated processes.'],
            ['title' => 'Websites & E-commerce', 'slug' => 'websites-ecommerce', 'icon' => '◇', 'summary' => 'Conversion-focused websites and stores designed around ownership and growth.'],
            ['title' => 'Custom AI Software', 'slug' => 'custom-ai-software', 'icon' => '⌁', 'summary' => 'Purpose-built software that connects AI to your company’s real operational needs.'],
        ];

        foreach ($services as $index => $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service + [
                'content' => $service['summary']."\n\nEvery engagement begins with understanding the workflow, the people involved, and the result the business needs.",
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => $index + 1,
            ]);
        }

        $products = [
            ['name' => 'Accounting & CRM Software', 'slug' => 'accounting-crm', 'summary' => 'Customers, quotations, sales, expenses, and business records in one practical workspace.', 'features' => ['Customer management', 'Quotations and invoices', 'Products and Excel import', 'Simple accounting reports']],
            ['name' => 'Store Chat System', 'slug' => 'store-chat', 'summary' => 'A customer chat system designed for stores that need faster, organized conversations.', 'features' => ['Store chat inbox', 'AI-assisted responses', 'Conversation history', 'Team workflow']],
            ['name' => 'Sales & Quotation Management', 'slug' => 'sales-management', 'summary' => 'Build professional quotations, manage products, and follow every sales opportunity.', 'features' => ['PDF quotations', 'Product catalog', 'Customer management', 'Sales follow-up']],
        ];

        foreach ($products as $index => $product) {
            Product::updateOrCreate(['slug' => $product['slug']], $product + [
                'eyebrow' => 'DE Business Software',
                'description' => 'A focused DE product built to reduce manual work and make everyday business operations easier to manage.',
                'status' => 'private_demo',
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => $index + 1,
            ]);
        }

        foreach (['company_name' => 'DE', 'phone' => '+90 552 899 99 08', 'whatsapp' => '905528999908', 'location' => 'Konya, Türkiye'] as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => 'general']);
        }
    }
}

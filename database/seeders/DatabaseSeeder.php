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
            ['title' => 'AI Sales Assistants', 'title_ar' => 'مساعدو المبيعات بالذكاء الاصطناعي', 'slug' => 'ai-sales-assistants', 'icon' => '✦', 'summary' => 'AI assistants that qualify leads, answer questions, and keep sales conversations moving.', 'summary_ar' => 'مساعدون أذكياء يؤهلون العملاء المحتملين ويجيبون عن الأسئلة ويحافظون على استمرار محادثات البيع.'],
            ['title' => 'WhatsApp & Chat Automation', 'title_ar' => 'أتمتة واتساب والمحادثات', 'slug' => 'whatsapp-chat-automation', 'icon' => '◉', 'summary' => 'Fast, consistent customer conversations connected to real business workflows.', 'summary_ar' => 'محادثات سريعة ومتناسقة مع العملاء، مرتبطة بسير العمل الحقيقي داخل الشركة.'],
            ['title' => 'CRM & Sales Automation', 'title_ar' => 'إدارة العملاء وأتمتة المبيعات', 'slug' => 'crm-sales-automation', 'icon' => '↗', 'summary' => 'Organize leads, follow-ups, quotations, and pipeline activity from one system.', 'summary_ar' => 'نظّم العملاء والمتابعات وعروض الأسعار ومراحل البيع ضمن نظام واحد.'],
            ['title' => 'Business Process Automation', 'title_ar' => 'أتمتة عمليات الأعمال', 'slug' => 'business-process-automation', 'icon' => '⚙', 'summary' => 'Replace repetitive manual tasks with reliable, trackable automated processes.', 'summary_ar' => 'استبدل المهام اليدوية المتكررة بعمليات آلية موثوقة وقابلة للمتابعة.'],
            ['title' => 'Websites & E-commerce', 'title_ar' => 'المواقع والمتاجر الإلكترونية', 'slug' => 'websites-ecommerce', 'icon' => '◇', 'summary' => 'Conversion-focused websites and stores designed around ownership and growth.', 'summary_ar' => 'مواقع ومتاجر تركز على زيادة الطلبات، وتمنحك الملكية الكاملة وقابلية النمو.'],
            ['title' => 'Custom AI Software', 'title_ar' => 'برامج ذكاء اصطناعي مخصصة', 'slug' => 'custom-ai-software', 'icon' => '⌁', 'summary' => 'Purpose-built software that connects AI to your company’s real operational needs.', 'summary_ar' => 'برامج مصممة خصيصاً لربط الذكاء الاصطناعي باحتياجات شركتك التشغيلية الحقيقية.'],
        ];

        foreach ($services as $index => $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service + [
                'content' => $service['summary']."\n\nEvery engagement begins with understanding the workflow, the people involved, and the result the business needs.",
                'content_ar' => $service['summary_ar']."\n\nنبدأ كل مشروع بفهم سير العمل والأشخاص المعنيين والنتيجة التي يحتاجها النشاط التجاري.",
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => $index + 1,
            ]);
        }

        $products = [
            ['name' => 'Accounting & CRM Software', 'name_ar' => 'برنامج المحاسبة وإدارة العملاء', 'slug' => 'accounting-crm', 'summary' => 'Customers, quotations, sales, expenses, and business records in one practical workspace.', 'summary_ar' => 'العملاء وعروض الأسعار والمبيعات والمصروفات وسجلات الأعمال ضمن مساحة عمل عملية واحدة.', 'features' => ['Customer management', 'Quotations and invoices', 'Products and Excel import', 'Simple accounting reports'], 'features_ar' => ['إدارة العملاء', 'عروض الأسعار والفواتير', 'المنتجات والاستيراد من Excel', 'تقارير محاسبية مبسطة']],
            ['name' => 'Store Chat System', 'name_ar' => 'نظام محادثة للمتاجر', 'slug' => 'store-chat', 'summary' => 'A customer chat system designed for stores that need faster, organized conversations.', 'summary_ar' => 'نظام محادثة للعملاء مصمم للمتاجر التي تحتاج إلى تواصل أسرع وأكثر تنظيماً.', 'features' => ['Store chat inbox', 'AI-assisted responses', 'Conversation history', 'Team workflow'], 'features_ar' => ['صندوق محادثات المتجر', 'ردود بمساعدة الذكاء الاصطناعي', 'سجل المحادثات', 'تنظيم عمل الفريق']],
            ['name' => 'Sales & Quotation Management', 'name_ar' => 'إدارة المبيعات وعروض الأسعار', 'slug' => 'sales-management', 'summary' => 'Build professional quotations, manage products, and follow every sales opportunity.', 'summary_ar' => 'أنشئ عروض أسعار احترافية وأدر المنتجات وتابع كل فرصة بيع.', 'features' => ['PDF quotations', 'Product catalog', 'Customer management', 'Sales follow-up'], 'features_ar' => ['عروض أسعار PDF', 'كتالوج المنتجات', 'إدارة العملاء', 'متابعة المبيعات']],
        ];

        foreach ($products as $index => $product) {
            Product::updateOrCreate(['slug' => $product['slug']], $product + [
                'eyebrow' => 'DE Business Software',
                'eyebrow_ar' => 'برامج DE للأعمال',
                'description' => 'A focused DE product built to reduce manual work and make everyday business operations easier to manage.',
                'description_ar' => 'برنامج عملي من DE صُمم لتقليل العمل اليدوي وجعل إدارة العمليات اليومية أكثر سهولة.',
                'status' => 'private_demo',
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => $index + 1,
            ]);
        }

        foreach (['company_name' => 'DE', 'phone' => '+90 552 899 99 08', 'whatsapp' => '905528999908', 'location' => 'Konya, Türkiye'] as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => 'general']);
        }

        $this->call(HomepageStatsSeeder::class);
    }
}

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
            [
                'title' => 'AI Sales Assistants', 'title_ar' => 'مساعدو المبيعات بالذكاء الاصطناعي',
                'slug' => 'ai-sales-assistants', 'icon' => '✦',
                'summary' => 'An assistant that answers your customers at any time.',
                'summary_ar' => 'مساعد يرد على عملائك في أي وقت.',
                'problem' => 'Questions arrive outside working hours, replies are delayed, and customers move on.',
                'problem_ar' => 'تصل الأسئلة خارج ساعات العمل، ويتأخر الرد، فيذهب العميل إلى غيرك.',
                'solution' => 'An assistant that answers from your product information, asks the customer what they need, and hands the conversation to a team member when needed.',
                'solution_ar' => 'مساعد يجيب من معلومات منتجاتك، ويسأل العميل عما يحتاجه، ويحوّل المحادثة إلى موظف عند الحاجة.',
                'example' => 'A customer asks a clothing store at night about a size. The assistant replies with availability and price, then records the order.',
                'example_ar' => 'زبون يسأل متجر ملابس ليلاً عن مقاس. يرد المساعد بالتوفر والسعر، ثم يسجل الطلب.',
                'audience' => 'Stores, clinics, and service offices.',
                'audience_ar' => 'المتاجر والعيادات ومكاتب الخدمات.',
            ],
            [
                'title' => 'WhatsApp & Chat Automation', 'title_ar' => 'أتمتة واتساب والمحادثات',
                'slug' => 'whatsapp-chat-automation', 'icon' => '◉',
                'summary' => 'Organized conversations with no lost messages.',
                'summary_ar' => 'محادثات منظمة بلا رسائل ضائعة.',
                'problem' => 'Too many messages, repeated questions, and follow-ups that rely on memory.',
                'problem_ar' => 'رسائل كثيرة، وأسئلة متكررة، ومتابعة تعتمد على الذاكرة.',
                'solution' => 'Automatic replies to common questions, conversations routed to the right team members, and follow-up reminders.',
                'solution_ar' => 'ردود تلقائية على الأسئلة المتكررة، وتوزيع المحادثات على الموظفين، وتذكير بالمتابعة.',
                'example' => 'A clinic receives an appointment request; the system shows available times and sends a reminder before the appointment.',
                'example_ar' => 'عيادة تستقبل طلب موعد، فيعرض النظام الأوقات المتاحة ويرسل تذكيراً قبل الموعد.',
                'audience' => 'Any business that receives requests through messages.',
                'audience_ar' => 'كل نشاط يستقبل طلباته عبر الرسائل.',
            ],
            [
                'title' => 'CRM & Sales Automation', 'title_ar' => 'إدارة العملاء وأتمتة المبيعات',
                'slug' => 'crm-sales-automation', 'icon' => '↗',
                'summary' => 'Every customer, follow-up, and quotation in one place.',
                'summary_ar' => 'كل عميل ومتابعة وعرض سعر في مكان واحد.',
                'problem' => 'Data is scattered across notebooks, spreadsheets, and phones.',
                'problem_ar' => 'البيانات موزعة بين الدفاتر والجداول والهواتف.',
                'solution' => 'A profile for every customer, clear sales stages, follow-up alerts, and quotations generated from the same system.',
                'solution_ar' => 'ملف لكل عميل، ومراحل بيع واضحة، وتنبيهات للمتابعة، وعروض أسعار من النظام نفسه.',
                'example' => 'A real estate office records every interested buyer and budget, and sees who needs a call today.',
                'example_ar' => 'مكتب عقاري يسجل كل مهتم وميزانيته، ويرى من يحتاج اتصالاً اليوم.',
                'audience' => 'Sales teams, real estate offices, and small companies.',
                'audience_ar' => 'فرق المبيعات ومكاتب العقار والشركات الصغيرة.',
            ],
            [
                'title' => 'Business Process Automation', 'title_ar' => 'أتمتة عمليات الأعمال',
                'slug' => 'business-process-automation', 'icon' => '⚙',
                'summary' => 'Let the system handle repetitive tasks.',
                'summary_ar' => 'دع النظام ينجز المهام المتكررة.',
                'problem' => 'Entering the same data more than once wastes time and causes errors.',
                'problem_ar' => 'إدخال البيانات نفسها أكثر من مرة يضيع الوقت ويسبب الأخطاء.',
                'solution' => 'Connect the steps so a new order automatically creates the task, notification, and record.',
                'solution_ar' => 'ربط الخطوات ببعضها، فيُنشئ الطلب الجديد المهمة والإشعار والسجل تلقائياً.',
                'example' => 'A workshop receives an order; the technician gets a notification, the job file opens, and an invoice draft is prepared.',
                'example_ar' => 'ورشة تستقبل طلباً، فيصل إشعار للفني ويُفتح ملف العمل وتُجهز مسودة الفاتورة.',
                'audience' => 'Workshops, warehouses, and administrative offices.',
                'audience_ar' => 'الورش والمستودعات والمكاتب الإدارية.',
            ],
            [
                'title' => 'Websites & E-commerce', 'title_ar' => 'المواقع والمتاجر الإلكترونية',
                'slug' => 'websites-ecommerce', 'icon' => '◇',
                'summary' => 'A website or store you own that receives your orders.',
                'summary_ar' => 'موقع أو متجر تملكه ويستقبل طلباتك.',
                'problem' => 'Relying on social media alone makes it hard to showcase products and track orders.',
                'problem_ar' => 'الاعتماد على وسائل التواصل وحدها يصعّب عرض المنتجات وتتبع الطلبات.',
                'solution' => 'A fast mobile-friendly website with product pages and a clear ordering flow, delivered with full ownership.',
                'solution_ar' => 'موقع سريع يناسب الجوال، مع صفحات منتجات وطلب واضح، وتسليم كامل لملكيته.',
                'example' => 'A pastry shop displays its products and receives orders with a pickup time.',
                'example_ar' => 'محل حلويات يعرض أصنافه، ويستقبل الطلب مع موعد الاستلام.',
                'audience' => 'Stores, restaurants, and emerging brands.',
                'audience_ar' => 'المتاجر والمطاعم وأصحاب العلامات الناشئة.',
            ],
            [
                'title' => 'Programming & Website Design', 'title_ar' => 'البرمجة وتصميم المواقع',
                'slug' => 'programming-website-design', 'icon' => '</>',
                'summary' => 'Custom websites, systems, and stores programmed and designed for your business.',
                'summary_ar' => 'مواقع وأنظمة ومتاجر إلكترونية مبرمجة ومصممة خصيصاً لنشاطك.',
                'problem' => 'Ready-made templates limit your brand and do not fit the way your business actually works.',
                'problem_ar' => 'القوالب الجاهزة تقيّد هويتك ولا تناسب طريقة عمل نشاطك الفعلية.',
                'solution' => 'We design the interface and program the website, system, or store you need, with full ownership delivered to you.',
                'solution_ar' => 'نصمم الواجهة ونبرمج الموقع أو النظام أو المتجر الذي يحتاجه نشاطك، مع تسليمك الملكية الكاملة.',
                'example' => 'A training company needs a website with course pages and a registration system; we design it, program it, and link registrations to the management system.',
                'example_ar' => 'شركة تدريب تحتاج موقعاً بصفحات للدورات ونظام تسجيل؛ نصممه ونبرمجه ونربط التسجيلات بنظام الإدارة.',
                'audience' => 'Companies, stores, and brands that need a custom website, system, or online store.',
                'audience_ar' => 'الشركات والمتاجر والعلامات التي تحتاج موقعاً أو نظاماً أو متجراً إلكترونياً مخصصاً.',
            ],
            [
                'title' => 'Custom AI Software', 'title_ar' => 'برامج ذكاء اصطناعي مخصصة',
                'slug' => 'custom-ai-software', 'icon' => '⌁',
                'summary' => 'Software designed around the way you work.',
                'summary_ar' => 'برنامج مصمم لطريقة عملك.',
                'problem' => 'Off-the-shelf software does not cover every step of your business.',
                'problem_ar' => 'البرامج الجاهزة لا تغطي كل خطوات نشاطك.',
                'solution' => 'We study the process, then build a tool that handles it and integrate AI where it genuinely helps.',
                'solution_ar' => 'ندرس العملية، ثم نبني أداة تعالجها ونربط بها الذكاء الاصطناعي حيث يفيد فعلاً.',
                'example' => 'A supply company receives orders in different formats; the tool reads them and turns them into a draft order for a team member to review.',
                'example_ar' => 'شركة توريد تستقبل الطلبات بصيغ مختلفة، فتقرؤها الأداة وتحولها إلى مسودة طلب يراجعها موظف.',
                'audience' => 'Companies with specialized operations.',
                'audience_ar' => 'الشركات ذات العمليات الخاصة.',
            ],
        ];

        foreach ($services as $index => $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service + [
                'content' => $service['summary'],
                'content_ar' => $service['summary_ar'],
                'seo_title' => $service['title'],
                'seo_title_ar' => $service['title_ar'],
                'seo_description' => $service['summary'],
                'seo_description_ar' => $service['summary_ar'],
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => $index + 1,
            ]);
        }

        $products = [
            [
                'name' => 'Accounting & CRM Software', 'name_ar' => 'برنامج المحاسبة وإدارة العملاء', 'slug' => 'accounting-crm',
                'summary' => 'Track customers, amounts due, and payments in one place.',
                'summary_ar' => 'تابع العملاء والمبالغ المستحقة والمدفوعة في مكان واحد.',
                'features' => ['Customer management', 'Quotations and invoices', 'Products and Excel import', 'Simple accounting reports'],
                'features_ar' => ['إدارة العملاء', 'عروض الأسعار والفواتير', 'المنتجات والاستيراد من Excel', 'تقارير محاسبية مبسطة'],
            ],
            [
                'name' => 'Store Chat System', 'name_ar' => 'نظام محادثة للمتاجر', 'slug' => 'store-chat',
                'summary' => 'Receive customer questions and orders and reply from one screen.',
                'summary_ar' => 'استقبل أسئلة الزبائن وطلباتهم ورد عليها من شاشة واحدة.',
                'features' => ['Store chat inbox', 'AI-assisted responses', 'Conversation history', 'Team workflow'],
                'features_ar' => ['صندوق محادثات المتجر', 'ردود بمساعدة الذكاء الاصطناعي', 'سجل المحادثات', 'تنظيم عمل الفريق'],
            ],
            [
                'name' => 'Sales & Quotation Management', 'name_ar' => 'إدارة المبيعات وعروض الأسعار', 'slug' => 'sales-management',
                'summary' => 'Create a quotation and track its status through to the sale.',
                'summary_ar' => 'أنشئ عرض السعر وتابع حالته حتى البيع.',
                'features' => ['PDF quotations', 'Product catalog', 'Customer management', 'Sales follow-up'],
                'features_ar' => ['عروض أسعار PDF', 'كتالوج المنتجات', 'إدارة العملاء', 'متابعة المبيعات'],
            ],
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

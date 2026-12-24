<?php

/*
|--------------------------------------------------------------------------
| WhatsApp Floating Widget
|--------------------------------------------------------------------------
| All widget and agent settings live here. To add another agent, copy an
| entry inside "agents" and fill in its details — no UI code changes needed.
| Localized fields accept either a plain string or ['ar' => '...', 'en' => '...'].
| Leave "number" as null to reuse the WhatsApp number from site settings.
*/

return [

    'enabled' => env('WHATSAPP_WIDGET_ENABLED', true),

    // 'end' = bottom-right on every language, 'start' = bottom-left.
    'position' => env('WHATSAPP_WIDGET_POSITION', 'end'),

    // Visual preferences (the site's emerald brand palette).
    'brand_color' => '#059669',
    'brand_color_dark' => '#047857',
    'animations' => true,
    'show_availability' => true,

    'agents' => [
        [
            'id' => 'de-team',
            'name' => ['ar' => 'فريق DE', 'en' => 'DE Team'],
            'role' => ['ar' => 'المبيعات والدعم', 'en' => 'Sales & Support'],
            'region' => ['ar' => 'Türkiye · العربية والإنجليزية', 'en' => 'Türkiye · Arabic & English'],
            'number' => null, // null → uses the "whatsapp" value from site settings
            'avatar' => null, // optional image URL, e.g. asset('images/avatar.jpg')
            'initials' => 'DE',
            'availability' => ['ar' => 'متاح عبر واتساب', 'en' => 'Available on WhatsApp'],
            'greeting' => [
                'ar' => 'مرحباً فريق DE، أرغب في الاستفسار عن خدماتكم.',
                'en' => 'Hello DE Team, I would like to ask about your services.',
            ],
        ],
    ],

];

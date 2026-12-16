<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\Stat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class HomepageStatsSeeder extends Seeder
{
    public function run(): void
    {
        Setting::firstOrCreate(['key' => 'homepage_stats_enabled'], ['value' => '0', 'group' => 'homepage']);
        foreach (['chart', 'spark', 'clock', 'layers'] as $index => $icon) {
            if (Stat::count() >= 4) {
                break;
            }
            Stat::firstOrCreate(['sort_order' => $index + 1], [
                'value' => '—', 'label' => 'Soon', 'label_ar' => 'قريباً',
                'icon' => $icon, 'is_enabled' => true,
            ]);
        }
        Cache::forget('de.home.stats');
        Cache::forget('de.home.stats.enabled');
    }
}

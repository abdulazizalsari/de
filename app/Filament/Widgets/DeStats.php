<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use App\Models\DemoRequest;
use App\Models\Product;
use App\Models\Service;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('New demo requests', DemoRequest::where('status', 'new')->count())->color('success'),
            Stat::make('New messages', ContactMessage::where('status', 'new')->count())->color('info'),
            Stat::make('Published products', Product::where('is_published', true)->count()),
            Stat::make('Published services', Service::where('is_published', true)->count()),
        ];
    }
}

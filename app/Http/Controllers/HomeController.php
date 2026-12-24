<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Service;
use App\Models\Stat;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'services' => Service::query()->where('is_published', true)->orderBy('sort_order')->get(),
            'products' => Product::query()->where('is_published', true)->orderBy('sort_order')->get(),
            'stats' => Cache::rememberForever('de.home.stats', fn () => Stat::query()->visible()->get()),
            'statsEnabled' => Cache::rememberForever('de.home.stats.enabled', fn () => (bool) optional(Setting::query()->where('key', 'homepage_stats_enabled')->first())->value),
        ]);
    }

    public function services(): View
    {
        return view('services.index', ['services' => Service::query()->where('is_published', true)->orderBy('sort_order')->get()]);
    }

    public function service(Service $service): View
    {
        abort_unless($service->is_published, 404);

        return view('services.show', [
            'service' => $service,
            'others' => Service::query()
                ->where('is_published', true)
                ->whereKeyNot($service->getKey())
                ->orderBy('sort_order')
                ->limit(3)
                ->get(),
        ]);
    }

    public function products(): View
    {
        return view('products.index', ['products' => Product::query()->where('is_published', true)->orderBy('sort_order')->get()]);
    }

    public function product(Product $product): View
    {
        abort_unless($product->is_published, 404);

        return view('products.show', compact('product'));
    }

    public function contact(): View
    {
        return view('contact');
    }
}

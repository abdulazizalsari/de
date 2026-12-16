<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class PointerEffects extends Page
{
    protected static ?string $navigationLabel = 'Pointer effects';
    protected static ?string $title = 'Pointer effects';
    protected string $view = 'filament.pages.pointer-effects';

    public bool $cursor = true;
    public bool $touch = true;

    public function mount(): void
    {
        $settings = Setting::publicOptions();
        $this->cursor = $settings['desktop_cursor'];
        $this->touch = $settings['mobile_touchfx'];
    }

    public function save(): void
    {
        DB::transaction(fn () => Setting::saveEffects($this->cursor, $this->touch));
        \Illuminate\Support\Facades\Cache::forget('de.public.options');
        Notification::make()->title('Settings saved')->success()->send();
    }
}

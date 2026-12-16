<?php

namespace App\Filament\Resources\Stats;

use App\Filament\Resources\Stats\Pages\CreateStat;
use App\Filament\Resources\Stats\Pages\EditStat;
use App\Filament\Resources\Stats\Pages\ListStats;
use App\Models\Stat;
use App\Models\Setting;
use Filament\Actions\Action;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StatResource extends Resource
{
    protected static ?string $model = Stat::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;
    protected static ?string $navigationLabel = 'Homepage stats';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Toggle::make('is_enabled')->label('Show on website')->default(true),
            TextInput::make('value')->label('Value')->placeholder('—')->maxLength(16),
            TextInput::make('label')->label('English label')->placeholder('Soon')->required()->maxLength(48),
            TextInput::make('label_ar')->label('Arabic label')->placeholder('قريباً')->required()->maxLength(48),
            Select::make('icon')->options(['chart' => 'Chart', 'spark' => 'Spark', 'clock' => 'Clock', 'layers' => 'Layers'])->default('chart')->required(),
            TextInput::make('sort_order')->numeric()->default(0)->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('value'), TextColumn::make('label'), TextColumn::make('label_ar'), TextColumn::make('icon'),
            IconColumn::make('is_enabled')->boolean(), TextColumn::make('sort_order')->sortable(),
        ])->headerActions([
            Action::make('toggleWebsiteStrip')
                ->label(fn () => Setting::where('key', 'homepage_stats_enabled')->value('value')
                    ? 'Hide stats strip' : 'Show stats strip')
                ->action(function (): void {
                    $setting = Setting::firstOrNew(['key' => 'homepage_stats_enabled']);
                    $setting->group = 'homepage';
                    $setting->value = $setting->value ? '0' : '1';
                    $setting->save();
                }),
        ])->recordActions([\Filament\Actions\EditAction::make()]);
    }

    public static function canCreate(): bool
    {
        return parent::canCreate() && Stat::count() < 4;
    }

    public static function getPages(): array
    {
        return ['index' => ListStats::route('/'), 'create' => CreateStat::route('/create'), 'edit' => EditStat::route('/{record}/edit')];
    }
}

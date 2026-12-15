<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('English title')
                    ->required(),
                TextInput::make('title_ar')
                    ->label('Arabic title')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('icon'),
                Textarea::make('summary')
                    ->label('English summary')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('summary_ar')
                    ->label('Arabic summary')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('content')
                    ->label('English content')
                    ->columnSpanFull(),
                Textarea::make('content_ar')
                    ->label('Arabic content')
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->image(),
                TextInput::make('seo_title'),
                TextInput::make('seo_title_ar'),
                Textarea::make('seo_description')
                    ->columnSpanFull(),
                Textarea::make('seo_description_ar')
                    ->columnSpanFull(),
                Toggle::make('is_featured')
                    ->required(),
                Toggle::make('is_published')
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}

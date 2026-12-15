<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('English name')
                    ->required(),
                TextInput::make('name_ar')
                    ->label('Arabic name')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('eyebrow'),
                TextInput::make('eyebrow_ar'),
                Textarea::make('summary')
                    ->label('English summary')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('summary_ar')
                    ->label('Arabic summary')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label('English description')
                    ->columnSpanFull(),
                Textarea::make('description_ar')
                    ->label('Arabic description')
                    ->columnSpanFull(),
                TagsInput::make('features')
                    ->label('English features')
                    ->columnSpanFull(),
                TagsInput::make('features_ar')
                    ->label('Arabic features')
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->image(),
                Select::make('status')
                    ->options([
                        'coming_soon' => 'Coming soon',
                        'private_demo' => 'Private demo',
                        'available' => 'Available',
                    ])
                    ->required()
                    ->default('coming_soon'),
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

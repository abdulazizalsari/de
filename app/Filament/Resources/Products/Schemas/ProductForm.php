<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Support\ProgramPhoto;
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
                    ->label('Program photo / صورة البرنامج')
                    ->image()
                    ->disk('public')
                    ->visibility('public')
                    ->directory('programs')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(5120)
                    ->helperText('JPG, PNG, WebP · 5 MB · 3:2')
                    ->saveUploadedFileUsing(static fn ($file): string => ProgramPhoto::store($file))
                    ->columnSpanFull(),
                TextInput::make('image_alt_ar')->label('النص البديل للصورة')->maxLength(255),
                TextInput::make('image_alt')->label('Image alt text (English)')->maxLength(255),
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

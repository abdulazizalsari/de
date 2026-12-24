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
                Textarea::make('problem')
                    ->label('English problem')
                    ->columnSpanFull(),
                Textarea::make('problem_ar')
                    ->label('Arabic problem')
                    ->columnSpanFull(),
                Textarea::make('solution')
                    ->label('English solution')
                    ->columnSpanFull(),
                Textarea::make('solution_ar')
                    ->label('Arabic solution')
                    ->columnSpanFull(),
                Textarea::make('example')
                    ->label('English illustrative example')
                    ->columnSpanFull(),
                Textarea::make('example_ar')
                    ->label('Arabic illustrative example')
                    ->columnSpanFull(),
                TextInput::make('audience')
                    ->label('English audience (best for)'),
                TextInput::make('audience_ar')
                    ->label('Arabic audience (best for)'),
                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('services')
                    ->helperText('Optional landing-page image. A file named service-{slug} in public/images/generated/ takes priority.'),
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

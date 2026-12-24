<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ServiceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title'),
                TextEntry::make('slug'),
                TextEntry::make('icon')
                    ->placeholder('-'),
                TextEntry::make('summary')
                    ->columnSpanFull(),
                TextEntry::make('content')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('problem')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('problem_ar')
                    ->label('Arabic problem')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('solution')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('solution_ar')
                    ->label('Arabic solution')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('example')
                    ->label('Illustrative example')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('example_ar')
                    ->label('Arabic illustrative example')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('audience')
                    ->placeholder('-'),
                TextEntry::make('audience_ar')
                    ->label('Arabic audience')
                    ->placeholder('-'),
                ImageEntry::make('image')
                    ->placeholder('-'),
                TextEntry::make('seo_title')
                    ->placeholder('-'),
                TextEntry::make('seo_description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                IconEntry::make('is_featured')
                    ->boolean(),
                IconEntry::make('is_published')
                    ->boolean(),
                TextEntry::make('sort_order')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}

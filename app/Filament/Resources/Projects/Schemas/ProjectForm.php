<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('url')
                    ->url()
                    ->maxLength(255),
                Textarea::make('description')
                    ->label('What does this app do?')
                    ->required()
                    ->rows(3),
                TextInput::make('target_audience')
                    ->maxLength(255)
                    ->placeholder('e.g., freelance designers, small business owners'),
                TextInput::make('tone_of_voice')
                    ->maxLength(255)
                    ->default('casual, helpful, not salesy')
                    ->placeholder('e.g., casual, helpful, Moroccan Darija where appropriate'),
            ]);
    }
}

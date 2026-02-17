<?php

namespace App\Filament\Pages;

use App\Settings\GeneralSettings;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageGeneralSettings extends SettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string $settings = GeneralSettings::class;

    protected static ?string $title = 'Reddit Lead Gen Settings';

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('gemini_api_key')
                    ->label('Gemini API Key')
                    ->password()
                    ->revealable()
                    ->required(),
                TextInput::make('scrape_interval_minutes')
                    ->label('Scrape Interval (minutes)')
                    ->numeric()
                    ->default(30)
                    ->minValue(5)
                    ->required(),
            ]);
    }
}

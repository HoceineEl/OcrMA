<?php

namespace App\Filament\Resources\RedditThreads;

use App\Filament\Resources\RedditThreads\Pages\ListRedditThreads;
use App\Filament\Resources\RedditThreads\Tables\RedditThreadsTable;
use App\Models\RedditThread;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RedditThreadResource extends Resource
{
    protected static ?string $model = RedditThread::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|UnitEnum|null $navigationGroup = 'Reddit Lead Gen';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Threads';

    public static function table(Table $table): Table
    {
        return RedditThreadsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRedditThreads::route('/'),
        ];
    }
}

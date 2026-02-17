<?php

namespace App\Filament\Resources\RedditThreads\Pages;

use App\Filament\Resources\RedditThreads\RedditThreadResource;
use Filament\Resources\Pages\ListRecords;

class ListRedditThreads extends ListRecords
{
    protected static string $resource = RedditThreadResource::class;
}

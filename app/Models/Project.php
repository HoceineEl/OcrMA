<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Project extends Model
{
    protected $fillable = [
        'name',
        'url',
        'description',
        'target_audience',
        'tone_of_voice',
    ];

    public function keywords(): HasMany
    {
        return $this->hasMany(Keyword::class);
    }

    public function redditThreads(): HasMany
    {
        return $this->hasMany(RedditThread::class);
    }

    public function drafts(): HasManyThrough
    {
        return $this->hasManyThrough(Draft::class, RedditThread::class);
    }
}

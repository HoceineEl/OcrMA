<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RedditThread extends Model
{
    protected $fillable = [
        'project_id',
        'reddit_id',
        'title',
        'url',
        'subreddit',
        'author',
        'content',
        'posted_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'posted_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function draft(): HasOne
    {
        return $this->hasOne(Draft::class);
    }
}

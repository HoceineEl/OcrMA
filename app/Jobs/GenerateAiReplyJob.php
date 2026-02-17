<?php

namespace App\Jobs;

use App\Agents\RedditReplier;
use App\Models\Draft;
use App\Models\RedditThread;
use App\Settings\GeneralSettings;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateAiReplyJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public int $backoff = 30;

    public function __construct(
        public RedditThread $redditThread,
    ) {}

    public function handle(): void
    {
        $settings = app(GeneralSettings::class);

        if (empty($settings->gemini_api_key)) {
            Log::warning('RedditLeadGen: Gemini API key not configured. Skipping AI reply generation.');

            return;
        }

        // Dynamically set the Gemini API key from settings
        config(['ai.providers.gemini.key' => $settings->gemini_api_key]);

        $project = $this->redditThread->project;

        $agent = new RedditReplier($project);

        $prompt = "Reddit thread title: {$this->redditThread->title}\n\n"
            . "Subreddit: r/{$this->redditThread->subreddit}\n\n"
            . "Thread content:\n{$this->redditThread->content}";

        $response = $agent->prompt($prompt, provider: 'gemini');

        Draft::updateOrCreate(
            ['reddit_thread_id' => $this->redditThread->id],
            ['content' => $response->text],
        );

        $this->redditThread->update(['status' => 'drafted']);
    }
}

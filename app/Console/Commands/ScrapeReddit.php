<?php

namespace App\Console\Commands;

use App\Jobs\GenerateAiReplyJob;
use App\Models\Keyword;
use App\Models\RedditThread;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ScrapeReddit extends Command
{
    protected $signature = 'app:scrape-reddit';

    protected $description = 'Scrape Reddit for threads matching active keywords';

    public function handle(): void
    {
        $keywords = Keyword::where('is_active', true)
            ->with('project')
            ->get();

        if ($keywords->isEmpty()) {
            $this->info('No active keywords found.');

            return;
        }

        $this->info("Scraping Reddit for {$keywords->count()} active keyword(s)...");

        foreach ($keywords as $keyword) {
            $this->scrapeForKeyword($keyword);
        }

        $this->info('Done.');
    }

    protected function scrapeForKeyword(Keyword $keyword): void
    {
        $this->line("  Searching: \"{$keyword->term}\" (Project: {$keyword->project->name})");

        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Laravel:RedditLeadGen:v1.0 (by /u/lead-gen-bot)',
            ])
                ->timeout(15)
                ->get('https://www.reddit.com/search.json', [
                    'q' => $keyword->term,
                    'sort' => 'new',
                    't' => 'day',
                    'limit' => 25,
                ]);

            if (! $response->successful()) {
                $this->error("  Failed to fetch results for \"{$keyword->term}\": HTTP {$response->status()}");

                return;
            }

            $posts = $response->json('data.children', []);

            $newCount = 0;

            foreach ($posts as $post) {
                $data = $post['data'] ?? [];

                if (empty($data['id'])) {
                    continue;
                }

                // Skip if already tracked
                if (RedditThread::where('reddit_id', $data['id'])->exists()) {
                    continue;
                }

                $thread = RedditThread::create([
                    'project_id' => $keyword->project_id,
                    'reddit_id' => $data['id'],
                    'title' => $data['title'] ?? '',
                    'url' => 'https://www.reddit.com' . ($data['permalink'] ?? ''),
                    'subreddit' => $data['subreddit'] ?? '',
                    'author' => $data['author'] ?? '[deleted]',
                    'content' => $data['selftext'] ?? '',
                    'posted_at' => isset($data['created_utc'])
                        ? Carbon::createFromTimestamp($data['created_utc'])
                        : now(),
                    'status' => 'pending',
                ]);

                GenerateAiReplyJob::dispatch($thread);
                $newCount++;
            }

            $this->line("    Found {$newCount} new thread(s).");
        } catch (\Exception $e) {
            Log::error("RedditLeadGen: Scrape error for \"{$keyword->term}\": {$e->getMessage()}");
            $this->error("  Error scraping \"{$keyword->term}\": {$e->getMessage()}");
        }
    }
}

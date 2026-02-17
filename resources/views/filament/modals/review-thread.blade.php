<div class="space-y-4 p-2">
    {{-- Thread Info --}}
    <div class="rounded-lg bg-gray-50 dark:bg-gray-800 p-4 space-y-2">
        <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
            <span class="font-medium">r/{{ $record->subreddit }}</span>
            <span>&middot;</span>
            <span>u/{{ $record->author }}</span>
            <span>&middot;</span>
            <span>{{ $record->posted_at?->diffForHumans() ?? 'Unknown' }}</span>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
            {{ $record->title }}
        </h3>
        @if($record->content)
            <div class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-wrap max-h-48 overflow-y-auto">{{ $record->content }}</div>
        @endif
        <a href="{{ $record->url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-sm text-primary-600 hover:underline">
            Open on Reddit &rarr;
        </a>
    </div>

    {{-- Draft Reply --}}
    @if($record->draft)
        <div class="rounded-lg border border-green-200 dark:border-green-800 bg-green-50 dark:bg-green-900/20 p-4 space-y-2">
            <div class="flex items-center justify-between">
                <h4 class="font-medium text-green-800 dark:text-green-300">AI Draft Reply</h4>
                <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium bg-green-100 text-green-700 dark:bg-green-800 dark:text-green-200">
                    {{ ucfirst($record->status) }}
                </span>
            </div>
            <div class="text-sm text-gray-800 dark:text-gray-200 whitespace-pre-wrap">{{ $record->draft->content }}</div>
        </div>
    @else
        <div class="rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400 italic">No draft generated yet. Status: {{ $record->status }}</p>
        </div>
    @endif
</div>

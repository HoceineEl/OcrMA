<?php

namespace App\Filament\Resources\RedditThreads\Tables;

use App\Jobs\GenerateAiReplyJob;
use App\Models\RedditThread;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RedditThreadsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('subreddit')
                    ->prefix('r/')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('title')
                    ->limit(60)
                    ->searchable()
                    ->tooltip(fn (RedditThread $record): string => $record->title),
                TextColumn::make('project.name')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('author')
                    ->prefix('u/')
                    ->toggleable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'drafted' => 'warning',
                        'posted' => 'success',
                        'ignored' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('posted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'drafted' => 'Drafted',
                        'posted' => 'Posted',
                        'ignored' => 'Ignored',
                    ]),
                SelectFilter::make('project')
                    ->relationship('project', 'name'),
            ])
            ->recordActions([
                // View thread + draft modal
                Action::make('review')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->modalHeading(fn (RedditThread $record): string => $record->title)
                    ->modalContent(fn (RedditThread $record) => view('filament.modals.review-thread', ['record' => $record]))
                    ->modalSubmitAction(false),

                // Post Reply: copy draft to clipboard + open Reddit in new tab
                Action::make('post_reply')
                    ->label('Post Reply')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('success')
                    ->visible(fn (RedditThread $record): bool => $record->status === 'drafted' && $record->draft !== null)
                    ->extraAttributes(fn (RedditThread $record): array => [
                        'x-on:click' => "
                            \$nextTick(() => {
                                const draft = " . json_encode($record->draft?->content ?? '') . ";
                                const url = " . json_encode($record->url) . ";
                                navigator.clipboard.writeText(draft).then(() => {
                                    window.open(url, '_blank');
                                });
                            })
                        ",
                    ])
                    ->action(function (RedditThread $record): void {
                        $record->update(['status' => 'posted']);

                        Notification::make()
                            ->success()
                            ->title('Reply copied & thread opened!')
                            ->body('Paste your reply with CMD+V / CTRL+V on the Reddit page.')
                            ->send();
                    }),

                // Ignore thread
                Action::make('ignore')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (RedditThread $record): bool => $record->status !== 'ignored' && $record->status !== 'posted')
                    ->action(function (RedditThread $record): void {
                        $record->update(['status' => 'ignored']);

                        Notification::make()
                            ->warning()
                            ->title('Thread ignored')
                            ->send();
                    }),

                // Regenerate AI draft
                Action::make('regenerate')
                    ->label('Regenerate Draft')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalDescription('This will queue a new AI-generated reply for this thread.')
                    ->visible(fn (RedditThread $record): bool => in_array($record->status, ['drafted', 'pending']))
                    ->action(function (RedditThread $record): void {
                        $record->update(['status' => 'pending']);
                        $record->draft?->delete();

                        GenerateAiReplyJob::dispatch($record);

                        Notification::make()
                            ->info()
                            ->title('Draft regeneration queued')
                            ->send();
                    }),

                // Edit draft before posting
                Action::make('edit_draft')
                    ->label('Edit Draft')
                    ->icon('heroicon-o-pencil-square')
                    ->color('gray')
                    ->visible(fn (RedditThread $record): bool => $record->draft !== null)
                    ->fillForm(fn (RedditThread $record): array => [
                        'content' => $record->draft?->content,
                    ])
                    ->form([
                        Textarea::make('content')
                            ->label('Draft Reply')
                            ->required()
                            ->rows(8),
                    ])
                    ->action(function (RedditThread $record, array $data): void {
                        $record->draft->update(['content' => $data['content']]);

                        if ($record->status === 'pending') {
                            $record->update(['status' => 'drafted']);
                        }

                        Notification::make()
                            ->success()
                            ->title('Draft updated')
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

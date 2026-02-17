<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reddit_threads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('reddit_id')->unique();
            $table->string('title');
            $table->string('url');
            $table->string('subreddit');
            $table->string('author');
            $table->text('content')->nullable();
            $table->timestamp('posted_at')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();

            $table->index('status');
            $table->index('subreddit');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reddit_threads');
    }
};

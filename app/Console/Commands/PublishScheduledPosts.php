<?php

namespace App\Console\Commands;

use App\Models\Post;
use Illuminate\Console\Command;

class PublishScheduledPosts extends Command
{
    protected $signature = 'posts:publish-scheduled';

    protected $description = 'Publish scheduled posts';

    public function handle()
    {
        $posts = Post::scheduled()->get();

        if ($posts->isEmpty()) {
            $this->info('No posts to publish');
            return;
        }

        foreach ($posts as $post) {
            $post->publish();
            $this->info("Published: {$post->title}");
        }

        $this->info("Published {$posts->count()} post(s)");
    }
}

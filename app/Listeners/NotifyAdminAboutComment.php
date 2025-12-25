<?php

namespace App\Listeners;

use App\Events\CommentCreated;
use Illuminate\Support\Facades\Log;

class NotifyAdminAboutComment
{
    public function handle(CommentCreated $event): void
    {
        Log::info('New comment needs moderation', [
            'comment_id' => $event->comment->id,
            'post_id' => $event->comment->post_id,
            'author' => $event->comment->author_name,
        ]);
    }
}

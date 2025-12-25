<?php

namespace App\Listeners;

use App\Events\CommentApproved;
use Illuminate\Support\Facades\Log;

class LogCommentApproval
{
    public function handle(CommentApproved $event): void
    {
        Log::info('Comment approved', [
            'comment_id' => $event->comment->id,
            'post_id' => $event->comment->post_id,
        ]);
    }
}

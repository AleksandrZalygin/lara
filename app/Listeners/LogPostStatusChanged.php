<?php

namespace App\Listeners;

use App\Events\PostStatusChanged;
use Illuminate\Support\Facades\Log;

class LogPostStatusChanged
{
    public function handle(PostStatusChanged $event): void
    {
        Log::info('Post status changed', [
            'post_id' => $event->post->id,
            'status' => $event->post->status,
        ]);
    }
}

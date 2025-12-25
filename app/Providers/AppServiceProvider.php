<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Events\PostPublished;
use App\Events\PostStatusChanged;
use App\Events\CommentCreated;
use App\Events\CommentApproved;
use App\Listeners\LogPostPublished;
use App\Listeners\LogPostStatusChanged;
use App\Listeners\NotifyAdminAboutComment;
use App\Listeners\LogCommentApproval;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Event::listen(PostPublished::class, LogPostPublished::class);
        Event::listen(PostStatusChanged::class, LogPostStatusChanged::class);
        Event::listen(CommentCreated::class, NotifyAdminAboutComment::class);
        Event::listen(CommentApproved::class, LogCommentApproval::class);
    }
}

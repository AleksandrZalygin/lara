<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Events\CommentCreated;
use App\Events\CommentApproved;

class Comment extends Model
{
    protected $fillable = [
        'post_id',
        'author_name',
        'content',
        'is_approved',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    protected $dispatchesEvents = [
        'created' => CommentCreated::class,
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function approve(): void
    {
        $this->update(['is_approved' => true]);
        event(new CommentApproved($this));
    }

    public function reject(): void
    {
        $this->update(['is_approved' => false]);
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopePending($query)
    {
        return $query->where('is_approved', false);
    }
}

<?php

namespace App\Http\Controllers\Site;

use App\Enums\PublishStatus;
use App\Http\Controllers\Controller;
use App\Models\Post;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function show(Post $post): Response
    {
        abort_unless(
            $post->status === PublishStatus::Published && $post->published_at?->isPast(),
            404,
        );

        return Inertia::render('site/posts/Show', [
            'post' => [
                'title' => $post->title,
                'excerpt' => $post->excerpt,
                'body' => $post->body,
                'category' => $post->categoryLabel(),
                'cover_image' => $post->cover_image,
                'published_at' => $post->published_at->toIso8601String(),
            ],
        ]);
    }
}

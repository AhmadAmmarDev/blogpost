<?php

namespace App\Actions\Posts;

use App\Models\Post;
use Illuminate\Support\Str;

class CreatePostAction
{
    public function execute(array $data): Post
    {
        return Post::create([
            'title' => $data['title'],
            'slug' => Str::slug($data['title']) . '-' . time(),
            'content' => $data['content'],
            'author_id' => auth()->id(),
            'content_sanitized' => clean($data['content']), // Assuming clean helper exists or we add it
            'meta_tags' => $data['meta_tags'] ?? [],
        ]);
    }
}

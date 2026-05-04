<?php

namespace App\Actions\Posts;

use App\Models\Post;
use Illuminate\Support\Str;

class UpdatePostAction
{
    public function execute(Post $post, array $data): Post
    {
        $newSlug = Str::slug($data['title']) . '-' . $post->id;
        $oldSlugs = $post->old_slugs ?? [];

        if ($post->slug !== $newSlug && !in_array($post->slug, $oldSlugs)) {
            $oldSlugs[] = $post->slug;
        }

        $post->update([
            'title'             => $data['title'],
            'slug'              => $newSlug,
            'content'           => $data['content'],
            'content_sanitized' => clean($data['content']),
            'meta_tags'         => $data['meta_tags'] ?? [],
            'old_slugs'         => $oldSlugs,
        ]);

        return $post;
    }
}

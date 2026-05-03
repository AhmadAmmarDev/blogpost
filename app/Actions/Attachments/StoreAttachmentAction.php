<?php

namespace App\Actions\Attachments;

use App\Models\Attachment;
use App\Models\Post;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class StoreAttachmentAction
{
    public function execute(Post $post, UploadedFile $file, string $altText = null): Attachment
    {
        $extension = $file->getClientOriginalExtension();
        $fileName = Str::uuid() . '.' . $extension;
        $path = "posts/{$post->id}/{$fileName}";

        // If it's an image, re-encode it for security and performance
        if (in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
            $image = Image::read($file);
            
            // Resize if too large
            if ($image->width() > 2000) {
                $image->scale(width: 2000);
            }

            // Store as WebP for performance
            $webpPath = "posts/{$post->id}/" . Str::uuid() . ".webp";
            Storage::disk('public')->put($webpPath, (string) $image->toWebp(80));
            $path = $webpPath;
        } else {
            // Just store the file
            $path = $file->storeAs("posts/{$post->id}", $fileName, 'public');
        }

        return $post->attachments()->create([
            'uuid' => (string) Str::uuid(),
            'path' => $path,
            'alt_text' => $altText ?? $post->title,
        ]);
    }
}

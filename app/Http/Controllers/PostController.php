<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Actions\Posts\CreatePostAction;
use App\Actions\Posts\UpdatePostAction;
use App\Actions\Attachments\StoreAttachmentAction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class PostController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware('auth', except: ['index', 'show']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::with(['author', 'attachments'])->latest()->paginate(10);
        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, CreatePostAction $createPostAction, StoreAttachmentAction $storeAttachmentAction)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'attachments.*' => 'nullable|file|max:10240', // 10MB max
        ]);

        $post = $createPostAction->execute($request->only('title', 'content'));

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $storeAttachmentAction->execute($post, $file);
            }
        }

        return redirect()->route('posts.index')->with('success', __('Post created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        if (isset($post->is_old_slug) && $post->is_old_slug) {
            return redirect()->route('posts.show', $post->slug, 301);
        }

        $post->load('attachments');

        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        Gate::authorize('update', $post);
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post, UpdatePostAction $updatePostAction, StoreAttachmentAction $storeAttachmentAction)
    {
        Gate::authorize('update', $post); // Auth check FIRST before exposing validation errors

        $request->validate([
            'title'          => 'required|string|max:255',
            'content'        => 'required|string',
            'attachments.*'  => 'nullable|file|max:10240',
        ]);

        $updatePostAction->execute($post, $request->only('title', 'content'));

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $storeAttachmentAction->execute($post, $file);
            }
        }

        return redirect()->route('posts.index')->with('success', __('Post updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);
        $post->delete();
        return redirect()->route('posts.index')->with('success', __('Post deleted successfully.'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::with(['post', 'user'])->latest()->paginate(10);
        return view('admin.comments.index', compact('comments'));
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();
        return redirect()->route('admin.comments.index')->with('success', __('Comment deleted successfully.'));
    }

    public function toggleApproval(Comment $comment)
    {
        $comment->update(['is_approved' => !$comment->is_approved]);
        $status = $comment->is_approved ? 'approved' : 'unapproved';
        return redirect()->back()->with('success', __("Comment $status successfully."));
    }
}

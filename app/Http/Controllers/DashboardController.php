<?php

namespace App\Http\Controllers;

use App\Models\Post;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_posts' => Post::count(),
            'my_posts'    => Post::where('author_id', auth()->id())->count(),
        ];

        return view('dashboard', compact('stats'));
    }
}

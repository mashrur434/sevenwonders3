<?php

namespace App\Http\Controllers;

use App\Models\Blog;

class BlogController extends Controller
{
    public function show(Blog $blog)
    {
        abort_unless($blog->is_active, 404);

        return view('blogs.show', compact('blog'));
    }
}

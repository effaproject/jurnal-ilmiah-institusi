<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $type = (string) $request->query('type', 'all');

        if (! in_array($type, ['all', 'news', 'announcement'], true)) {
            $type = 'all';
        }

        $posts = Post::published()
            ->when($type === 'news', fn ($query) => $query->news())
            ->when($type === 'announcement', fn ($query) => $query->announcements())
            ->latest('published_at')
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        return view('public.posts.index', compact('posts', 'type'));
    }

    public function show(string $slug): View
    {
        $post = Post::published()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.posts.show', compact('post'));
    }
}

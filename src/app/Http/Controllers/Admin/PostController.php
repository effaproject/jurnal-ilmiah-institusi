<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', 'all');
        $status = (string) $request->query('status', 'all');

        if (! in_array($type, ['all', 'news', 'announcement'], true)) {
            $type = 'all';
        }

        if (! in_array($status, ['all', 'published', 'draft'], true)) {
            $status = 'all';
        }

        $posts = Post::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->whereLike('title', "%{$search}%")
                        ->orWhereLike('body', "%{$search}%");
                });
            })
            ->when($type !== 'all', fn ($query) => $query->where('type', $type))
            ->when($status === 'published', fn ($query) => $query->whereNotNull('published_at'))
            ->when($status === 'draft', fn ($query) => $query->whereNull('published_at'))
            ->latest('published_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', compact('posts', 'search', 'type', 'status'));
    }

    public function create(): View
    {
        return view('admin.posts.create');
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'is_published']);
        $data['slug'] = SlugGenerator::generate(Post::class, $data['title']);
        $data['published_at'] = $this->resolvePublishedAt($request, $data['published_at'] ?? null);

        if ($request->hasFile('image')) {
            $disk = config('filesystems.default');
            $data['image_path'] = $request->file('image')->store('posts', $disk);
        }

        Post::create($data);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Informasi berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'is_published']);

        if ($data['title'] !== $post->title) {
            $data['slug'] = SlugGenerator::generate(Post::class, $data['title'], $post->id);
        }

        $data['published_at'] = $this->resolvePublishedAt(
            $request,
            $data['published_at'] ?? null,
            $post->published_at,
        );

        if ($request->hasFile('image')) {
            $disk = config('filesystems.default');
            $oldImage = $post->image_path;
            $data['image_path'] = $request->file('image')->store('posts', $disk);

            if ($oldImage && Storage::disk($disk)->exists($oldImage)) {
                Storage::disk($disk)->delete($oldImage);
            }
        }

        $post->update($data);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Informasi berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $imagePath = $post->image_path;
        $post->delete();

        if ($imagePath) {
            $disk = config('filesystems.default');
            if (Storage::disk($disk)->exists($imagePath)) {
                Storage::disk($disk)->delete($imagePath);
            }
        }

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Informasi berhasil dihapus.');
    }

    protected function resolvePublishedAt(
        Request $request,
        ?string $publishedAt,
        ?Carbon $currentPublishedAt = null,
    ): ?Carbon {
        if (! $request->boolean('is_published')) {
            return null;
        }

        if ($publishedAt) {
            return Carbon::parse($publishedAt);
        }

        return $currentPublishedAt ?? now();
    }
}

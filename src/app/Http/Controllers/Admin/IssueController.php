<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIssueRequest;
use App\Http\Requests\UpdateIssueRequest;
use App\Models\Issue;
use App\Models\Journal;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class IssueController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $journalId = $request->query('journal_id');
        $status = (string) $request->query('status', 'all');

        $issues = Issue::query()
            ->with('journal')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->whereLike('title', "%{$search}%")
                        ->orWhereHas('journal', fn ($jq) => $jq->whereLike('name', "%{$search}%"));
                });
            })
            ->when($journalId !== null && $journalId !== '', fn ($query) => $query->where('journal_id', $journalId))
            ->when($status === 'published', fn ($query) => $query->where('is_published', true))
            ->when($status === 'draft', fn ($query) => $query->where('is_published', false))
            ->latest('year')
            ->latest('volume')
            ->latest('number')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $journals = Journal::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.issues.index', compact('issues', 'journals', 'search', 'journalId', 'status'));
    }

    public function create(): View
    {
        $journals = Journal::query()->orderBy('name')->get(['id', 'name', 'is_active']);

        return view('admin.issues.create', compact('journals'));
    }

    public function store(StoreIssueRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('cover');
        $data['slug'] = SlugGenerator::generate(Issue::class, $data['title']);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('cover')) {
            $disk = config('filesystems.default');
            $data['cover_path'] = $request->file('cover')->store('issues', $disk);
        }

        Issue::create($data);

        return redirect()
            ->route('admin.issues.index')
            ->with('status', 'Edisi berhasil ditambahkan.');
    }

    public function edit(Issue $issue): View
    {
        $journals = Journal::query()->orderBy('name')->get(['id', 'name', 'is_active']);

        return view('admin.issues.edit', compact('issue', 'journals'));
    }

    public function update(UpdateIssueRequest $request, Issue $issue): RedirectResponse
    {
        $data = $request->safe()->except('cover');
        $data['is_published'] = $request->boolean('is_published');

        if ($data['title'] !== $issue->title) {
            $data['slug'] = SlugGenerator::generate(Issue::class, $data['title'], $issue->id);
        }

        if ($request->hasFile('cover')) {
            $disk = config('filesystems.default');
            $oldCover = $issue->cover_path;
            $data['cover_path'] = $request->file('cover')->store('issues', $disk);

            if ($oldCover && Storage::disk($disk)->exists($oldCover)) {
                Storage::disk($disk)->delete($oldCover);
            }
        }

        $issue->update($data);

        return redirect()
            ->route('admin.issues.index')
            ->with('status', 'Edisi berhasil diperbarui.');
    }

    public function destroy(Issue $issue): RedirectResponse
    {
        $coverPath = $issue->cover_path;
        $issue->delete();

        if ($coverPath) {
            $disk = config('filesystems.default');
            if (Storage::disk($disk)->exists($coverPath)) {
                Storage::disk($disk)->delete($coverPath);
            }
        }

        return redirect()
            ->route('admin.issues.index')
            ->with('status', 'Edisi berhasil dihapus.');
    }
}

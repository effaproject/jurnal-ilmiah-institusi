<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJournalRequest;
use App\Http\Requests\UpdateJournalRequest;
use App\Models\Journal;
use App\Support\SlugGenerator;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class JournalController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');

        $journals = Journal::query()
            ->withCount('issues')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->whereLike('name', "%{$search}%")
                        ->orWhereLike('issn', "%{$search}%")
                        ->orWhereLike('e_issn', "%{$search}%")
                        ->orWhereLike('editor_in_chief', "%{$search}%");
                });
            })
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.journals.index', compact('journals', 'search', 'status'));
    }

    public function create(): View
    {
        return view('admin.journals.create');
    }

    public function store(StoreJournalRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('cover');
        $data['slug'] = SlugGenerator::generate(Journal::class, $data['name']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('cover')) {
            $disk = config('filesystems.default');
            $data['cover_path'] = $request->file('cover')->store('journals', $disk);
        }

        Journal::create($data);

        return redirect()
            ->route('admin.journals.index')
            ->with('status', 'Jurnal berhasil ditambahkan.');
    }

    public function edit(Journal $journal): View
    {
        $journal->loadCount('issues');

        return view('admin.journals.edit', compact('journal'));
    }

    public function update(UpdateJournalRequest $request, Journal $journal): RedirectResponse
    {
        $data = $request->safe()->except('cover');
        $data['is_active'] = $request->boolean('is_active');

        if ($data['name'] !== $journal->name) {
            $data['slug'] = SlugGenerator::generate(Journal::class, $data['name'], $journal->id);
        }

        if ($request->hasFile('cover')) {
            $disk = config('filesystems.default');
            $oldCover = $journal->cover_path;
            $data['cover_path'] = $request->file('cover')->store('journals', $disk);

            if ($oldCover && Storage::disk($disk)->exists($oldCover)) {
                Storage::disk($disk)->delete($oldCover);
            }
        }

        $journal->update($data);

        return redirect()
            ->route('admin.journals.index')
            ->with('status', 'Jurnal berhasil diperbarui.');
    }

    public function destroy(Journal $journal): RedirectResponse
    {
        $issueCount = $journal->issues()->count();

        if ($issueCount > 0) {
            return redirect()
                ->route('admin.journals.index')
                ->with('error', "Jurnal \"{$journal->name}\" tidak dapat dihapus karena masih memiliki {$issueCount} edisi. Hapus atau pindahkan edisi terlebih dahulu.");
        }

        $coverPath = $journal->cover_path;

        try {
            $journal->delete();
        } catch (QueryException) {
            return redirect()
                ->route('admin.journals.index')
                ->with('error', "Jurnal \"{$journal->name}\" tidak dapat dihapus karena masih terkait dengan data edisi.");
        }

        if ($coverPath) {
            $disk = config('filesystems.default');
            if (Storage::disk($disk)->exists($coverPath)) {
                Storage::disk($disk)->delete($coverPath);
            }
        }

        return redirect()
            ->route('admin.journals.index')
            ->with('status', 'Jurnal berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JournalController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $journals = Journal::active()
            ->withCount(['issues' => fn ($query) => $query->published()])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->whereLike('name', "%{$search}%")
                        ->orWhereLike('issn', "%{$search}%")
                        ->orWhereLike('e_issn', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('public.journals.index', compact('journals', 'search'));
    }

    public function show(Request $request, string $slug): View
    {
        $journal = Journal::active()
            ->where('slug', $slug)
            ->firstOrFail();

        $selectedYear = $request->query('year');
        $selectedYear = is_numeric($selectedYear) ? (int) $selectedYear : null;

        $availableYears = $journal->issues()
            ->published()
            ->select('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $issues = $journal->issues()
            ->published()
            ->when($selectedYear !== null, fn ($query) => $query->where('year', $selectedYear))
            ->orderByDesc('year')
            ->orderByDesc('volume')
            ->orderByDesc('number')
            ->get();

        return view('public.journals.show', compact('journal', 'issues', 'availableYears', 'selectedYear'));
    }
}

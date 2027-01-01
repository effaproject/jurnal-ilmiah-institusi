<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use Illuminate\View\View;

class IssueController extends Controller
{
    public function show(string $slug): View
    {
        $issue = Issue::with('journal')
            ->published()
            ->whereHas('journal', fn ($query) => $query->active())
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.issues.show', compact('issue'));
    }
}

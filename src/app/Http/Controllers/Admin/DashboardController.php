<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Issue;
use App\Models\Journal;
use App\Models\Post;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'journals' => Journal::count(),
            'activeJournals' => Journal::active()->count(),
            'issues' => Issue::count(),
            'publishedIssues' => Issue::published()->count(),
            'news' => Post::news()->count(),
            'announcements' => Post::announcements()->count(),
        ];

        $latestIssues = Issue::with('journal')
            ->latest('published_date')
            ->latest('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'latestIssues'));
    }
}

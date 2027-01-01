<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Issue;
use App\Models\Journal;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $siteSettings = SiteSetting::query()->pluck('value', 'key')->all();

        $featuredJournals = Journal::active()
            ->withCount(['issues' => fn ($query) => $query->published()])
            ->latest('id')
            ->take(3)
            ->get();

        $latestIssues = Issue::with('journal')
            ->published()
            ->whereHas('journal', fn ($query) => $query->active())
            ->latest('published_date')
            ->latest('id')
            ->take(3)
            ->get();

        $latestNews = Post::news()
            ->published()
            ->latest('published_at')
            ->take(3)
            ->get();

        $latestAnnouncements = Post::announcements()
            ->published()
            ->latest('published_at')
            ->take(3)
            ->get();

        $studyProgramCount = StudyProgram::count();
        $studyPrograms = StudyProgram::query()->orderBy('name')->take(4)->get();
        $facilityCount = Facility::count();
        $facilities = Facility::query()->orderBy('name')->take(4)->get();

        return view('public.home', compact(
            'siteSettings',
            'featuredJournals',
            'latestIssues',
            'latestNews',
            'latestAnnouncements',
            'studyProgramCount',
            'studyPrograms',
            'facilityCount',
            'facilities',
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $studyPrograms = StudyProgram::query()
            ->orderBy('level')
            ->orderBy('name')
            ->get();

        return view('public.study-programs.index', compact('studyPrograms'));
    }
}

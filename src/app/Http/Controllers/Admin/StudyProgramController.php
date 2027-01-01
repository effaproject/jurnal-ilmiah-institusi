<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudyProgramRequest;
use App\Http\Requests\UpdateStudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $level = trim((string) $request->query('level', 'all'));

        if ($level === '') {
            $level = 'all';
        }

        $studyPrograms = StudyProgram::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->whereLike('name', "%{$search}%")
                        ->orWhereLike('level', "%{$search}%")
                        ->orWhereLike('description', "%{$search}%");
                });
            })
            ->when($level !== 'all', fn ($query) => $query->where('level', $level))
            ->orderBy('level')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', compact('studyPrograms', 'search', 'level'));
    }

    public function create(): View
    {
        return view('admin.study-programs.create');
    }

    public function store(StoreStudyProgramRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['slug'] = SlugGenerator::generate(StudyProgram::class, $data['name'], null, 170);

        if ($request->hasFile('image')) {
            $disk = config('filesystems.default');
            $data['image_path'] = $request->file('image')->store('study-programs', $disk);
        }

        StudyProgram::create($data);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.edit', compact('studyProgram'));
    }

    public function update(UpdateStudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($data['name'] !== $studyProgram->name) {
            $data['slug'] = SlugGenerator::generate(
                StudyProgram::class,
                $data['name'],
                $studyProgram->id,
                170,
            );
        }

        if ($request->hasFile('image')) {
            $disk = config('filesystems.default');
            $oldImage = $studyProgram->image_path;
            $data['image_path'] = $request->file('image')->store('study-programs', $disk);

            if ($oldImage && Storage::disk($disk)->exists($oldImage)) {
                Storage::disk($disk)->delete($oldImage);
            }
        }

        $studyProgram->update($data);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $imagePath = $studyProgram->image_path;
        $studyProgram->delete();

        if ($imagePath) {
            $disk = config('filesystems.default');
            if (Storage::disk($disk)->exists($imagePath)) {
                Storage::disk($disk)->delete($imagePath);
            }
        }

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil dihapus.');
    }
}

@extends('layouts.admin')

@section('title', 'Ubah Program Studi')
@section('heading', 'Ubah Program Studi')

@section('content')
    <div class="max-w-3xl bg-white border border-slate-200 rounded-xl p-5 sm:p-6">
        <div class="mb-5 pb-4 border-b border-slate-200">
            <p class="text-sm font-medium text-slate-900">{{ $studyProgram->name }}</p>
            <p class="text-xs text-slate-500">Slug: <code>{{ $studyProgram->slug }}</code></p>
        </div>

        <form method="POST" action="{{ route('admin.study-programs.update', $studyProgram) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            @include('admin.study-programs._form', ['studyProgram' => $studyProgram])

            <div class="flex items-center gap-3 pt-2 border-t border-slate-200">
                <button
                    type="submit"
                    class="rounded-lg bg-slate-900 px-5 py-2 text-sm font-medium text-white hover:bg-slate-800 cursor-pointer"
                >
                    Perbarui Program Studi
                </button>
                <a
                    href="{{ route('admin.study-programs.index') }}"
                    class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection

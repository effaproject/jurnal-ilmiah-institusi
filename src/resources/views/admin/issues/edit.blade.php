@extends('layouts.admin')

@section('title', 'Ubah Edisi')
@section('heading', 'Ubah Edisi')

@section('content')
    <div class="max-w-3xl bg-white border border-slate-200 rounded-xl p-5 sm:p-6">
        <div class="mb-5 pb-4 border-b border-slate-200">
            <p class="text-sm font-medium text-slate-900">{{ $issue->title }}</p>
            <p class="text-xs text-slate-500">Slug: <code>{{ $issue->slug }}</code></p>
        </div>

        <form method="POST" action="{{ route('admin.issues.update', $issue) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            @include('admin.issues._form', ['issue' => $issue])

            <div class="flex items-center gap-3 pt-2 border-t border-slate-200">
                <button
                    type="submit"
                    class="rounded-lg bg-slate-900 px-5 py-2 text-sm font-medium text-white hover:bg-slate-800 cursor-pointer"
                >
                    Perbarui Edisi
                </button>
                <a
                    href="{{ route('admin.issues.index') }}"
                    class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection

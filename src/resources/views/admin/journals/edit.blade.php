@extends('layouts.admin')

@section('title', 'Ubah Jurnal')
@section('heading', 'Ubah Jurnal')

@section('content')
    <div class="max-w-3xl bg-white border border-slate-200 rounded-xl p-5 sm:p-6">
        <div class="mb-5 pb-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <p class="text-sm font-medium text-slate-900">{{ $journal->name }}</p>
                <p class="text-xs text-slate-500">Slug: <code>{{ $journal->slug }}</code> &middot; {{ $journal->issues_count }} edisi</p>
            </div>
            <a
                href="{{ route('admin.issues.index', ['journal_id' => $journal->id]) }}"
                class="text-xs font-medium text-slate-700 hover:text-slate-900 underline"
            >
                Kelola edisi jurnal ini &rarr;
            </a>
        </div>

        <form method="POST" action="{{ route('admin.journals.update', $journal) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            @include('admin.journals._form', ['journal' => $journal])

            <div class="flex items-center gap-3 pt-2 border-t border-slate-200">
                <button
                    type="submit"
                    class="rounded-lg bg-slate-900 px-5 py-2 text-sm font-medium text-white hover:bg-slate-800 cursor-pointer"
                >
                    Perbarui Jurnal
                </button>
                <a
                    href="{{ route('admin.journals.index') }}"
                    class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection

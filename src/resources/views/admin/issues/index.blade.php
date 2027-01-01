@extends('layouts.admin')

@section('title', 'Manajemen Edisi')
@section('heading', 'Manajemen Edisi')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
        <div>
            <p class="text-sm text-slate-600">
                Kelola edisi terbit dan draf untuk setiap jurnal ilmiah institusi.
            </p>
        </div>
        <a
            href="{{ route('admin.issues.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 transition shrink-0"
        >
            + Tambah Edisi
        </a>
    </div>

    <form method="GET" action="{{ route('admin.issues.index') }}" class="bg-white border border-slate-200 rounded-xl p-4 mb-5">
        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-4">
                <label for="q" class="sr-only">Cari edisi</label>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari judul edisi atau nama jurnal..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                >
            </div>
            <div class="sm:col-span-3">
                <label for="journal_id" class="sr-only">Filter jurnal</label>
                <select
                    id="journal_id"
                    name="journal_id"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                >
                    <option value="">Semua Jurnal</option>
                    @foreach ($journals as $journal)
                        <option value="{{ $journal->id }}" @selected((string) $journalId === (string) $journal->id)>
                            {{ $journal->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <label for="status" class="sr-only">Filter status</label>
                <select
                    id="status"
                    name="status"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                >
                    <option value="all" @selected($status === 'all')>Semua Status</option>
                    <option value="published" @selected($status === 'published')>Terbit</option>
                    <option value="draft" @selected($status === 'draft')>Draf</option>
                </select>
            </div>
            <div class="sm:col-span-3 flex gap-2">
                <button
                    type="submit"
                    class="flex-1 rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 cursor-pointer"
                >
                    Cari
                </button>
                @if ($search !== '' || ($journalId !== null && $journalId !== '') || $status !== 'all')
                    <a
                        href="{{ route('admin.issues.index') }}"
                        class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </form>

    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-medium">Edisi</th>
                        <th class="px-4 py-3 font-medium">Jurnal</th>
                        <th class="px-4 py-3 font-medium">Vol / No / Tahun</th>
                        <th class="px-4 py-3 font-medium">Tanggal Terbit</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($issues as $issue)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($issue->cover_url)
                                        <img
                                            src="{{ $issue->cover_url }}"
                                            alt="Sampul {{ $issue->title }}"
                                            class="h-12 w-9 rounded object-cover border border-slate-200 shrink-0"
                                        >
                                    @else
                                        <div class="h-12 w-9 rounded bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] text-slate-400 shrink-0">
                                            No Img
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-medium text-slate-900">{{ $issue->title }}</p>
                                        @if ($issue->pdf_url)
                                            <a
                                                href="{{ $issue->pdf_url }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="text-xs text-slate-500 underline hover:text-slate-900"
                                            >
                                                Tautan PDF
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $issue->journal->name }}</td>
                            <td class="px-4 py-3 text-slate-600">
                                Vol. {{ $issue->volume }} No. {{ $issue->number }} ({{ $issue->year }})
                            </td>
                            <td class="px-4 py-3 text-slate-600">
                                {{ $issue->published_date ? $issue->published_date->format('d/m/Y') : '-' }}
                            </td>
                            <td class="px-4 py-3">
                                @if ($issue->is_published)
                                    <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-emerald-100 text-emerald-800">
                                        Terbit
                                    </span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-amber-100 text-amber-800">
                                        Draf
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a
                                        href="{{ route('admin.issues.edit', $issue) }}"
                                        class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                    >
                                        Ubah
                                    </a>
                                    <button
                                        type="button"
                                        @click="openDelete(@js(route('admin.issues.destroy', $issue)), @js($issue->title))"
                                        class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50 cursor-pointer"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                                Belum ada data edisi yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($issues->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">
                {{ $issues->links() }}
            </div>
        @endif
    </div>
@endsection

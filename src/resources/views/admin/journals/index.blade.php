@extends('layouts.admin')

@section('title', 'Manajemen Jurnal')
@section('heading', 'Manajemen Jurnal')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
        <div>
            <p class="text-sm text-slate-600">
                Kelola katalog jurnal ilmiah institusi beserta informasi ISSN dan status aktifnya.
            </p>
        </div>
        <a
            href="{{ route('admin.journals.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 transition shrink-0"
        >
            + Tambah Jurnal
        </a>
    </div>

    <form method="GET" action="{{ route('admin.journals.index') }}" class="bg-white border border-slate-200 rounded-xl p-4 mb-5">
        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-6">
                <label for="q" class="sr-only">Cari jurnal</label>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari nama jurnal, ISSN, e-ISSN, atau ketua penyunting..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                >
            </div>
            <div class="sm:col-span-3">
                <label for="status" class="sr-only">Filter status</label>
                <select
                    id="status"
                    name="status"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                >
                    <option value="all" @selected($status === 'all')>Semua Status</option>
                    <option value="active" @selected($status === 'active')>Aktif</option>
                    <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
                </select>
            </div>
            <div class="sm:col-span-3 flex gap-2">
                <button
                    type="submit"
                    class="flex-1 rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 cursor-pointer"
                >
                    Cari
                </button>
                @if ($search !== '' || $status !== 'all')
                    <a
                        href="{{ route('admin.journals.index') }}"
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
                        <th class="px-4 py-3 font-medium">Jurnal</th>
                        <th class="px-4 py-3 font-medium">ISSN / e-ISSN</th>
                        <th class="px-4 py-3 font-medium">Ketua Penyunting</th>
                        <th class="px-4 py-3 font-medium">Edisi</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($journals as $journal)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($journal->cover_url)
                                        <img
                                            src="{{ $journal->cover_url }}"
                                            alt="Sampul {{ $journal->name }}"
                                            class="h-12 w-9 rounded object-cover border border-slate-200 shrink-0"
                                        >
                                    @else
                                        <div class="h-12 w-9 rounded bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] text-slate-400 shrink-0">
                                            No Img
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-medium text-slate-900">{{ $journal->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $journal->frequency }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-600 text-xs">
                                <div>ISSN: {{ $journal->issn ?: '-' }}</div>
                                <div>e-ISSN: {{ $journal->e_issn ?: '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $journal->editor_in_chief }}</td>
                            <td class="px-4 py-3 text-slate-700">
                                <a
                                    href="{{ route('admin.issues.index', ['journal_id' => $journal->id]) }}"
                                    class="text-slate-900 underline decoration-slate-300 hover:decoration-slate-900"
                                >
                                    {{ $journal->issues_count }} edisi
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                @if ($journal->is_active)
                                    <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-emerald-100 text-emerald-800">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-slate-200 text-slate-700">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a
                                        href="{{ route('admin.journals.edit', $journal) }}"
                                        class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                    >
                                        Ubah
                                    </a>
                                    <button
                                        type="button"
                                        @click="openDelete(@js(route('admin.journals.destroy', $journal)), @js($journal->name))"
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
                                Belum ada data jurnal yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($journals->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">
                {{ $journals->links() }}
            </div>
        @endif
    </div>
@endsection

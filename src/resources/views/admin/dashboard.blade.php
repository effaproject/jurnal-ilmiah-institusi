@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-sm font-medium text-slate-500">Total Jurnal</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['journals'] }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $stats['activeJournals'] }} jurnal aktif</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-sm font-medium text-slate-500">Total Edisi</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['issues'] }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $stats['publishedIssues'] }} edisi terbit</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-sm font-medium text-slate-500">Jumlah Berita</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['news'] }}</p>
            <p class="mt-1 text-xs text-slate-500">Termasuk draf dan terbit</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-sm font-medium text-slate-500">Jumlah Pengumuman</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['announcements'] }}</p>
            <p class="mt-1 text-xs text-slate-500">Termasuk draf dan terbit</p>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="text-base font-semibold text-slate-900">Edisi Terbaru</h2>
            <p class="text-xs text-slate-500">Lima edisi paling baru yang tercatat di sistem.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-medium">Jurnal</th>
                        <th class="px-5 py-3 font-medium">Edisi</th>
                        <th class="px-5 py-3 font-medium">Volume / Nomor</th>
                        <th class="px-5 py-3 font-medium">Tahun</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($latestIssues as $issue)
                        <tr>
                            <td class="px-5 py-3 text-slate-900 font-medium">
                                {{ $issue->journal->name }}
                            </td>
                            <td class="px-5 py-3 text-slate-700">
                                {{ $issue->title }}
                            </td>
                            <td class="px-5 py-3 text-slate-600">
                                Vol. {{ $issue->volume }} No. {{ $issue->number }}
                            </td>
                            <td class="px-5 py-3 text-slate-600">
                                {{ $issue->year }}
                            </td>
                            <td class="px-5 py-3">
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-6 text-center text-slate-500">
                                Belum ada data edisi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

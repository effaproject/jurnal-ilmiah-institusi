@extends('layouts.admin')

@section('title', 'Program Studi')
@section('heading', 'Manajemen Program Studi')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
        <p class="text-sm text-slate-600">
            Kelola daftar program studi beserta jenjang dan deskripsinya yang tampil di portal publik.
        </p>
        <a
            href="{{ route('admin.study-programs.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 transition shrink-0"
        >
            + Tambah Program Studi
        </a>
    </div>

    <form method="GET" action="{{ route('admin.study-programs.index') }}" class="bg-white border border-slate-200 rounded-xl p-4 mb-5">
        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-7">
                <label for="q" class="sr-only">Cari program studi</label>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari nama, jenjang, atau deskripsi program studi..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                >
            </div>
            <div class="sm:col-span-3">
                <label for="level" class="sr-only">Filter jenjang</label>
                <select
                    id="level"
                    name="level"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                >
                    <option value="all" @selected($level === 'all')>Semua Jenjang</option>
                    @foreach (['D3', 'D4', 'S1', 'S2'] as $levelOption)
                        <option value="{{ $levelOption }}" @selected($level === $levelOption)>{{ $levelOption }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2 flex gap-2">
                <button
                    type="submit"
                    class="flex-1 rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 cursor-pointer"
                >
                    Cari
                </button>
                @if ($search !== '' || $level !== 'all')
                    <a
                        href="{{ route('admin.study-programs.index') }}"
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
                        <th class="px-4 py-3 font-medium">Program Studi</th>
                        <th class="px-4 py-3 font-medium">Jenjang</th>
                        <th class="px-4 py-3 font-medium">Deskripsi</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($studyPrograms as $studyProgram)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($studyProgram->image_url)
                                        <img
                                            src="{{ $studyProgram->image_url }}"
                                            alt="Gambar {{ $studyProgram->name }}"
                                            class="h-12 w-16 rounded object-cover border border-slate-200 shrink-0"
                                        >
                                    @else
                                        <div class="h-12 w-16 rounded bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] text-slate-400 shrink-0">
                                            No Img
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-medium text-slate-900 max-w-[220px] truncate">{{ $studyProgram->name }}</p>
                                        <p class="text-xs text-slate-500 truncate">/{{ $studyProgram->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-primary-container text-on-primary-container">
                                    {{ $studyProgram->level }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <p class="max-w-xs truncate text-slate-600">{{ $studyProgram->description }}</p>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a
                                        href="{{ route('admin.study-programs.edit', $studyProgram) }}"
                                        class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                    >
                                        Ubah
                                    </a>
                                    <button
                                        type="button"
                                        @click="openDelete(@js(route('admin.study-programs.destroy', $studyProgram)), @js($studyProgram->name))"
                                        class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50 cursor-pointer"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-500">
                                Belum ada program studi yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($studyPrograms->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">
                {{ $studyPrograms->links() }}
            </div>
        @endif
    </div>
@endsection

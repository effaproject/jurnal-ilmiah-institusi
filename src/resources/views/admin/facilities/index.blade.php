@extends('layouts.admin')

@section('title', 'Fasilitas')
@section('heading', 'Manajemen Fasilitas')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
        <p class="text-sm text-slate-600">
            Kelola daftar fasilitas kampus beserta foto dan deskripsinya yang tampil di portal publik.
        </p>
        <a
            href="{{ route('admin.facilities.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 transition shrink-0"
        >
            + Tambah Fasilitas
        </a>
    </div>

    <form method="GET" action="{{ route('admin.facilities.index') }}" class="bg-white border border-slate-200 rounded-xl p-4 mb-5">
        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-9">
                <label for="q" class="sr-only">Cari fasilitas</label>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari nama atau deskripsi fasilitas..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                >
            </div>
            <div class="sm:col-span-3 flex gap-2">
                <button
                    type="submit"
                    class="flex-1 rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 cursor-pointer"
                >
                    Cari
                </button>
                @if ($search !== '')
                    <a
                        href="{{ route('admin.facilities.index') }}"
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
                        <th class="px-4 py-3 font-medium">Fasilitas</th>
                        <th class="px-4 py-3 font-medium">Deskripsi</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($facilities as $facility)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($facility->image_url)
                                        <img
                                            src="{{ $facility->image_url }}"
                                            alt="Foto {{ $facility->name }}"
                                            class="h-12 w-16 rounded object-cover border border-slate-200 shrink-0"
                                        >
                                    @else
                                        <div class="h-12 w-16 rounded bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] text-slate-400 shrink-0">
                                            No Img
                                        </div>
                                    @endif
                                    <p class="font-medium text-slate-900 max-w-[240px] truncate">{{ $facility->name }}</p>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <p class="max-w-md truncate text-slate-600">{{ $facility->description }}</p>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a
                                        href="{{ route('admin.facilities.edit', $facility) }}"
                                        class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                    >
                                        Ubah
                                    </a>
                                    <button
                                        type="button"
                                        @click="openDelete(@js(route('admin.facilities.destroy', $facility)), @js($facility->name))"
                                        class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50 cursor-pointer"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-8 text-center text-slate-500">
                                Belum ada fasilitas yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($facilities->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">
                {{ $facilities->links() }}
            </div>
        @endif
    </div>
@endsection

@extends('layouts.admin')

@section('title', 'Berita & Pengumuman')
@section('heading', 'Berita & Pengumuman')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
        <p class="text-sm text-slate-600">
            Kelola berita dan pengumuman institusi. Konten berstatus terbit tampil di halaman informasi publik.
        </p>
        <a
            href="{{ route('admin.posts.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 transition shrink-0"
        >
            + Tambah Informasi
        </a>
    </div>

    <form method="GET" action="{{ route('admin.posts.index') }}" class="bg-white border border-slate-200 rounded-xl p-4 mb-5">
        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-6">
                <label for="q" class="sr-only">Cari informasi</label>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari judul atau isi informasi..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                >
            </div>
            <div class="sm:col-span-2">
                <label for="type" class="sr-only">Filter jenis</label>
                <select
                    id="type"
                    name="type"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                >
                    <option value="all" @selected($type === 'all')>Semua Jenis</option>
                    <option value="news" @selected($type === 'news')>Berita</option>
                    <option value="announcement" @selected($type === 'announcement')>Pengumuman</option>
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
            <div class="sm:col-span-2 flex gap-2">
                <button
                    type="submit"
                    class="flex-1 rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 cursor-pointer"
                >
                    Cari
                </button>
                @if ($search !== '' || $type !== 'all' || $status !== 'all')
                    <a
                        href="{{ route('admin.posts.index') }}"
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
                        <th class="px-4 py-3 font-medium">Informasi</th>
                        <th class="px-4 py-3 font-medium">Jenis</th>
                        <th class="px-4 py-3 font-medium">Tanggal Terbit</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($posts as $post)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($post->image_url)
                                        <img
                                            src="{{ $post->image_url }}"
                                            alt="Gambar {{ $post->title }}"
                                            class="h-12 w-16 rounded object-cover border border-slate-200 shrink-0"
                                        >
                                    @else
                                        <div class="h-12 w-16 rounded bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] text-slate-400 shrink-0">
                                            No Img
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-medium text-slate-900 max-w-xs truncate">{{ $post->title }}</p>
                                        <p class="text-xs text-slate-500 truncate">/{{ $post->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                @if ($post->type === 'announcement')
                                    <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-amber-100 text-amber-800">
                                        Pengumuman
                                    </span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-sky-100 text-sky-800">
                                        Berita
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-600 text-xs">
                                {{ $post->published_at?->translatedFormat('d M Y H:i') ?? '—' }}
                            </td>
                            <td class="px-4 py-3">
                                @if ($post->published_at)
                                    <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-emerald-100 text-emerald-800">
                                        Terbit
                                    </span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-slate-200 text-slate-700">
                                        Draf
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a
                                        href="{{ route('admin.posts.edit', $post) }}"
                                        class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                    >
                                        Ubah
                                    </a>
                                    <button
                                        type="button"
                                        @click="openDelete(@js(route('admin.posts.destroy', $post)), @js($post->title))"
                                        class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50 cursor-pointer"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                                Belum ada berita atau pengumuman yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($posts->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
@endsection

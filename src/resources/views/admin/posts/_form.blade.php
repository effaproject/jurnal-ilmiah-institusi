@php
    $isEdit = isset($post);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label for="type" class="block text-sm font-medium text-slate-700 mb-1">
            Jenis Informasi <span class="text-red-600">*</span>
        </label>
        <select
            id="type"
            name="type"
            required
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('type') ? 'border-red-500' : 'border-slate-300' }}"
        >
            <option value="news" @selected(old('type', $post->type ?? 'news') === 'news')>Berita</option>
            <option value="announcement" @selected(old('type', $post->type ?? 'news') === 'announcement')>Pengumuman</option>
        </select>
        @error('type')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="published_at" class="block text-sm font-medium text-slate-700 mb-1">
            Tanggal Terbit
        </label>
        <input
            id="published_at"
            name="published_at"
            type="date"
            value="{{ old('published_at', isset($post) && $post->published_at ? $post->published_at->format('Y-m-d') : '') }}"
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('published_at') ? 'border-red-500' : 'border-slate-300' }}"
        >
        <p class="mt-1 text-xs text-slate-500">Kosongkan dan jangan centang terbit untuk menyimpan sebagai draf.</p>
        @error('published_at')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="title" class="block text-sm font-medium text-slate-700 mb-1">
            Judul <span class="text-red-600">*</span>
        </label>
        <input
            id="title"
            name="title"
            type="text"
            maxlength="200"
            value="{{ old('title', $post->title ?? '') }}"
            required
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('title') ? 'border-red-500' : 'border-slate-300' }}"
        >
        @error('title')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="body" class="block text-sm font-medium text-slate-700 mb-1">
            Isi Informasi <span class="text-red-600">*</span>
        </label>
        <textarea
            id="body"
            name="body"
            rows="10"
            required
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('body') ? 'border-red-500' : 'border-slate-300' }}"
        >{{ old('body', $post->body ?? '') }}</textarea>
        @error('body')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="image" class="block text-sm font-medium text-slate-700 mb-1">
            Gambar Utama
        </label>
        <input
            id="image"
            name="image"
            type="file"
            accept=".jpg,.jpeg,.png,.webp"
            class="w-full rounded-lg border px-3 py-1.5 text-sm file:mr-3 file:rounded file:border-0 file:bg-slate-100 file:px-3 file:py-1 file:text-xs file:font-medium file:text-slate-700 {{ $errors->has('image') ? 'border-red-500' : 'border-slate-300' }}"
        >
        <p class="mt-1 text-xs text-slate-500">Format: jpg, jpeg, png, webp. Maksimal 2 MB.</p>
        @error('image')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror

        @if ($isEdit && $post->image_url)
            <div class="mt-2 flex items-center gap-3">
                <img
                    src="{{ $post->image_url }}"
                    alt="Gambar {{ $post->title }}"
                    class="h-16 w-24 rounded object-cover border border-slate-200"
                >
                <span class="text-xs text-slate-500">Gambar saat ini. Unggah baru untuk mengganti.</span>
            </div>
        @endif
    </div>

    <div class="md:col-span-2 pt-1">
        <label class="inline-flex items-center gap-2 cursor-pointer">
            <input
                type="checkbox"
                name="is_published"
                value="1"
                @checked(old('is_published', isset($post) ? $post->published_at !== null : false))
                class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900"
            >
            <span class="text-sm font-medium text-slate-700">Terbitkan sekarang (tampilkan di portal publik)</span>
        </label>
    </div>
</div>

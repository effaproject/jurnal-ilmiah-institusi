@php
    $isEdit = isset($issue);
    $maxYear = (int) date('Y') + 1;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label for="journal_id" class="block text-sm font-medium text-slate-700 mb-1">
            Jurnal <span class="text-red-600">*</span>
        </label>
        <select
            id="journal_id"
            name="journal_id"
            required
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('journal_id') ? 'border-red-500' : 'border-slate-300' }}"
        >
            <option value="">-- Pilih Jurnal --</option>
            @foreach ($journals as $journal)
                <option
                    value="{{ $journal->id }}"
                    @selected((string) old('journal_id', $issue->journal_id ?? request('journal_id')) === (string) $journal->id)
                >
                    {{ $journal->name }}{{ $journal->is_active ? '' : ' (Nonaktif)' }}
                </option>
            @endforeach
        </select>
        @error('journal_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="title" class="block text-sm font-medium text-slate-700 mb-1">
            Judul / Tema Edisi <span class="text-red-600">*</span>
        </label>
        <input
            id="title"
            name="title"
            type="text"
            maxlength="200"
            value="{{ old('title', $issue->title ?? '') }}"
            required
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('title') ? 'border-red-500' : 'border-slate-300' }}"
        >
        @error('title')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="volume" class="block text-sm font-medium text-slate-700 mb-1">
            Volume <span class="text-red-600">*</span>
        </label>
        <input
            id="volume"
            name="volume"
            type="number"
            min="1"
            value="{{ old('volume', $issue->volume ?? '') }}"
            required
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('volume') ? 'border-red-500' : 'border-slate-300' }}"
        >
        @error('volume')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="number" class="block text-sm font-medium text-slate-700 mb-1">
            Nomor Edisi <span class="text-red-600">*</span>
        </label>
        <input
            id="number"
            name="number"
            type="number"
            min="1"
            value="{{ old('number', $issue->number ?? '') }}"
            required
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('number') ? 'border-red-500' : 'border-slate-300' }}"
        >
        @error('number')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="year" class="block text-sm font-medium text-slate-700 mb-1">
            Tahun <span class="text-red-600">*</span>
        </label>
        <input
            id="year"
            name="year"
            type="number"
            min="1900"
            max="{{ $maxYear }}"
            value="{{ old('year', $issue->year ?? date('Y')) }}"
            required
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('year') ? 'border-red-500' : 'border-slate-300' }}"
        >
        @error('year')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="published_date" class="block text-sm font-medium text-slate-700 mb-1">
            Tanggal Terbit
        </label>
        <input
            id="published_date"
            name="published_date"
            type="date"
            value="{{ old('published_date', isset($issue) && $issue->published_date ? $issue->published_date->format('Y-m-d') : '') }}"
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('published_date') ? 'border-red-500' : 'border-slate-300' }}"
        >
        <p class="mt-1 text-xs text-slate-500">Wajib diisi jika status edisi adalah Terbit.</p>
        @error('published_date')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="block text-sm font-medium text-slate-700 mb-1">
            Deskripsi
        </label>
        <textarea
            id="description"
            name="description"
            rows="4"
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('description') ? 'border-red-500' : 'border-slate-300' }}"
        >{{ old('description', $issue->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="pdf_url" class="block text-sm font-medium text-slate-700 mb-1">
            Tautan Berkas PDF
        </label>
        <input
            id="pdf_url"
            name="pdf_url"
            type="url"
            placeholder="https://jurnal.institusi.ac.id/files/..."
            value="{{ old('pdf_url', $issue->pdf_url ?? '') }}"
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('pdf_url') ? 'border-red-500' : 'border-slate-300' }}"
        >
        @error('pdf_url')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="cover" class="block text-sm font-medium text-slate-700 mb-1">
            Gambar Sampul
        </label>
        <input
            id="cover"
            name="cover"
            type="file"
            accept=".jpg,.jpeg,.png,.webp"
            class="w-full rounded-lg border px-3 py-1.5 text-sm file:mr-3 file:rounded file:border-0 file:bg-slate-100 file:px-3 file:py-1 file:text-xs file:font-medium file:text-slate-700 {{ $errors->has('cover') ? 'border-red-500' : 'border-slate-300' }}"
        >
        <p class="mt-1 text-xs text-slate-500">Format: jpg, jpeg, png, webp. Maksimal 2 MB.</p>
        @error('cover')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror

        @if ($isEdit && $issue->cover_url)
            <div class="mt-2 flex items-center gap-3">
                <img
                    src="{{ $issue->cover_url }}"
                    alt="Sampul {{ $issue->title }}"
                    class="h-16 w-12 rounded object-cover border border-slate-200"
                >
                <span class="text-xs text-slate-500">Sampul saat ini. Unggah baru untuk mengganti.</span>
            </div>
        @endif
    </div>

    <div class="md:col-span-2 pt-1">
        <label class="inline-flex items-center gap-2 cursor-pointer">
            <input
                type="checkbox"
                name="is_published"
                value="1"
                @checked(old('is_published', $issue->is_published ?? false))
                class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900"
            >
            <span class="text-sm font-medium text-slate-700">Terbitkan edisi (tampilkan di portal publik)</span>
        </label>
    </div>
</div>

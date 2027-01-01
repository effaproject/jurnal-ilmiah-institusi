@php
    $isEdit = isset($journal);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label for="name" class="block text-sm font-medium text-slate-700 mb-1">
            Nama Jurnal <span class="text-red-600">*</span>
        </label>
        <input
            id="name"
            name="name"
            type="text"
            maxlength="200"
            value="{{ old('name', $journal->name ?? '') }}"
            required
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('name') ? 'border-red-500' : 'border-slate-300' }}"
        >
        @error('name')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="issn" class="block text-sm font-medium text-slate-700 mb-1">
            ISSN (Cetak)
        </label>
        <input
            id="issn"
            name="issn"
            type="text"
            maxlength="9"
            placeholder="1234-5678"
            value="{{ old('issn', $journal->issn ?? '') }}"
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('issn') ? 'border-red-500' : 'border-slate-300' }}"
        >
        @error('issn')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="e_issn" class="block text-sm font-medium text-slate-700 mb-1">
            e-ISSN (Elektronik)
        </label>
        <input
            id="e_issn"
            name="e_issn"
            type="text"
            maxlength="9"
            placeholder="1234-567X"
            value="{{ old('e_issn', $journal->e_issn ?? '') }}"
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('e_issn') ? 'border-red-500' : 'border-slate-300' }}"
        >
        @error('e_issn')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="editor_in_chief" class="block text-sm font-medium text-slate-700 mb-1">
            Ketua Penyunting <span class="text-red-600">*</span>
        </label>
        <input
            id="editor_in_chief"
            name="editor_in_chief"
            type="text"
            maxlength="150"
            value="{{ old('editor_in_chief', $journal->editor_in_chief ?? '') }}"
            required
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('editor_in_chief') ? 'border-red-500' : 'border-slate-300' }}"
        >
        @error('editor_in_chief')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="frequency" class="block text-sm font-medium text-slate-700 mb-1">
            Frekuensi Terbit <span class="text-red-600">*</span>
        </label>
        <input
            id="frequency"
            name="frequency"
            type="text"
            maxlength="100"
            placeholder="Contoh: 2 kali setahun (Juni & Desember)"
            value="{{ old('frequency', $journal->frequency ?? '') }}"
            required
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('frequency') ? 'border-red-500' : 'border-slate-300' }}"
        >
        @error('frequency')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="block text-sm font-medium text-slate-700 mb-1">
            Deskripsi <span class="text-red-600">*</span>
        </label>
        <textarea
            id="description"
            name="description"
            rows="4"
            required
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('description') ? 'border-red-500' : 'border-slate-300' }}"
        >{{ old('description', $journal->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="website_url" class="block text-sm font-medium text-slate-700 mb-1">
            URL Situs Jurnal
        </label>
        <input
            id="website_url"
            name="website_url"
            type="url"
            placeholder="https://jurnal.institusi.ac.id/..."
            value="{{ old('website_url', $journal->website_url ?? '') }}"
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('website_url') ? 'border-red-500' : 'border-slate-300' }}"
        >
        @error('website_url')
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

        @if ($isEdit && $journal->cover_url)
            <div class="mt-2 flex items-center gap-3">
                <img
                    src="{{ $journal->cover_url }}"
                    alt="Sampul {{ $journal->name }}"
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
                name="is_active"
                value="1"
                @checked(old('is_active', $journal->is_active ?? true))
                class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900"
            >
            <span class="text-sm font-medium text-slate-700">Jurnal aktif (ditampilkan di portal publik)</span>
        </label>
    </div>
</div>

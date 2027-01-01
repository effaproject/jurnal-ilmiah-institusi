@php
    $isEdit = isset($studyProgram);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label for="name" class="block text-sm font-medium text-slate-700 mb-1">
            Nama Program Studi <span class="text-red-600">*</span>
        </label>
        <input
            id="name"
            name="name"
            type="text"
            maxlength="150"
            value="{{ old('name', $studyProgram->name ?? '') }}"
            required
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('name') ? 'border-red-500' : 'border-slate-300' }}"
        >
        @error('name')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="level" class="block text-sm font-medium text-slate-700 mb-1">
            Jenjang <span class="text-red-600">*</span>
        </label>
        <input
            id="level"
            name="level"
            type="text"
            maxlength="10"
            list="level-options"
            placeholder="Contoh: D3, D4, S1, S2"
            value="{{ old('level', $studyProgram->level ?? '') }}"
            required
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('level') ? 'border-red-500' : 'border-slate-300' }}"
        >
        <datalist id="level-options">
            <option value="D3"></option>
            <option value="D4"></option>
            <option value="S1"></option>
            <option value="S2"></option>
        </datalist>
        @error('level')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="image" class="block text-sm font-medium text-slate-700 mb-1">
            Gambar / Ilustrasi
        </label>
        <input
            id="image"
            name="image"
            type="file"
            accept=".jpg,.jpeg,.png,.webp"
            class="w-full rounded-lg border px-3 py-1.5 text-sm file:mr-3 file:rounded file:border-0 file:bg-slate-100 file:px-3 file:py-1 file:text-xs file:font-medium file:text-slate-700 {{ $errors->has('image') ? 'border-red-500' : 'border-slate-300' }}"
        >
        <p class="mt-1 text-xs text-slate-500">Opsional. jpg, jpeg, png, webp; maksimal 2 MB.</p>
        @error('image')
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
            rows="5"
            required
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('description') ? 'border-red-500' : 'border-slate-300' }}"
        >{{ old('description', $studyProgram->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    @if ($isEdit && $studyProgram->image_url)
        <div class="md:col-span-2 flex items-center gap-3">
            <img
                src="{{ $studyProgram->image_url }}"
                alt="Gambar {{ $studyProgram->name }}"
                class="h-20 w-32 rounded object-cover border border-slate-200"
            >
            <span class="text-xs text-slate-500">Gambar saat ini. Unggah baru untuk mengganti.</span>
        </div>
    @endif
</div>

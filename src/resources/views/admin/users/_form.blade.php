@php
    $isEdit = isset($user);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label for="name" class="block text-sm font-medium text-slate-700 mb-1">
            Nama Lengkap <span class="text-red-600">*</span>
        </label>
        <input
            id="name"
            name="name"
            type="text"
            maxlength="100"
            value="{{ old('name', $user->name ?? '') }}"
            required
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('name') ? 'border-red-500' : 'border-slate-300' }}"
        >
        @error('name')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-slate-700 mb-1">
            Email <span class="text-red-600">*</span>
        </label>
        <input
            id="email"
            name="email"
            type="email"
            maxlength="150"
            value="{{ old('email', $user->email ?? '') }}"
            required
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('email') ? 'border-red-500' : 'border-slate-300' }}"
        >
        @error('email')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="role" class="block text-sm font-medium text-slate-700 mb-1">
            Peran <span class="text-red-600">*</span>
        </label>
        <select
            id="role"
            name="role"
            required
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('role') ? 'border-red-500' : 'border-slate-300' }}"
        >
            <option value="admin" @selected(old('role', $user->role ?? 'editor') === 'admin')>Admin (kelola konten, pengguna, dan pengaturan)</option>
            <option value="editor" @selected(old('role', $user->role ?? 'editor') === 'editor')>Editor (kelola jurnal, edisi, dan konten)</option>
        </select>
        @error('role')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-slate-700 mb-1">
            Kata Sandi
            @unless ($isEdit)
                <span class="text-red-600">*</span>
            @endunless
        </label>
        <input
            id="password"
            name="password"
            type="password"
            autocomplete="new-password"
            @unless ($isEdit) required @endunless
            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('password') ? 'border-red-500' : 'border-slate-300' }}"
        >
        <p class="mt-1 text-xs text-slate-500">
            @if ($isEdit)
                Kosongkan jika tidak ingin mengubah kata sandi. Minimal 8 karakter.
            @else
                Minimal 8 karakter.
            @endif
        </p>
        @error('password')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">
            Konfirmasi Kata Sandi
            @unless ($isEdit)
                <span class="text-red-600">*</span>
            @endunless
        </label>
        <input
            id="password_confirmation"
            name="password_confirmation"
            type="password"
            autocomplete="new-password"
            @unless ($isEdit) required @endunless
            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
        >
    </div>
</div>

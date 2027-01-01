@extends('layouts.admin')

@section('title', 'Pengaturan Situs')
@section('heading', 'Pengaturan Situs')

@section('content')
    <div class="max-w-4xl">
        <p class="text-sm text-slate-600 mb-5">
            Perbarui identitas situs, konten beranda, sambutan, visi-misi, serta informasi kontak footer. Perubahan langsung tampil di portal publik.
        </p>

        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Identitas & Hero -->
            <section class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 space-y-4">
                <h2 class="text-base font-semibold text-slate-900">Identitas &amp; Bagian Hero</h2>

                <div>
                    <label for="site_name" class="block text-sm font-medium text-slate-700 mb-1">
                        Nama Situs <span class="text-red-600">*</span>
                    </label>
                    <input
                        id="site_name"
                        name="site_name"
                        type="text"
                        maxlength="150"
                        value="{{ old('site_name', $settings['site_name'] ?? '') }}"
                        required
                        class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('site_name') ? 'border-red-500' : 'border-slate-300' }}"
                    >
                    @error('site_name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="hero_title" class="block text-sm font-medium text-slate-700 mb-1">Judul Hero</label>
                    <input
                        id="hero_title"
                        name="hero_title"
                        type="text"
                        maxlength="255"
                        value="{{ old('hero_title', $settings['hero_title'] ?? '') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                    >
                    @error('hero_title')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="hero_subtitle" class="block text-sm font-medium text-slate-700 mb-1">Subjudul Hero</label>
                    <textarea
                        id="hero_subtitle"
                        name="hero_subtitle"
                        rows="3"
                        maxlength="500"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                    >{{ old('hero_subtitle', $settings['hero_subtitle'] ?? '') }}</textarea>
                    @error('hero_subtitle')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="hero_cta_label" class="block text-sm font-medium text-slate-700 mb-1">Label Tombol Hero</label>
                    <input
                        id="hero_cta_label"
                        name="hero_cta_label"
                        type="text"
                        maxlength="100"
                        value="{{ old('hero_cta_label', $settings['hero_cta_label'] ?? '') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                    >
                    @error('hero_cta_label')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            <!-- Sambutan, Visi, Misi -->
            <section class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 space-y-4">
                <h2 class="text-base font-semibold text-slate-900">Sambutan, Visi, dan Misi</h2>

                <div>
                    <label for="welcome_title" class="block text-sm font-medium text-slate-700 mb-1">Judul Sambutan</label>
                    <input
                        id="welcome_title"
                        name="welcome_title"
                        type="text"
                        maxlength="200"
                        value="{{ old('welcome_title', $settings['welcome_title'] ?? '') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                    >
                    @error('welcome_title')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="welcome_message" class="block text-sm font-medium text-slate-700 mb-1">Isi Sambutan</label>
                    <textarea
                        id="welcome_message"
                        name="welcome_message"
                        rows="6"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                    >{{ old('welcome_message', $settings['welcome_message'] ?? '') }}</textarea>
                    @error('welcome_message')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="vision" class="block text-sm font-medium text-slate-700 mb-1">Visi</label>
                    <textarea
                        id="vision"
                        name="vision"
                        rows="3"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                    >{{ old('vision', $settings['vision'] ?? '') }}</textarea>
                    @error('vision')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="mission" class="block text-sm font-medium text-slate-700 mb-1">Misi</label>
                    <textarea
                        id="mission"
                        name="mission"
                        rows="6"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                    >{{ old('mission', $settings['mission'] ?? '') }}</textarea>
                    <p class="mt-1 text-xs text-slate-500">Pisahkan setiap poin misi dengan baris baru.</p>
                    @error('mission')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            <!-- Kontak Footer -->
            <section class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 space-y-4">
                <h2 class="text-base font-semibold text-slate-900">Kontak &amp; Footer</h2>

                <div>
                    <label for="footer_address" class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
                    <textarea
                        id="footer_address"
                        name="footer_address"
                        rows="2"
                        maxlength="500"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                    >{{ old('footer_address', $settings['footer_address'] ?? '') }}</textarea>
                    @error('footer_address')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="footer_email" class="block text-sm font-medium text-slate-700 mb-1">Email Kontak</label>
                        <input
                            id="footer_email"
                            name="footer_email"
                            type="email"
                            maxlength="150"
                            value="{{ old('footer_email', $settings['footer_email'] ?? '') }}"
                            class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 {{ $errors->has('footer_email') ? 'border-red-500' : 'border-slate-300' }}"
                        >
                        @error('footer_email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="footer_phone" class="block text-sm font-medium text-slate-700 mb-1">Telepon</label>
                        <input
                            id="footer_phone"
                            name="footer_phone"
                            type="text"
                            maxlength="50"
                            value="{{ old('footer_phone', $settings['footer_phone'] ?? '') }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                        >
                        @error('footer_phone')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="footer_copyright" class="block text-sm font-medium text-slate-700 mb-1">Teks Hak Cipta</label>
                    <input
                        id="footer_copyright"
                        name="footer_copyright"
                        type="text"
                        maxlength="255"
                        value="{{ old('footer_copyright', $settings['footer_copyright'] ?? '') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"
                    >
                    @error('footer_copyright')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            <div class="flex items-center gap-3">
                <button
                    type="submit"
                    class="rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-slate-800 cursor-pointer"
                >
                    Simpan Pengaturan
                </button>
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50"
                >
                    Kembali ke Dashboard
                </a>
            </div>
        </form>
    </div>
@endsection

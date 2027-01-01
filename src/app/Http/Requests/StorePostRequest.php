<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'type' => $this->filled('type') ? trim((string) $this->input('type')) : null,
            'title' => $this->filled('title') ? trim((string) $this->input('title')) : null,
            'published_at' => $this->filled('published_at') ? trim((string) $this->input('published_at')) : null,
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', 'string', 'in:news,announcement'],
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'type.required' => 'Jenis informasi wajib dipilih.',
            'type.in' => 'Jenis informasi harus berupa berita atau pengumuman.',
            'title.required' => 'Judul wajib diisi.',
            'title.max' => 'Judul maksimal 200 karakter.',
            'body.required' => 'Isi informasi wajib diisi.',
            'image.image' => 'Gambar harus berupa berkas gambar.',
            'image.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'published_at.date' => 'Format tanggal terbit tidak valid.',
        ];
    }
}

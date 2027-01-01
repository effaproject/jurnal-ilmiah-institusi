<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJournalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'issn' => $this->filled('issn') ? strtoupper(trim((string) $this->input('issn'))) : null,
            'e_issn' => $this->filled('e_issn') ? strtoupper(trim((string) $this->input('e_issn'))) : null,
            'website_url' => $this->filled('website_url') ? trim((string) $this->input('website_url')) : null,
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:200'],
            'issn' => ['nullable', 'string', 'max:9', 'regex:/^\d{4}-\d{3}[\dX]$/'],
            'e_issn' => ['nullable', 'string', 'max:9', 'regex:/^\d{4}-\d{3}[\dX]$/'],
            'description' => ['required', 'string'],
            'editor_in_chief' => ['required', 'string', 'max:150'],
            'frequency' => ['required', 'string', 'max:100'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama jurnal wajib diisi.',
            'name.max' => 'Nama jurnal maksimal 200 karakter.',
            'issn.regex' => 'Format ISSN harus seperti 1234-5678 atau 1234-567X.',
            'e_issn.regex' => 'Format e-ISSN harus seperti 1234-5678 atau 1234-567X.',
            'description.required' => 'Deskripsi jurnal wajib diisi.',
            'editor_in_chief.required' => 'Ketua penyunting wajib diisi.',
            'editor_in_chief.max' => 'Ketua penyunting maksimal 150 karakter.',
            'frequency.required' => 'Frekuensi terbit wajib diisi.',
            'frequency.max' => 'Frekuensi terbit maksimal 100 karakter.',
            'cover.image' => 'Sampul harus berupa berkas gambar.',
            'cover.mimes' => 'Format sampul harus jpg, jpeg, png, atau webp.',
            'cover.max' => 'Ukuran sampul maksimal 2 MB.',
            'website_url.url' => 'URL situs jurnal tidak valid.',
            'website_url.max' => 'URL situs jurnal maksimal 255 karakter.',
        ];
    }
}

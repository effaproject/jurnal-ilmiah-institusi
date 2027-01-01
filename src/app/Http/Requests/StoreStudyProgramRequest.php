<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->filled('name') ? trim((string) $this->input('name')) : null,
            'level' => $this->filled('level') ? strtoupper(trim((string) $this->input('level'))) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'level' => ['required', 'string', 'max:10'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'name.max' => 'Nama program studi maksimal 150 karakter.',
            'level.required' => 'Jenjang program studi wajib diisi.',
            'level.max' => 'Jenjang maksimal 10 karakter.',
            'description.required' => 'Deskripsi program studi wajib diisi.',
            'image.image' => 'Gambar harus berupa berkas gambar.',
            'image.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}

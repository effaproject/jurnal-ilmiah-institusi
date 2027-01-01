<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreIssueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'published_date' => $this->filled('published_date') ? trim((string) $this->input('published_date')) : null,
            'pdf_url' => $this->filled('pdf_url') ? trim((string) $this->input('pdf_url')) : null,
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $maxYear = (int) date('Y') + 1;

        return [
            'journal_id' => ['required', 'integer', 'exists:journals,id'],
            'title' => ['required', 'string', 'max:200'],
            'volume' => ['required', 'integer', 'min:1'],
            'number' => [
                'required',
                'integer',
                'min:1',
                $this->uniqueVolumeNumberRule(),
            ],
            'year' => ['required', 'integer', 'min:1900', "max:{$maxYear}"],
            'published_date' => [
                Rule::requiredIf($this->boolean('is_published')),
                'nullable',
                'date',
            ],
            'description' => ['nullable', 'string'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'pdf_url' => ['nullable', 'url', 'max:255'],
            'is_published' => ['boolean'],
        ];
    }

    protected function uniqueVolumeNumberRule(): \Illuminate\Validation\Rules\Unique
    {
        return Rule::unique('issues', 'number')
            ->where(fn ($query) => $query
                ->where('journal_id', $this->input('journal_id'))
                ->where('volume', $this->input('volume')));
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $maxYear = (int) date('Y') + 1;

        return [
            'journal_id.required' => 'Jurnal wajib dipilih.',
            'journal_id.exists' => 'Jurnal yang dipilih tidak ditemukan.',
            'title.required' => 'Judul atau tema edisi wajib diisi.',
            'title.max' => 'Judul edisi maksimal 200 karakter.',
            'volume.required' => 'Volume wajib diisi.',
            'volume.integer' => 'Volume harus berupa bilangan bulat.',
            'volume.min' => 'Volume minimal 1.',
            'number.required' => 'Nomor edisi wajib diisi.',
            'number.integer' => 'Nomor edisi harus berupa bilangan bulat.',
            'number.min' => 'Nomor edisi minimal 1.',
            'number.unique' => 'Kombinasi jurnal, volume, dan nomor edisi sudah terdaftar.',
            'year.required' => 'Tahun terbit wajib diisi.',
            'year.integer' => 'Tahun terbit harus berupa bilangan bulat.',
            'year.min' => 'Tahun terbit minimal 1900.',
            'year.max' => "Tahun terbit maksimal {$maxYear}.",
            'published_date.required' => 'Tanggal terbit wajib diisi jika edisi berstatus terbit.',
            'published_date.date' => 'Format tanggal terbit tidak valid.',
            'cover.image' => 'Sampul harus berupa berkas gambar.',
            'cover.mimes' => 'Format sampul harus jpg, jpeg, png, atau webp.',
            'cover.max' => 'Ukuran sampul maksimal 2 MB.',
            'pdf_url.url' => 'Tautan berkas PDF tidak valid.',
            'pdf_url.max' => 'Tautan berkas PDF maksimal 255 karakter.',
        ];
    }
}

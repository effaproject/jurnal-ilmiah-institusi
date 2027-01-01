<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $fields = [
            'site_name',
            'hero_title',
            'hero_subtitle',
            'hero_cta_label',
            'welcome_title',
            'welcome_message',
            'vision',
            'mission',
            'footer_address',
            'footer_email',
            'footer_phone',
            'footer_copyright',
        ];

        $merge = [];

        foreach ($fields as $field) {
            $merge[$field] = $this->filled($field) ? trim((string) $this->input($field)) : null;
        }

        $this->merge($merge);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:150'],
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string', 'max:500'],
            'hero_cta_label' => ['nullable', 'string', 'max:100'],
            'welcome_title' => ['nullable', 'string', 'max:200'],
            'welcome_message' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'footer_address' => ['nullable', 'string', 'max:500'],
            'footer_email' => ['nullable', 'email', 'max:150'],
            'footer_phone' => ['nullable', 'string', 'max:50'],
            'footer_copyright' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'site_name.required' => 'Nama situs wajib diisi.',
            'site_name.max' => 'Nama situs maksimal 150 karakter.',
            'hero_title.max' => 'Judul hero maksimal 255 karakter.',
            'hero_subtitle.max' => 'Subjudul hero maksimal 500 karakter.',
            'hero_cta_label.max' => 'Label tombol hero maksimal 100 karakter.',
            'welcome_title.max' => 'Judul sambutan maksimal 200 karakter.',
            'footer_address.max' => 'Alamat footer maksimal 500 karakter.',
            'footer_email.email' => 'Format email footer tidak valid.',
            'footer_email.max' => 'Email footer maksimal 150 karakter.',
            'footer_phone.max' => 'Nomor telepon maksimal 50 karakter.',
            'footer_copyright.max' => 'Teks hak cipta maksimal 255 karakter.',
        ];
    }
}

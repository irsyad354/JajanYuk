<?php

namespace App\Http\Requests\Pemilik;

use Illuminate\Foundation\Http\FormRequest;

class StoreFotoTempatRequest extends FormRequest
{
    /**
     * Hanya pemilik toko yang dapat mengunggah foto tempat makan.
     */
    public function authorize(): bool
    {
        return $this->user()?->isPemilikToko() ?? false;
    }

    /**
     * Mendukung input tunggal `foto` maupun multi-file `fotos[]`.
     */
    protected function prepareForValidation(): void
    {
        if (! $this->hasFile('fotos') && $this->hasFile('foto')) {
            $this->files->set('fotos', [$this->file('foto')]);
        }
    }

    /**
     * Aturan validasi unggahan foto galeri.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'fotos' => ['required', 'array', 'min:1', 'max:8'],
            'fotos.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'caption' => ['nullable', 'string', 'max:255'],
            'is_utama' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Pesan error validasi dalam Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'fotos.required' => 'Pilih minimal satu foto untuk diunggah ke galeri.',
            'fotos.min' => 'Pilih minimal satu foto untuk diunggah ke galeri.',
            'fotos.max' => 'Maksimal 8 foto dapat diunggah sekaligus.',
            'fotos.*.image' => 'Setiap file yang diunggah harus berupa gambar.',
            'fotos.*.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'fotos.*.max' => 'Ukuran maksimal tiap foto adalah 2 MB.',
            'caption.max' => 'Keterangan foto maksimal 255 karakter.',
        ];
    }
}

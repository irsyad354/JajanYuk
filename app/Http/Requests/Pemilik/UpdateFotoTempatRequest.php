<?php

namespace App\Http\Requests\Pemilik;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFotoTempatRequest extends FormRequest
{
    /**
     * Hanya pemilik toko yang dapat mengubah metadata foto tempat makan.
     */
    public function authorize(): bool
    {
        return $this->user()?->isPemilikToko() ?? false;
    }

    /**
     * Aturan validasi pembaruan keterangan foto.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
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
            'caption.max' => 'Keterangan foto maksimal 255 karakter.',
        ];
    }
}

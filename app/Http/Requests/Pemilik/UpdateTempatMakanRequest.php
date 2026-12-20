<?php

namespace App\Http\Requests\Pemilik;

use App\Models\TempatMakan;
use App\Rules\GoogleMapsUrl;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTempatMakanRequest extends FormRequest
{
    /**
     * Validasi peran pemilik toko; kepemilikan spesifik dicek via policy.
     */
    public function authorize(): bool
    {
        return $this->user()?->isPemilikToko() ?? false;
    }

    /**
     * Normalisasi input sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('google_maps_url')) {
            $url = trim((string) $this->input('google_maps_url'));
            $this->merge([
                'google_maps_url' => $url === '' ? null : $url,
            ]);
        }
    }

    /**
     * Aturan validasi pembaruan informasi tempat makan.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'min:3', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'alamat' => ['required', 'string', 'min:10', 'max:1000'],
            'google_maps_url' => ['nullable', 'url', 'max:1000', new GoogleMapsUrl],
            'status_publikasi' => [
                'nullable',
                Rule::in([
                    TempatMakan::STATUS_DRAFT,
                    TempatMakan::STATUS_MENUNGGU_VERIFIKASI,
                ]),
            ],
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
            'nama.required' => 'Nama tempat makan wajib diisi.',
            'nama.min' => 'Nama tempat makan minimal 3 karakter.',
            'nama.max' => 'Nama tempat makan maksimal 150 karakter.',
            'alamat.required' => 'Alamat lengkap lokasi wajib diisi.',
            'alamat.min' => 'Alamat terlalu singkat, mohon sertakan detail jalan atau patokan sekitar UMS (minimal 10 karakter).',
            'google_maps_url.url' => 'Format tautan Google Maps tidak valid.',
            'status_publikasi.in' => 'Pemilik hanya dapat mengatur status ke Draft atau Menunggu Verifikasi.',
        ];
    }
}

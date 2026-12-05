<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MenuMediaService
{
    /**
     * Aturan validasi bersama untuk pembuatan dan pembaruan menu.
     *
     * @return array<string, array<int, mixed>>
     */
    public function validationRules(): array
    {
        return [
            'tempat_makan_id' => ['required', 'integer', 'exists:tempat_makan,id'],
            'kategori_id' => ['required', 'integer', 'exists:kategori,id'],
            'nama_menu' => ['required', 'string', 'max:150'],
            'harga' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'foto_url' => ['nullable', 'url', 'max:255'],
            'hapus_foto' => ['nullable', 'boolean'],
            'is_tersedia' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Menyimpan atau mengganti foto menu (upload file atau URL eksternal).
     */
    public function resolveFoto(
        ?UploadedFile $uploadedFile,
        ?string $fotoUrl,
        ?string $existingFoto = null,
        bool $hapusFoto = false
    ): ?string {
        if ($uploadedFile !== null) {
            $this->deleteLocalFoto($existingFoto);

            return $uploadedFile->store('menu', 'public');
        }

        if (! empty($fotoUrl)) {
            $this->deleteLocalFoto($existingFoto);

            return trim($fotoUrl);
        }

        if ($hapusFoto) {
            $this->deleteLocalFoto($existingFoto);

            return null;
        }

        return $existingFoto;
    }

    /**
     * Menghapus file foto menu lokal dari disk public jika ada.
     */
    public function deleteLocalFoto(?string $fotoPath): void
    {
        if (empty($fotoPath)) {
            return;
        }

        if (str_starts_with($fotoPath, 'http://') || str_starts_with($fotoPath, 'https://')) {
            return;
        }

        $relativePath = str_starts_with($fotoPath, 'storage/')
            ? substr($fotoPath, 8)
            : ltrim($fotoPath, '/');

        if ($relativePath !== '' && Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }
    }
}

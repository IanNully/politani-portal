<?php

namespace App\Http\Requests;

use App\Enums\ProductCategory;
use App\Enums\ProductStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalisasi nomor WhatsApp sebelum validasi agar format 08... maupun +62...
     * langsung menjadi 62... sebelum dicek regex.
     */
    protected function prepareForValidation(): void
    {
        $kontak = preg_replace('/\D+/', '', (string) $this->input('kontak_wa', '')) ?? '';

        if (str_starts_with($kontak, '0')) {
            $kontak = '62'.substr($kontak, 1);
        }

        $this->merge([
            'kontak_wa' => $kontak,
            'unggulan' => $this->boolean('unggulan'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(ProductCategory::values())],
            'nama_unit' => ['required', 'string', 'max:120'],
            // PostgreSQL tidak punya tipe unsigned; min:0 wajib di sisi server.
            'harga' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:30'],
            'stok' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(ProductStatus::values())],
            'unggulan' => ['boolean'],
            'deskripsi' => ['required', 'string', 'max:3000'],
            // Batas 2 MB agar aman di bawah limit body request Vercel (~4,5 MB).
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'kontak_wa' => ['required', 'regex:/^62[0-9]{8,13}$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama produk wajib diisi.',
            'kategori.in' => 'Kategori produk tidak valid.',
            'harga.integer' => 'Harga harus berupa bilangan bulat.',
            'harga.min' => 'Harga tidak boleh negatif.',
            'stok.integer' => 'Stok harus berupa bilangan bulat.',
            'stok.min' => 'Stok tidak boleh negatif.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, PNG, atau WebP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'kontak_wa.regex' => 'Nomor WhatsApp harus valid (awalan 0 atau 62, 10–15 digit).',
        ];
    }
}

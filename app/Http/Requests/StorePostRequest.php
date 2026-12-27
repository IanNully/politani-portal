<?php

namespace App\Http\Requests;

use App\Enums\PostType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:180'],
            'jenis' => ['required', 'string', Rule::in(PostType::values())],
            'isi' => ['required', 'string', 'max:10000'],
            // Kosong berarti belum terbit (draft) sehingga tidak tampil di halaman publik.
            'terbit_pada' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul publikasi wajib diisi.',
            'judul.max' => 'Judul maksimal 180 karakter.',
            'jenis.required' => 'Jenis publikasi wajib dipilih.',
            'jenis.in' => 'Jenis publikasi harus Berita atau Pengumuman.',
            'isi.required' => 'Isi berita atau pengumuman wajib diisi.',
            'isi.max' => 'Isi publikasi maksimal 10.000 karakter.',
            'terbit_pada.date' => 'Format tanggal terbit tidak valid.',
        ];
    }
}

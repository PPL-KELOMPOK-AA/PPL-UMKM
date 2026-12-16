<?php

namespace App\Http\Requests\Pemerintah;

use Illuminate\Foundation\Http\FormRequest;

class RegulasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi untuk membuat dan memperbarui data regulasi.
     */
    public function rules(): array
    {
        return [
            'judul'           => ['required', 'string', 'max:255'],
            'jenis_regulasi'  => ['required', 'string', 'max:255'],
            'deskripsi'       => ['required', 'string', 'max:255'],
            'tanggal_berlaku' => ['required', 'date'],
        ];
    }
}

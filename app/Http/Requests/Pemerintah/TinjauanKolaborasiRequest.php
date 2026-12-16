<?php

namespace App\Http\Requests\Pemerintah;

use App\Models\PenawaranPendanaan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TinjauanKolaborasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi untuk keputusan tinjauan kesesuaian kolaborasi.
     */
    public function rules(): array
    {
        return [
            'status' => [
                'required',
                Rule::in([
                    PenawaranPendanaan::STATUS_DISETUJUI,
                    PenawaranPendanaan::STATUS_REVISI,
                    PenawaranPendanaan::STATUS_DITOLAK,
                ]),
            ],
            'catatan_pemerintah' => [
                Rule::requiredIf(in_array($this->input('status'), [
                    PenawaranPendanaan::STATUS_REVISI,
                    PenawaranPendanaan::STATUS_DITOLAK,
                ], true)),
                'nullable',
                'string',
                'max:1000',
            ],
            'regulasi_terpenuhi'   => ['nullable', 'array'],
            'regulasi_terpenuhi.*' => ['integer', 'exists:regulasis,id_regulasi'],
        ];
    }

    public function messages(): array
    {
        return [
            'catatan_pemerintah.required' => 'Catatan atau alasan wajib diisi apabila status Revisi atau Ditolak.',
        ];
    }
}

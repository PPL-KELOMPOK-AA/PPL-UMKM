<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubPekerjaanProyek extends Model
{
    protected $table = 'sub_pekerjaan_proyek';

    protected $primaryKey = 'id_sub_pekerjaan';

    protected $fillable = [
        'id_pekerjaan',
        'nama_sub_pekerjaan',
        'is_selesai',
    ];

    protected $casts = [
        'is_selesai' => 'boolean',
    ];

    public function pekerjaan(): BelongsTo
    {
        return $this->belongsTo(
            DetailPekerjaanProyek::class,
            'id_pekerjaan',
            'id_pekerjaan'
        );
    }

    /**
     * Centang atau batal centang, lalu sesuaikan status pekerjaan induknya.
     * Tanpa nilai, tandanya dibalik dari keadaan sekarang.
     */
    public function tandaiSelesai(?bool $selesai = null): void
    {
        $this->is_selesai = $selesai ?? ! $this->is_selesai;
        $this->save();

        $this->pekerjaan->sinkronkanStatusDariSubPekerjaan();
    }

    /** Kalimat untuk riwayat kolaborasi setelah sub-pekerjaan ini dicentang atau dibuka lagi. */
    public function keteranganProgres(): string
    {
        return ($this->is_selesai ? 'Menyelesaikan' : 'Membuka kembali') . ' sub pekerjaan "' . $this->nama_sub_pekerjaan
            . '" pada pekerjaan "' . $this->pekerjaan->nama_pekerjaan . '".';
    }
}

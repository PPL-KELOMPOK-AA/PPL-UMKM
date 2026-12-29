<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DetailPekerjaanProyek extends Model
{
    protected $table = 'detail_pekerjaan_proyek';

    protected $primaryKey = 'id_pekerjaan';

    protected $fillable = [
        'id_proposal',
        'nama_pekerjaan',
        'jumlah_pekerjaan',
        'status',
    ];

    protected $casts = [
        'jumlah_pekerjaan' => 'integer',
    ];

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(
            Proposal::class,
            'id_proposal',
            'id_proposal'
        );
    }

    public function subPekerjaan(): HasMany
    {
        return $this->hasMany(
            SubPekerjaanProyek::class,
            'id_pekerjaan',
            'id_pekerjaan'
        )->orderBy('id_sub_pekerjaan');
    }

    /**
     * Sinkronkan status pekerjaan utama berdasarkan status checklist sub-pekerjaan.
     */
    public function sinkronkanStatusDariSubPekerjaan(): void
    {
        $subs = $this->subPekerjaan()->get();
        if ($subs->isEmpty()) {
            return;
        }

        $total = $subs->count();
        $selesai = $subs->where('is_selesai', true)->count();

        if ($selesai === $total) {
            $this->status = 'selesai';
        } elseif ($selesai > 0) {
            $this->status = 'berlangsung';
        } else {
            $this->status = 'belum_dikerjakan';
        }

        $this->save();
    }

    public function sudahSelesai(): bool
    {
        return $this->status === 'selesai';
    }

    /**
     * Tambah satu sub-pekerjaan, lalu sesuaikan jumlah dan status pekerjaan ini.
     */
    public function tambahSubPekerjaan(string $nama): void
    {
        $this->subPekerjaan()->create([
            'nama_sub_pekerjaan' => $nama,
            'is_selesai'         => false,
        ]);

        $this->jumlah_pekerjaan = $this->subPekerjaan()->count();
        $this->save();
        $this->sinkronkanStatusDariSubPekerjaan();
    }

    /**
     * Hapus satu sub-pekerjaan. Kalau tidak ada yang tersisa, pekerjaan kembali belum dikerjakan.
     */
    public function hapusSubPekerjaan(SubPekerjaanProyek $sub): void
    {
        $sub->delete();
        $sisa = $this->subPekerjaan()->count();

        if ($sisa === 0) {
            $this->status = 'belum_dikerjakan';
            $this->save();

            return;
        }

        $this->jumlah_pekerjaan = $sisa;
        $this->save();
        $this->sinkronkanStatusDariSubPekerjaan();
    }

    /**
     * Centang atau buka lagi pekerjaan ini beserta semua sub-pekerjaannya.
     */
    public function tandaiSelesai(bool $selesai): void
    {
        if ($this->subPekerjaan->isNotEmpty()) {
            $this->subPekerjaan()->update(['is_selesai' => $selesai]);
            $this->sinkronkanStatusDariSubPekerjaan();

            return;
        }

        $this->status = $selesai ? 'selesai' : 'belum_dikerjakan';
        $this->save();
    }

    /**
     * Hitung ringkasan target, pencapaian, dan persentase untuk pekerjaan ini.
     */
    public function ringkasanProgres(): array
    {
        $subs = $this->relationLoaded('subPekerjaan')
            ? $this->subPekerjaan
            : $this->subPekerjaan()->get();

        if ($subs->isNotEmpty()) {
            $target = $subs->count();
            $selesai = $subs->where('is_selesai', true)->count();
        } else {
            $target = max(1, (int) ($this->jumlah_pekerjaan ?: 1));
            $selesai = $this->status === 'selesai' ? $target : 0;
        }

        $persen = $target > 0 ? (int) round(($selesai / $target) * 100) : 0;

        return [
            'target'     => $target,
            'selesai'    => $selesai,
            'persentase' => $persen,
        ];
    }
}

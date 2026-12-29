<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inovasi extends Model
{
    protected $table = 'inovasis';

    protected $primaryKey = 'id_inovasi';

    public $timestamps = false;

    protected $fillable = [
        'id_UMKM',
        'id_proposal',
        'nama_inovasi',
        'kategori',
        'deskripsi',
        'gambar',
        'status',
    ];

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'id_UMKM', 'id_UMKM');
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(Proposal::class, 'id_proposal', 'id_proposal');
    }

    public function detailPekerjaan(): HasMany
    {
        return $this->hasMany(
            DetailPekerjaanProyek::class,
            'id_proposal',
            'id_proposal'
        );
    }

    /**
     * Membuat atau mengambil identitas proyek di Inovasi Saya dari proposal yang disetujui pemerintah.
     */
    public static function buatDariProposalDisetujui(Proposal $proposal): self
    {
        $proposal->loadMissing('umkm');

        return static::firstOrCreate(
            ['id_proposal' => $proposal->id_proposal],
            [
                'id_UMKM'      => $proposal->id_UMKM,
                'nama_inovasi' => $proposal->judul,
                'kategori'     => $proposal->umkm->bidang_usaha ?? 'Proyek Pendanaan',
                'deskripsi'    => $proposal->deskripsi_inovasi,
                'status'       => 'Berjalan',
            ]
        );
    }

    /**
     * Memastikan seluruh proposal milik UMKM yang telah disetujui pemerintah masuk ke Inovasi Saya.
     */
    public static function sinkronkanProposalDisetujuiUntukUmkm(int $idUmkm): void
    {
        $proposals = Proposal::with('umkm')
            ->where('id_UMKM', $idUmkm)
            ->whereHas('penawaran', function ($query) {
                $query->where('status', PenawaranPendanaan::STATUS_DISETUJUI);
            })
            ->whereDoesntHave('inovasi')
            ->get();

        foreach ($proposals as $proposal) {
            static::buatDariProposalDisetujui($proposal);
        }
    }

    /**
     * Memperbarui status inovasi (Berjalan / Selesai) sesuai pencapaian checklist pekerjaan.
     */
    public function sinkronkanStatusDariPekerjaan(): void
    {
        if (! $this->id_proposal) {
            return;
        }

        $pekerjaans = DetailPekerjaanProyek::where('id_proposal', $this->id_proposal)->get();
        if ($pekerjaans->isEmpty()) {
            $statusBaru = 'Berjalan';
        } elseif ($pekerjaans->every(fn ($p) => $p->status === 'selesai')) {
            $statusBaru = 'Selesai';
        } else {
            $statusBaru = 'Berjalan';
        }

        if ($this->status !== $statusBaru) {
            $this->status = $statusBaru;
            $this->save();
        }
    }

    /**
     * Mencatat kemajuan checklist proyek ini ke riwayat kolaborasi.
     */
    public function catatProgres(string $keterangan): void
    {
        RiwayatKolaborasi::catatProgres(
            (int) $this->id_proposal,
            $keterangan,
            $this->umkm->nama_usaha ?? null
        );
    }

    /**
     * Status dan angka progres terbaru dari database, untuk memperbarui halaman checklist tanpa muat ulang.
     */
    public function progresTerbaru(DetailPekerjaanProyek $pekerjaan): array
    {
        $proposal = $this->proposal->fresh(['detailPekerjaan.subPekerjaan']);
        $pekerjaanTerbaru = $pekerjaan->fresh(['subPekerjaan']);

        return [
            'pekerjaan_id'     => $pekerjaanTerbaru->id_pekerjaan,
            'pekerjaan_status' => $pekerjaanTerbaru->status,
            'pekerjaan_prog'   => $pekerjaanTerbaru->ringkasanProgres(),
            'inovasi_status'   => $this->fresh()->status,
            'ringkasan'        => $proposal->ringkasanProgresChecklist(),
        ];
    }
}

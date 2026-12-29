<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Concerns\BelongsToProposalAndInvestor;

class PenawaranPendanaan extends Model
{
    use BelongsToProposalAndInvestor;
    protected $table = 'penawaran_pendanaans';

    protected $primaryKey = 'id_penawaran';

    protected $fillable = [
        'jumlah_dana',
        'persyaratan',
        'tanggal_penawaran',
        'id_proposal',
        'id_investor',
        'status',
        'catatan_pemerintah',
        'regulasi_terpenuhi',
        'ditinjau_pada',
        'ditinjau_oleh',
    ];

    protected $casts = [
        'tanggal_penawaran'  => 'date',
        'regulasi_terpenuhi' => 'array',
        'ditinjau_pada'      => 'datetime',
    ];

    // ---- Tahapan kolaborasi (SCRUM-18: dipantau Pemerintah lewat dashboard) ----
    public const STATUS_MENUNGGU            = 'menunggu';             // investor sudah menawar, UMKM belum memilih
    public const STATUS_DIPILIH_UMKM        = 'dipilih_umkm';
    public const STATUS_MENUNGGU_PEMERINTAH = 'menunggu_pemerintah';  // UMKM memilih, menunggu tinjauan pemerintah
    public const STATUS_DISETUJUI           = 'disetujui_pemerintah'; // kolaborasi berjalan
    public const STATUS_TIDAK_DIPILIH       = 'tidak_dipilih';

    // ---- Status hasil tinjauan kesesuaian Pemerintah (SCRUM-22 / FR-16) ----
    public const STATUS_REVISI              = 'revisi_pemerintah';    // perlu perbaikan / revisi
    public const STATUS_DITOLAK             = 'ditolak_pemerintah';   // tidak patuh / ditolak pemerintah

    /** Status yang sudah dihitung sebagai "kolaborasi" (UMKM sudah memilih investor). */
    public const STATUS_KOLABORASI = [
        self::STATUS_DIPILIH_UMKM,
        self::STATUS_MENUNGGU_PEMERINTAH,
        self::STATUS_DISETUJUI,
    ];

    /** Label & warna badge per status. */
    public static function statusMeta(): array
    {
        return [
            self::STATUS_MENUNGGU            => ['label' => 'Menunggu Dipilih UMKM',        'badge' => 'muted'],
            self::STATUS_DIPILIH_UMKM        => ['label' => 'Dipilih UMKM',                 'badge' => 'info'],
            self::STATUS_MENUNGGU_PEMERINTAH => ['label' => 'Menunggu Tinjauan Pemerintah', 'badge' => 'pending'],
            self::STATUS_DISETUJUI           => ['label' => 'Berjalan (Disetujui)',         'badge' => ''],
            self::STATUS_REVISI              => ['label' => 'Perlu Revisi',                 'badge' => 'pending'],
            self::STATUS_DITOLAK             => ['label' => 'Ditolak Pemerintah',           'badge' => 'rejected'],
            self::STATUS_TIDAK_DIPILIH       => ['label' => 'Tidak Dipilih',                'badge' => 'muted'],
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statusMeta()[$this->status]['label']
            ?? ucfirst(str_replace('_', ' ', (string) $this->status));
    }

    public function getStatusBadgeAttribute(): string
    {
        return self::statusMeta()[$this->status]['badge'] ?? 'muted';
    }

    /**
     * Jumlah penawaran dan total dana per status, dalam satu query.
     * Hasil: ['status' => ['jumlah' => int, 'dana' => float]]; status tanpa data bernilai 0.
     */
    public static function ringkasanPerStatus(): array
    {
        $rows = static::query()
            ->selectRaw('status, COUNT(*) as jumlah, COALESCE(SUM(jumlah_dana), 0) as dana')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $hasil = [];
        foreach (array_keys(self::statusMeta()) as $status) {
            $hasil[$status] = [
                'jumlah' => (int) ($rows[$status]->jumlah ?? 0),
                'dana'   => (float) ($rows[$status]->dana ?? 0),
            ];
        }

        return $hasil;
    }

    /**
     * Susun baris riwayat untuk penawaran lama yang belum punya catatan (dipakai RiwayatKolaborasi::imporDariData).
     */
    public function susunRiwayatAwal(): array
    {
        $dana = 'Rp ' . number_format((float) $this->jumlah_dana, 0, ',', '.');

        $pengajuan = [
            'jenis' => RiwayatKolaborasi::JENIS_DIAJUKAN, 'aktor_peran' => 'investor',
            'aktor_nama' => $this->investor->nama_investor ?? null,
            'keterangan' => "Mengajukan penawaran {$dana}.", 'status_sesudah' => self::STATUS_MENUNGGU,
            'created_at' => $this->created_at ?? now(), 'perkiraan' => false,
        ];

        return array_values(array_filter([
            $pengajuan,
            $this->susunRiwayatPilihan(),
            $this->susunRiwayatTinjauan(),
        ]));
    }

    /** Baris "dipilih" atau "tidak dipilih". Waktunya hanya perkiraan dari updated_at. */
    private function susunRiwayatPilihan(): ?array
    {
        $pilihan = match ($this->status) {
            self::STATUS_MENUNGGU_PEMERINTAH => [
                'jenis' => RiwayatKolaborasi::JENIS_DIPILIH, 'aktor_peran' => 'umkm',
                'aktor_nama' => $this->proposal->umkm->nama_usaha ?? null,
                'keterangan' => 'Memilih penawaran ini.',
            ],
            self::STATUS_TIDAK_DIPILIH => [
                'jenis' => RiwayatKolaborasi::JENIS_TIDAK_DIPILIH, 'aktor_peran' => 'sistem', 'aktor_nama' => null,
                'keterangan' => 'UMKM memilih penawaran investor lain.',
            ],
            default => null,
        };

        if (! $pilihan) {
            return null;
        }

        return $pilihan + [
            'status_sebelum' => self::STATUS_MENUNGGU, 'status_sesudah' => $this->status,
            'created_at' => $this->updated_at ?? now(), 'perkiraan' => true,
        ];
    }

    /** Baris keputusan pemerintah, hanya kalau penawaran memang sudah ditinjau. */
    private function susunRiwayatTinjauan(): ?array
    {
        $jenis = [
            self::STATUS_DISETUJUI => RiwayatKolaborasi::JENIS_DISETUJUI,
            self::STATUS_REVISI    => RiwayatKolaborasi::JENIS_REVISI,
            self::STATUS_DITOLAK   => RiwayatKolaborasi::JENIS_DITOLAK,
        ][$this->status] ?? null;

        if (! $jenis || ! $this->ditinjau_pada) {
            return null;
        }

        return [
            'jenis' => $jenis, 'aktor_peran' => 'pemerintah', 'aktor_nama' => $this->ditinjau_oleh,
            'keterangan' => $this->catatan_pemerintah, 'status_sesudah' => $this->status,
            'created_at' => $this->ditinjau_pada, 'perkiraan' => false,
        ];
    }
}

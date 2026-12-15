<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * SCRUM-19: satu baris = satu aktivitas pada sebuah kolaborasi (penawaran pendanaan).
 */
class RiwayatKolaborasi extends Model
{
    protected $table = 'riwayat_kolaborasi';
    protected $primaryKey = 'id_riwayat';
    public $timestamps = false;

    protected $fillable = [
        'id_penawaran', 'jenis', 'status_sebelum', 'status_sesudah',
        'aktor_peran', 'aktor_nama', 'keterangan', 'perkiraan', 'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'perkiraan'  => 'boolean',
    ];

    public const JENIS_DIAJUKAN     = 'penawaran_diajukan';
    public const JENIS_DIPILIH      = 'penawaran_dipilih';
    public const JENIS_TIDAK_DIPILIH = 'penawaran_tidak_dipilih';
    public const JENIS_DISETUJUI    = 'kolaborasi_disetujui';
    public const JENIS_REVISI       = 'kolaborasi_revisi';
    public const JENIS_DITOLAK      = 'kolaborasi_ditolak';
    public const JENIS_PROGRES      = 'progres_diperbarui';

    /** Label, warna badge (kelas .status-badge di layout), dan ikon per jenis aktivitas. */
    public static function jenisMeta(): array
    {
        return [
            self::JENIS_DIAJUKAN      => ['label' => 'Penawaran Diajukan',      'badge' => 'info',     'icon' => 'bi-send'],
            self::JENIS_DIPILIH       => ['label' => 'Penawaran Dipilih UMKM',  'badge' => 'pending',  'icon' => 'bi-hand-thumbs-up'],
            self::JENIS_TIDAK_DIPILIH => ['label' => 'Penawaran Tidak Dipilih', 'badge' => 'muted',    'icon' => 'bi-dash-circle'],
            self::JENIS_DISETUJUI     => ['label' => 'Kolaborasi Disetujui',    'badge' => '',         'icon' => 'bi-patch-check'],
            self::JENIS_REVISI        => ['label' => 'Perlu Revisi',            'badge' => 'pending',  'icon' => 'bi-pencil-square'],
            self::JENIS_DITOLAK       => ['label' => 'Kolaborasi Ditolak',      'badge' => 'rejected', 'icon' => 'bi-x-octagon'],
            self::JENIS_PROGRES       => ['label' => 'Progres Diperbarui',      'badge' => 'info',     'icon' => 'bi-list-check'],
        ];
    }

    public function getJenisLabelAttribute(): string
    {
        return self::jenisMeta()[$this->jenis]['label'] ?? ucfirst(str_replace('_', ' ', (string) $this->jenis));
    }

    public function getJenisBadgeAttribute(): string
    {
        return self::jenisMeta()[$this->jenis]['badge'] ?? 'muted';
    }

    public function getJenisIconAttribute(): string
    {
        return self::jenisMeta()[$this->jenis]['icon'] ?? 'bi-circle';
    }

    public function penawaran(): BelongsTo
    {
        return $this->belongsTo(PenawaranPendanaan::class, 'id_penawaran', 'id_penawaran');
    }

    /**
     * Mencatat satu aktivitas. Kegagalan mencatat TIDAK boleh menggagalkan proses utama
     * (mis. tabel belum dimigrasi di komputer teman), jadi hanya dilaporkan ke log.
     */
    public static function catat(
        PenawaranPendanaan|int|null $penawaran,
        string $jenis,
        string $peran,
        ?string $nama = null,
        ?string $keterangan = null,
        ?string $statusSebelum = null,
        ?string $statusSesudah = null,
    ): ?self {
        try {
            return static::create([
                'id_penawaran'   => $penawaran instanceof PenawaranPendanaan ? $penawaran->id_penawaran : $penawaran,
                'jenis'          => $jenis,
                'status_sebelum' => $statusSebelum,
                'status_sesudah' => $statusSesudah,
                'aktor_peran'    => $peran,
                'aktor_nama'     => $nama,
                'keterangan'     => $keterangan,
                'created_at'     => now(),
            ]);
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }

    /** Mencatat pembaruan progres checklist pada kolaborasi (proposal) yang sudah disetujui. */
    public static function catatProgres(int $idProposal, string $keterangan, ?string $namaUmkm): ?self
    {
        try {
            $idPenawaran = PenawaranPendanaan::where('id_proposal', $idProposal)
                ->where('status', PenawaranPendanaan::STATUS_DISETUJUI)
                ->value('id_penawaran');
        } catch (\Throwable $e) {
            report($e);

            return null;
        }

        if (! $idPenawaran) {
            return null;
        }

        return static::catat($idPenawaran, self::JENIS_PROGRES, 'umkm', $namaUmkm, $keterangan);
    }

    /**
     * Membuat riwayat dari data penawaran yang sudah ada (dipakai migrasi).
     * Aman dipanggil ulang: penawaran yang sudah punya riwayat dilewati.
     * Waktu "dipilih" & "tidak dipilih" hanya perkiraan (diambil dari updated_at).
     */
    public static function imporDariData(): int
    {
        $jumlah = 0;

        PenawaranPendanaan::with(['investor', 'proposal.umkm'])->orderBy('id_penawaran')->chunk(200, function ($rows) use (&$jumlah) {
            foreach ($rows as $p) {
                if (static::where('id_penawaran', $p->id_penawaran)->exists()) {
                    continue;
                }

                $investor = $p->investor->nama_investor ?? null;
                $umkm = $p->proposal->umkm->nama_usaha ?? null;
                $dana = 'Rp ' . number_format((float) $p->jumlah_dana, 0, ',', '.');

                $baris = [[
                    'jenis' => self::JENIS_DIAJUKAN, 'aktor_peran' => 'investor', 'aktor_nama' => $investor,
                    'keterangan' => "Mengajukan penawaran {$dana}.", 'status_sesudah' => PenawaranPendanaan::STATUS_MENUNGGU,
                    'created_at' => $p->created_at ?? now(), 'perkiraan' => false,
                ]];

                if ($p->status === PenawaranPendanaan::STATUS_MENUNGGU_PEMERINTAH) {
                    $baris[] = [
                        'jenis' => self::JENIS_DIPILIH, 'aktor_peran' => 'umkm', 'aktor_nama' => $umkm,
                        'keterangan' => 'Memilih penawaran ini.', 'status_sebelum' => PenawaranPendanaan::STATUS_MENUNGGU,
                        'status_sesudah' => PenawaranPendanaan::STATUS_MENUNGGU_PEMERINTAH,
                        'created_at' => $p->updated_at ?? now(), 'perkiraan' => true,
                    ];
                }

                if ($p->status === PenawaranPendanaan::STATUS_TIDAK_DIPILIH) {
                    $baris[] = [
                        'jenis' => self::JENIS_TIDAK_DIPILIH, 'aktor_peran' => 'sistem', 'aktor_nama' => null,
                        'keterangan' => 'UMKM memilih penawaran investor lain.', 'status_sebelum' => PenawaranPendanaan::STATUS_MENUNGGU,
                        'status_sesudah' => PenawaranPendanaan::STATUS_TIDAK_DIPILIH,
                        'created_at' => $p->updated_at ?? now(), 'perkiraan' => true,
                    ];
                }

                $jenisTinjau = [
                    PenawaranPendanaan::STATUS_DISETUJUI => self::JENIS_DISETUJUI,
                    PenawaranPendanaan::STATUS_REVISI    => self::JENIS_REVISI,
                    PenawaranPendanaan::STATUS_DITOLAK   => self::JENIS_DITOLAK,
                ][$p->status] ?? null;

                if ($jenisTinjau && $p->ditinjau_pada) {
                    $baris[] = [
                        'jenis' => $jenisTinjau, 'aktor_peran' => 'pemerintah', 'aktor_nama' => $p->ditinjau_oleh,
                        'keterangan' => $p->catatan_pemerintah, 'status_sesudah' => $p->status,
                        'created_at' => $p->ditinjau_pada, 'perkiraan' => false,
                    ];
                }

                foreach ($baris as $b) {
                    static::create($b + ['id_penawaran' => $p->id_penawaran]);
                    $jumlah++;
                }
            }
        });

        return $jumlah;
    }
}

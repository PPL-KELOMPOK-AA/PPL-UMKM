<?php

namespace App\Services\Pemerintah;

use App\Models\Inovasi;
use App\Models\KerjaSamaPendanaan;
use App\Models\PenawaranPendanaan;
use App\Models\RiwayatKolaborasi;

/**
 * Menangani logika bisnis tinjauan kesesuaian & kepatuhan kolaborasi oleh Pemerintah.
 */
class TinjauanKolaborasiService
{
    /**
     * Memproses keputusan tinjauan kolaborasi beserta pencatatan riwayat dan aktivasi kerja sama.
     */
    public function prosesTinjauan(
        PenawaranPendanaan $penawaran,
        array $data,
        ?string $usernamePemerintah
    ): string {
        $statusSebelum = $penawaran->status;

        $this->perbaruiStatusPenawaran($penawaran, $data, $usernamePemerintah);
        $this->catatRiwayatTinjauan($penawaran, $data, $statusSebelum, $usernamePemerintah);
        $this->aktifkanKolaborasiJikaDisetujui($penawaran, $data['status']);

        return $this->pesanHasil($data['status']);
    }

    /**
     * Memperbarui status, catatan, checklist regulasi, dan jejak audit pada penawaran pendanaan.
     */
    private function perbaruiStatusPenawaran(
        PenawaranPendanaan $penawaran,
        array $data,
        ?string $usernamePemerintah
    ): void {
        $penawaran->status = $data['status'];
        $penawaran->catatan_pemerintah = $data['catatan_pemerintah'] ?? null;
        $penawaran->regulasi_terpenuhi = array_values(
            array_map('intval', $data['regulasi_terpenuhi'] ?? [])
        );
        $penawaran->ditinjau_pada = now();
        $penawaran->ditinjau_oleh = $usernamePemerintah;
        $penawaran->save();
    }

    /**
     * Mencatat keputusan tinjauan ke log riwayat aktivitas kolaborasi.
     */
    private function catatRiwayatTinjauan(
        PenawaranPendanaan $penawaran,
        array $data,
        ?string $statusSebelum,
        ?string $usernamePemerintah
    ): void {
        $statusSesudah = $data['status'];
        $keterangan = ($data['catatan_pemerintah'] ?? null)
            ?: 'Kolaborasi dinyatakan patuh terhadap regulasi dan disetujui.';

        RiwayatKolaborasi::catat(
            $penawaran,
            $this->jenisRiwayat($statusSesudah),
            'pemerintah',
            $usernamePemerintah,
            $keterangan,
            $statusSebelum,
            $statusSesudah
        );
    }

    /**
     * Mencatat kerja sama pendanaan dan entri inovasi UMKM ketika kolaborasi dinyatakan patuh.
     */
    private function aktifkanKolaborasiJikaDisetujui(
        PenawaranPendanaan $penawaran,
        string $statusBaru
    ): void {
        if ($statusBaru !== PenawaranPendanaan::STATUS_DISETUJUI || ! $penawaran->proposal) {
            return;
        }

        KerjaSamaPendanaan::firstOrCreate(
            [
                'id_investor' => $penawaran->id_investor,
                'id_UMKM'     => $penawaran->proposal->id_UMKM,
            ],
            [
                'dana_disepakati' => $penawaran->jumlah_dana,
                'tanggal_mulai'   => now()->toDateString(),
                'tanggal_selesai' => now()->addMonths(6)->toDateString(),
            ]
        );

        Inovasi::buatDariProposalDisetujui($penawaran->proposal);
    }

    private function jenisRiwayat(string $status): string
    {
        return match ($status) {
            PenawaranPendanaan::STATUS_DISETUJUI => RiwayatKolaborasi::JENIS_DISETUJUI,
            PenawaranPendanaan::STATUS_REVISI    => RiwayatKolaborasi::JENIS_REVISI,
            default                              => RiwayatKolaborasi::JENIS_DITOLAK,
        };
    }

    private function pesanHasil(string $status): string
    {
        return match ($status) {
            PenawaranPendanaan::STATUS_DISETUJUI => 'Kolaborasi dinyatakan Patuh dan Disetujui untuk berjalan.',
            PenawaranPendanaan::STATUS_REVISI    => 'Kolaborasi dikembalikan dengan status Perlu Revisi.',
            default                              => 'Kolaborasi ditolak karena belum memenuhi ketentuan.',
        };
    }
}

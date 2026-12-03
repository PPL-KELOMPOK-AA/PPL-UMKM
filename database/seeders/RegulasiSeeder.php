<?php

namespace Database\Seeders;

use App\Models\Regulasi;
use Illuminate\Database\Seeder;

class RegulasiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'judul'           => 'Kewajiban Kepemilikan NIB bagi UMKM Penerima Modal',
                'jenis_regulasi'  => 'Hukum & Perizinan',
                'deskripsi'       => 'Pelaku UMKM wajib memiliki Nomor Induk Berusaha (NIB) yang terdaftar aktif pada sistem OSS dan dokumen izin usaha yang sah sebelum menyetujui proposal investasi.',
                'tanggal_berlaku' => '2026-10-01',
            ],
            [
                'judul'           => 'Standar Transparansi Penawaran Pendanaan UMKM',
                'jenis_regulasi'  => 'Perjanjian Investasi',
                'deskripsi'       => 'Setiap penawaran pendanaan wajib mencantumkan rincian jumlah dana, skema bagi hasil, estimasi durasi pengembalian, serta persyaratan secara jelas tanpa klausul tersembunyi.',
                'tanggal_berlaku' => '2026-10-01',
            ],
            [
                'judul'           => 'Keamanan Data dan Privasi Operasional UMKM',
                'jenis_regulasi'  => 'Teknologi & Digitalisasi',
                'deskripsi'       => 'Investor dan penyedia solusi digital dilarang menyalahgunakan atau membagikan data transaksi maupun dokumen usaha UMKM kepada pihak ketiga tanpa persetujuan resmi.',
                'tanggal_berlaku' => '2026-10-15',
            ],
            [
                'judul'           => 'Pelaporan Berkala Progres Kolaborasi',
                'jenis_regulasi'  => 'Kepatuhan UMKM',
                'deskripsi'       => 'UMKM dan investor wajib memperbarui progres kegiatan serta realisasi dana secara berkala agar dapat dipantau melalui dashboard pengawasan pemerintah.',
                'tanggal_berlaku' => '2026-10-15',
            ],
        ];

        foreach ($data as $item) {
            Regulasi::firstOrCreate(
                ['judul' => $item['judul']],
                $item
            );
        }
    }
}
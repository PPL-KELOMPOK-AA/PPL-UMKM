<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    use HasFactory;

    protected $table = 'proposals';
    protected $primaryKey = 'id_proposal';

    protected $fillable = [
        'id_UMKM',
        'judul',
        'deskripsi_inovasi',
        'dana_dibutuhkan',
        'tanggal_pengajuan',
        'file_proposal',
    ];

    public function umkm()
    {
        return $this->belongsTo(Umkm::class, 'id_UMKM', 'id_UMKM');
    }
    public function penawaran()
{
    return $this->hasMany(PenawaranPendanaan::class, 'id_proposal', 'id_proposal');
}


    // Proposal yang masih bisa ditawar: belum ada penawaran yang dipilih UMKM
    public function scopeBelumMemilihInvestor($query)
    {
        return $query->whereDoesntHave('penawaran', function ($q) {
            $q->whereNotIn('status', ['menunggu', 'tidak_dipilih']);
        });
    }

    public function sudahMemilihInvestor()
    {
        return $this->penawaran()->whereNotIn('status', ['menunggu', 'tidak_dipilih'])->exists();
    }

    public function detailPekerjaan()
    {
        return $this->hasMany(
            DetailPekerjaanProyek::class,
            'id_proposal',
            'id_proposal'
        );
    }

    public function inovasi()
    {
        return $this->hasOne(
            Inovasi::class,
            'id_proposal',
            'id_proposal'
        );
    }

    public function penawaranDisetujui()
    {
        return $this->hasOne(
            PenawaranPendanaan::class,
            'id_proposal',
            'id_proposal'
        )->where('status', PenawaranPendanaan::STATUS_DISETUJUI);
    }

        public function ratingUmkm()
    {
        return $this->hasOne(
            RatingUmkm::class,
            'id_proposal',
            'id_proposal'
        );
    }

    public function sudahSelesaiSeratusPersen(): bool
    {
        $ringkasan = $this->ringkasanProgresChecklist();

        return $ringkasan['total_pekerjaan'] > 0 && $ringkasan['persentase'] === 100;
    }




    /**
     * Hitung ringkasan progres checklist pekerjaan dan sub-pekerjaan untuk proposal ini.
     */
    public function ringkasanProgresChecklist(): array
    {
        $pekerjaanList = $this->relationLoaded('detailPekerjaan')
            ? $this->detailPekerjaan
            : $this->detailPekerjaan()->with('subPekerjaan')->get();

        $totalPekerjaan = $pekerjaanList->count();
        $pekerjaanSelesai = $pekerjaanList->where('status', 'selesai')->count();
        $pekerjaanBerlangsung = $pekerjaanList->where('status', 'berlangsung')->count();
        $pekerjaanBelum = $pekerjaanList->where('status', 'belum_dikerjakan')->count();

        $totalUnit = 0;
        $unitSelesai = 0;
        $totalSub = 0;
        $subSelesai = 0;

        foreach ($pekerjaanList as $pekerjaan) {
            $subs = $pekerjaan->relationLoaded('subPekerjaan')
                ? $pekerjaan->subPekerjaan
                : $pekerjaan->subPekerjaan()->get();

            $totalSub += $subs->count();
            $subSelesai += $subs->where('is_selesai', true)->count();

            $progres = $pekerjaan->ringkasanProgres();
            $totalUnit += $progres['target'];
            $unitSelesai += $progres['selesai'];
        }

        $persentase = $totalUnit > 0
            ? (int) round(($unitSelesai / $totalUnit) * 100)
            : 0;

        return [
            'total_pekerjaan'       => $totalPekerjaan,
            'pekerjaan_selesai'     => $pekerjaanSelesai,
            'pekerjaan_berlangsung' => $pekerjaanBerlangsung,
            'pekerjaan_belum'       => $pekerjaanBelum,
            'total_sub'             => $totalSub,
            'sub_selesai'           => $subSelesai,
            'total_unit'            => $totalUnit,
            'unit_selesai'          => $unitSelesai,
            'persentase'            => $persentase,
        ];
    }

}
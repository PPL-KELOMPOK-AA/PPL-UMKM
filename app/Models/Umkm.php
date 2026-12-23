<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Umkm extends Authenticatable
{
    protected $table = 'umkms';
    protected $primaryKey = 'id_UMKM';

    // Tabel umkms punya kolom created_at & updated_at
    public $timestamps = true;

    // Nilai status_verifikasi yang dipakai di database
    public const STATUS_MENUNGGU = 'Menunggu Verifikasi';
    public const STATUS_TERVERIFIKASI = 'Terverifikasi';
    public const STATUS_DITOLAK = 'Ditolak';

    protected $fillable = [
        'username', 'password', 'nama_usaha', 'NIB',
        'bidang_usaha', 'alamat', 'status_verifikasi',
        'catatan_verifikasi', 'tanggal_verifikasi', 'diverifikasi_oleh',
    ];

    protected $hidden = ['password'];
    protected $casts = [
        'password' => 'hashed',
        'tanggal_verifikasi' => 'datetime',
    ];

    /** Hanya UMKM yang sudah disetujui pemerintah. */
    public function scopeTerverifikasi($query)
    {
        return $query->where('status_verifikasi', self::STATUS_TERVERIFIKASI);
    }

    public function isTerverifikasi(): bool
    {
        return $this->status_verifikasi === self::STATUS_TERVERIFIKASI;
    }

    /** NIB resmi (OSS RBA) terdiri dari 13 digit angka. */
    public function nibFormatValid(): bool
    {
        return (bool) preg_match('/^\d{13}$/', (string) $this->NIB);
    }

    /** Jumlah UMKM lain yang memakai NIB yang sama (indikasi data ganda). */
    public function jumlahNibKembar(): int
    {
        return static::where('NIB', $this->NIB)
            ->where('id_UMKM', '!=', $this->id_UMKM)
            ->count();
    }

    public function proposals()
    {
        return $this->hasMany(Proposal::class, 'id_UMKM', 'id_UMKM');
    }

    public function kerjaSama()
    {
        return $this->hasMany(KerjaSamaPendanaan::class, 'id_UMKM', 'id_UMKM');
    }

    public function infografis()
    {
        return $this->hasMany(InfografisProgres::class, 'id_UMKM', 'id_UMKM');
    }

        public function ratings()
    {
        return $this->hasMany(RatingUmkm::class, 'id_UMKM', 'id_UMKM');
    }

    public function rataRataRating(): ?float
    {
        $avg = $this->ratings()->avg('rating');

        return $avg !== null ? round((float) $avg, 1) : null;
    }
}
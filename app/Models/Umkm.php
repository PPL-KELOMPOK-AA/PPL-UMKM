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
    ];

    protected $hidden = ['password'];
    protected $casts = ['password' => 'hashed'];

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
}
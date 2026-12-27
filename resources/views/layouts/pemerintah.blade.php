@php
    use App\Models\Investor;
    use App\Models\PenawaranPendanaan;
    use App\Models\Umkm;

    // Isi lonceng: satu kabar per antrean yang menunggu keputusan pemerintah
    $kabarPemerintah = collect([
        [
            'antrean' => Umkm::whereNotIn('status_verifikasi', [Umkm::STATUS_TERVERIFIKASI, Umkm::STATUS_DITOLAK])->get(),
            'judul' => 'UMKM menunggu verifikasi',
            'isi' => 'Periksa NIB dan data usahanya.',
            'url' => route('pemerintah.umkm.index', ['status' => 'menunggu']),
        ],
        [
            'antrean' => Investor::whereNotIn('status_verifikasi', ['Terverifikasi', 'Ditolak'])->get(),
            'judul' => 'investor menunggu verifikasi',
            'isi' => 'Periksa profilnya.',
            'url' => route('pemerintah.verifikasi.investor.index', ['status' => 'menunggu']),
        ],
        [
            'antrean' => PenawaranPendanaan::where('status', PenawaranPendanaan::STATUS_MENUNGGU_PEMERINTAH)->get(),
            'judul' => 'kolaborasi menunggu tinjauan',
            'isi' => 'UMKM sudah memilih investornya.',
            'url' => route('pemerintah.kolaborasi.index', ['status' => PenawaranPendanaan::STATUS_MENUNGGU_PEMERINTAH]),
        ],
    ])->filter(fn ($grup) => $grup['antrean']->isNotEmpty())->map(function ($grup) {
        $terbaru = $grup['antrean']->sortByDesc('updated_at')->first();

        return [
            'kunci' => str_replace(' ', '', $grup['judul']) . $terbaru->getKey() . $terbaru->updated_at?->timestamp,
            'waktu' => $terbaru->updated_at,
            'judul' => $grup['antrean']->count() . ' ' . $grup['judul'],
            'isi' => $grup['isi'],
            'url' => $grup['url'],
        ];
    });

    $bingkai = [
        'peran' => 'pemerintah',
        'namaPeran' => 'Akun Pemerintah',
        'nama' => session('auth_username', 'Pemerintah'),
        'status' => null,
        'ketAkun' => 'Username petugas',
        'kabar' => $kabarPemerintah->sortByDesc(fn ($k) => $k['waktu']?->timestamp ?? 0)->values(),
        'kabarKosong' => 'Tidak ada yang menunggu keputusanmu.',
        'menu' => [
            ['Dashboard', 'house-door', 'pemerintah.dashboard', ['pemerintah.dashboard']],
            ['Verifikasi UMKM', 'shop', 'pemerintah.umkm.index', ['pemerintah.umkm.*']],
            ['Verifikasi Investor', 'person-check', 'pemerintah.verifikasi.investor.index', ['pemerintah.verifikasi.investor.*']],
            ['Kolaborasi', 'people', 'pemerintah.kolaborasi.index', ['pemerintah.kolaborasi.*']],
            ['Riwayat Aktivitas', 'clock', 'pemerintah.riwayat.index', ['pemerintah.riwayat.*']],
            ['Regulasi Usaha', 'file-earmark-text', 'pemerintah.regulasi.index', ['pemerintah.regulasi.*']],
        ],
        'kartu' => ['ikon' => 'file-earmark-plus', 'teks' => 'Ada aturan baru? UMKM dan investor bisa membacanya setelah kamu simpan.', 'aksi' => 'Tambah regulasi', 'url' => route('pemerintah.regulasi.create')],
    ];
@endphp

@extends('layouts.umkm')

@prepend('styles')
<style>
    /* Daftar yang ditinjau: verifikasi, kolaborasi, regulasi */
    .daftar-tinjau {
        margin: -10px 0;
        padding: 0;
        list-style: none;
    }

    .daftar-tinjau li {
        display: grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr) minmax(0, 1fr) minmax(0, 0.8fr) 118px;
        gap: 10px 24px;
        align-items: center;
        padding: 18px 0;
        color: var(--navy);
        font-size: 14px;
        line-height: 1.45;
    }

    .daftar-tinjau li + li {
        border-top: 1px solid var(--border);
    }

    .daftar-tinjau li > * {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .daftar-tinjau small {
        display: block;
        color: var(--text-muted);
        font-size: 13px;
        font-weight: 400;
    }

    .daftar-tinjau .judul {
        font-size: 15px;
        font-weight: 600;
    }

    .daftar-tinjau .angka {
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .daftar-tinjau .tombol-daftar {
        width: 100%;
    }

    .daftar-tinjau .status-badge,
    .page-heading .status-badge {
        white-space: normal;
    }

    .daftar-tinjau .bahaya {
        color: var(--merah);
    }

    /* Kolom pencarian dan saringan berlabel */
    .form-saring {
        display: flex;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    }

    .form-saring > div {
        flex: 0 1 190px;
    }

    .form-saring > .cari {
        flex: 1 1 200px;
    }

    .form-saring .form-label {
        margin-bottom: 6px;
        color: var(--navy);
        font-size: 13px;
    }

    .form-saring .form-control,
    .form-saring .form-select {
        min-height: 48px;
        padding-left: 18px;
        border-radius: 999px;
        background-color: var(--white);
    }

    .form-saring .btn-dashboard {
        min-height: 48px;
        padding: 10px 24px;
    }

    .tautan-teks {
        display: inline-block;
        color: var(--aksen);
        font-weight: 700;
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .halaman {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 18px;
        margin-top: 28px;
        color: var(--text-muted);
        font-size: 14px;
    }

    /* Formulir keputusan */
    .keputusan .isian,
    .keputusan .pilihan-status {
        grid-template-columns: minmax(0, 1fr);
    }

    .keputusan .pilihan-status {
        gap: 10px;
    }

    .keputusan .btn-dashboard {
        width: 100%;
        margin-top: 22px;
    }

    @media (max-width: 1099.98px) {
        .daftar-tinjau li {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .daftar-tinjau .judul {
            grid-column: 1 / -1;
        }

        .daftar-tinjau .tombol-daftar {
            justify-self: end;
            width: auto;
            min-width: 118px;
        }
    }

    @media (max-width: 575.98px) {
        .form-saring > div {
            flex: 1 1 calc(50% - 7px);
        }

        .form-saring > .cari,
        .form-saring .btn-dashboard {
            flex: 1 1 100%;
        }
    }
</style>
@endprepend

@push('scripts')
<script>
    // Kolom alasan ikut wajib (atau baru muncul) sesuai keputusan yang dipilih
    document.querySelectorAll('[data-wajib-saat]').forEach(function (kotak) {
        const kolom = kotak.querySelector('textarea');
        const pilihan = kotak.closest('form').querySelectorAll('[data-keputusan]');

        function sesuaikan() {
            const dipilih = Array.from(pilihan).find((radio) => radio.checked);
            const wajib = Boolean(dipilih) && kotak.dataset.wajibSaat.split(',').includes(dipilih.value);

            kolom.required = wajib;

            if ('sembunyi' in kotak.dataset) {
                kotak.hidden = !wajib;
            }
        }

        pilihan.forEach((radio) => radio.addEventListener('change', sesuaikan));
        sesuaikan();
    });
</script>
@endpush
